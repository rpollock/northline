<?php

namespace App\Filament\Resources\SupplierCredits\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SupplierCreditForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Supplier payment')
                    ->description('This tracks what you have paid the supplier. It does not change the customer order or Stripe payment.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('product_name')
                            ->label('Product')
                            ->disabled()
                            ->dehydrated(false),
                        TextInput::make('quantity')
                            ->label('Units sold')
                            ->disabled()
                            ->dehydrated(false),
                        TextInput::make('supplier_unit_cost')
                            ->label('Supplier cost per unit')
                            ->prefix('£')
                            ->numeric()
                            ->minValue(0)
                            ->helperText('Optional. Used to calculate the amount still owed.'),
                        TextInput::make('supplier_paid_quantity')
                            ->label('Units paid to supplier')
                            ->numeric()
                            ->integer()
                            ->minValue(0)
                            ->maxValue(fn (callable $get): int => (int) $get('quantity'))
                            ->required(),
                        DateTimePicker::make('supplier_paid_at')
                            ->label('Last payment date')
                            ->seconds(false)
                            ->nullable(),
                    ]),
            ]);
    }
}
