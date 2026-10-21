<?php

namespace App\Filament\Resources\NewsArticles\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class NewsArticleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Article')
                    ->columns(2)
                    ->schema([
                        TextInput::make('title')
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (?string $state, callable $set, ?string $operation): void {
                                if ($operation === 'create' && filled($state)) {
                                    $set('slug', Str::slug($state));
                                }
                            })
                            ->columnSpanFull(),
                        TextInput::make('slug')
                            ->required()
                            ->unique(ignoreRecord: true),
                        TextInput::make('author_name')
                            ->default('Apex Pharma'),
                        Textarea::make('excerpt')
                            ->rows(3)
                            ->helperText('Short summary shown on cards and listings.')
                            ->columnSpanFull(),
                        RichEditor::make('body')
                            ->required()
                            ->columnSpanFull(),
                    ]),
                Section::make('Cover & SEO')
                    ->columns(2)
                    ->schema([
                        TextInput::make('cover_image_url')
                            ->label('Cover image URL')
                            ->url()
                            ->columnSpanFull(),
                        TextInput::make('cover_image_alt')
                            ->label('Cover image alt')
                            ->columnSpanFull(),
                        TextInput::make('seo_title'),
                        Textarea::make('seo_description')
                            ->rows(3)
                            ->columnSpanFull(),
                        Toggle::make('is_published')
                            ->label('Published')
                            ->inline(false),
                        Toggle::make('is_featured')
                            ->label('Featured on homepage')
                            ->inline(false),
                        DateTimePicker::make('published_at')
                            ->default(now()),
                        TextInput::make('sort_order')
                            ->numeric()
                            ->default(0),
                    ]),
            ]);
    }
}
