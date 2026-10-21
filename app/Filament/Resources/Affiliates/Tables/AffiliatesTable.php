<?php

namespace App\Filament\Resources\Affiliates\Tables;

use App\Models\Affiliate;
use App\Services\AffiliateService;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class AffiliatesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('email')->searchable(),
                TextColumn::make('code')->badge()->placeholder('—'),
                TextColumn::make('instagram')->toggleable(),
                TextColumn::make('tiktok')->toggleable(),
                TextColumn::make('commission_rate')->suffix('%'),
                TextColumn::make('status')->badge()->sortable(),
                TextColumn::make('created_at')->dateTime()->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->options([
                    'pending' => 'Pending',
                    'approved' => 'Approved',
                    'rejected' => 'Rejected',
                    'suspended' => 'Suspended',
                ]),
            ])
            ->recordActions([
                Action::make('approve')
                    ->label('Approve')
                    ->visible(fn (Affiliate $record) => $record->status !== 'approved')
                    ->color('success')
                    ->requiresConfirmation()
                    ->action(function (Affiliate $record) {
                        app(AffiliateService::class)->approve($record);
                        Notification::make()
                            ->title('Affiliate approved')
                            ->body('Code: '.$record->fresh()->code)
                            ->success()
                            ->send();
                    }),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
