<?php

namespace App\Filament\Resources\Orders\RelationManagers;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ItemsRelationManager extends RelationManager
{
    protected static string $relationship = 'items';

    protected static ?string $title = 'Line items';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('product_id')
                    ->relationship('product', 'name')
                    ->searchable()
                    ->preload()
                    ->live()
                    ->afterStateUpdated(function ($state, callable $set): void {
                        $product = $state ? \App\Models\Product::query()->find($state) : null;
                        if ($product) {
                            $set('product_name', $product->name);
                            $set('product_slug', $product->slug);
                            $set('unit_price', $product->price);
                        }
                    }),
                TextInput::make('product_name')
                    ->required(),
                TextInput::make('product_slug'),
                TextInput::make('quantity')
                    ->numeric()
                    ->required()
                    ->default(1)
                    ->minValue(1)
                    ->live(onBlur: true)
                    ->afterStateUpdated(function ($state, callable $get, callable $set): void {
                        $set('line_total', round(((float) $state) * ((float) $get('unit_price')), 2));
                    }),
                TextInput::make('unit_price')
                    ->numeric()
                    ->prefix('£')
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(function ($state, callable $get, callable $set): void {
                        $set('line_total', round(((float) $get('quantity')) * ((float) $state), 2));
                    }),
                TextInput::make('line_total')
                    ->numeric()
                    ->prefix('£')
                    ->required(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('product_name')
            ->columns([
                TextColumn::make('product_name')
                    ->searchable()
                    ->weight('medium'),
                TextColumn::make('quantity'),
                TextColumn::make('unit_price')
                    ->money('GBP'),
                TextColumn::make('line_total')
                    ->money('GBP'),
            ])
            ->headerActions([
                CreateAction::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
