<?php

namespace App\Filament\Resources\PageViews;

use App\Filament\Resources\PageViews\Pages\ListPageViews;
use App\Models\PageView;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class PageViewResource extends Resource
{
    protected static ?string $model = PageView::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-chart-bar';

    protected static string|\UnitEnum|null $navigationGroup = 'Analytics';

    protected static ?string $navigationLabel = 'Page views';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('viewed_at', 'desc')
            ->columns([
                TextColumn::make('viewed_at')
                    ->label('When')
                    ->dateTime('d M Y H:i:s')
                    ->sortable(),
                TextColumn::make('path')
                    ->label('Page')
                    ->searchable()
                    ->wrap(),
                TextColumn::make('device')
                    ->badge()
                    ->sortable(),
                TextColumn::make('browser')
                    ->sortable(),
                TextColumn::make('referrer')
                    ->label('Referrer')
                    ->limit(40)
                    ->toggleable(),
                TextColumn::make('utm_source')
                    ->label('UTM source')
                    ->toggleable(),
                TextColumn::make('utm_campaign')
                    ->label('Campaign')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('visitor_hash')
                    ->label('Visitor')
                    ->formatStateUsing(fn (?string $state) => $state ? substr($state, 0, 8) : '—')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('device')
                    ->options([
                        'desktop' => 'Desktop',
                        'mobile' => 'Mobile',
                        'tablet' => 'Tablet',
                    ]),
                SelectFilter::make('path')
                    ->label('Page')
                    ->options(fn () => PageView::query()
                        ->select('path')
                        ->distinct()
                        ->orderBy('path')
                        ->limit(100)
                        ->pluck('path', 'path')
                        ->all()),
            ])
            ->paginated([25, 50, 100]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPageViews::route('/'),
        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }
}
