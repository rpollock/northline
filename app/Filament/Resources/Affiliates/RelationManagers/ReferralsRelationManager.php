<?php

namespace App\Filament\Resources\Affiliates\RelationManagers;

use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ReferralsRelationManager extends RelationManager
{
    protected static string $relationship = 'referrals';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('customer_email')->email()->required(),
            TextInput::make('customer_name'),
            TextInput::make('order_total')->numeric()->required(),
            TextInput::make('commission_amount')->numeric()->required(),
            Select::make('status')->options([
                'pending' => 'Pending',
                'approved' => 'Approved',
                'paid' => 'Paid',
                'void' => 'Void',
            ])->required(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('occurred_at')->dateTime()->sortable(),
                TextColumn::make('customer_email'),
                TextColumn::make('shopify_order_name')->label('Order')->placeholder(fn ($record) => $record->order?->order_number),
                TextColumn::make('order_total')->money('GBP'),
                TextColumn::make('commission_amount')->money('GBP'),
                TextColumn::make('status')->badge(),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->defaultSort('occurred_at', 'desc');
    }
}
