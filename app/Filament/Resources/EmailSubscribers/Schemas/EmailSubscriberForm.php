<?php

namespace App\Filament\Resources\EmailSubscribers\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class EmailSubscriberForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('email')
                    ->email()
                    ->required()
                    ->unique(ignoreRecord: true),
                TextInput::make('source')
                    ->default('homepage-popup'),
                Select::make('discount_code')
                    ->options([
                        'FIRST10' => 'FIRST10 — 10% first order',
                    ])
                    ->searchable()
                    ->default('FIRST10'),
            ]);
    }
}
