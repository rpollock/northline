<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Product')
                    ->columns(2)
                    ->schema([
                        Select::make('category_id')
                            ->relationship('category', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),
                        TextInput::make('name')
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (?string $state, callable $set, ?string $operation): void {
                                if ($operation === 'create' && filled($state)) {
                                    $set('slug', Str::slug($state));
                                }
                            }),
                        TextInput::make('slug')
                            ->required()
                            ->unique(ignoreRecord: true),
                        TextInput::make('external_variant_id')
                            ->label('Shopify variant ID')
                            ->unique(ignoreRecord: true),
                        TextInput::make('price')
                            ->required()
                            ->numeric()
                            ->prefix('£')
                            ->step(0.01),
                        TextInput::make('supplier_unit_cost')
                            ->label('Supplier cost per pen')
                            ->numeric()
                            ->prefix('£')
                            ->minValue(0)
                            ->step(0.01)
                            ->helperText('Used as the default cost in Supplier credit.'),
                        TextInput::make('sort_order')
                            ->numeric()
                            ->default(0),
                        Toggle::make('is_bestseller')
                            ->inline(false),
                        Toggle::make('is_featured')
                            ->inline(false),
                        Toggle::make('is_listed')
                            ->label('Visible on storefront')
                            ->default(true)
                            ->inline(false),
                        Textarea::make('summary')
                            ->rows(3)
                            ->columnSpanFull(),
                        RichEditor::make('description')
                            ->columnSpanFull(),
                    ]),
                Section::make('Media & SEO')
                    ->columns(2)
                    ->schema([
                        TextInput::make('image_url')
                            ->label('Image URL')
                            ->url()
                            ->columnSpanFull(),
                        TextInput::make('image_alt')
                            ->label('Image alt text')
                            ->columnSpanFull(),
                        TextInput::make('seo_title'),
                        Textarea::make('seo_description')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
