<?php

namespace App\Filament\Resources\Affiliates\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class AffiliateForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')->required()->maxLength(120),
                TextInput::make('email')->email()->required()->unique(ignoreRecord: true),
                TextInput::make('password')
                    ->password()
                    ->dehydrated(fn ($state) => filled($state))
                    ->required(fn (string $operation) => $operation === 'create')
                    ->minLength(8),
                TextInput::make('instagram')->required()->maxLength(120),
                TextInput::make('tiktok')->required()->maxLength(120),
                TextInput::make('code')->maxLength(40)->unique(ignoreRecord: true),
                TextInput::make('commission_rate')->numeric()->default(15)->suffix('%'),
                Select::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'approved' => 'Approved',
                        'rejected' => 'Rejected',
                        'suspended' => 'Suspended',
                    ])
                    ->required()
                    ->default('pending'),
                Textarea::make('notes')->columnSpanFull(),
            ]);
    }
}
