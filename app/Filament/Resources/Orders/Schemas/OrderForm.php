<?php

namespace App\Filament\Resources\Orders\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Order')
                    ->columns(2)
                    ->schema([
                        TextInput::make('order_number')
                            ->disabled()
                            ->dehydrated()
                            ->placeholder('Auto-generated'),
                        Select::make('status')
                            ->options([
                                'pending' => 'Pending',
                                'paid' => 'Paid',
                                'processing' => 'Processing',
                                'shipped' => 'Shipped',
                                'completed' => 'Completed',
                                'cancelled' => 'Cancelled',
                            ])
                            ->required()
                            ->native(false),
                        Select::make('user_id')
                            ->relationship('user', 'name')
                            ->searchable()
                            ->preload(),
                        Select::make('cart_id')
                            ->relationship('cart', 'id')
                            ->searchable()
                            ->preload()
                            ->label('Basket'),
                        TextInput::make('customer_name')
                            ->required(),
                        TextInput::make('email')
                            ->email()
                            ->required(),
                        TextInput::make('phone')
                            ->tel(),
                        TextInput::make('discount_code'),
                        TextInput::make('subtotal')
                            ->numeric()
                            ->prefix('£')
                            ->default(0)
                            ->required(),
                        TextInput::make('discount_amount')
                            ->numeric()
                            ->prefix('£')
                            ->default(0)
                            ->required(),
                        TextInput::make('shipping_amount')
                            ->numeric()
                            ->prefix('£')
                            ->default(0),
                        TextInput::make('total')
                            ->numeric()
                            ->prefix('£')
                            ->default(0)
                            ->required(),
                        DateTimePicker::make('paid_at'),
                        Select::make('payment_method')
                            ->options([
                                'payment_link' => 'Payment link',
                                'open_banking' => 'Pay by bank (Fena)',
                                'stripe' => 'Card (Stripe)',
                                'mollie' => 'Mollie',
                                'dev' => 'Dev',
                            ])
                            ->native(false),
                        TextInput::make('fena_payment_id')
                            ->label('Fena payment ID')
                            ->disabled(),
                        TextInput::make('fena_hashed_id')
                            ->label('Fena hashed ID')
                            ->disabled(),
                        TextInput::make('stripe_checkout_session_id')
                            ->label('Stripe session')
                            ->disabled(),
                        TextInput::make('stripe_payment_intent_id')
                            ->label('Stripe payment intent')
                            ->disabled(),
                    ]),
                Section::make('Shipping')
                    ->columns(2)
                    ->schema([
                        TextInput::make('shipping_method_label')
                            ->label('Service'),
                        TextInput::make('shipping_method')
                            ->label('Service key'),
                        TextInput::make('shipping_line1')
                            ->required(),
                        TextInput::make('shipping_line2'),
                        TextInput::make('shipping_city')
                            ->required(),
                        TextInput::make('shipping_county'),
                        TextInput::make('shipping_postcode')
                            ->required(),
                        TextInput::make('shipping_country')
                            ->default('GB'),
                        TextInput::make('royal_mail_tracking_number')
                            ->label('Tracking number'),
                        TextInput::make('royal_mail_shipment_id')
                            ->label('Shipment ID'),
                        DateTimePicker::make('shipped_at'),
                        Textarea::make('shipping_address')
                            ->rows(3)
                            ->columnSpanFull(),
                        Textarea::make('notes')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
