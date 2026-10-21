<?php

namespace App\Filament\Resources\Carts\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CartForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload(),
                TextInput::make('email')
                    ->email(),
                TextInput::make('session_id')
                    ->label('Session ID'),
                Select::make('status')
                    ->options([
                        'active' => 'Active',
                        'converted' => 'Converted',
                        'abandoned' => 'Abandoned',
                    ])
                    ->required()
                    ->native(false)
                    ->default('active'),
            ]);
    }
}
