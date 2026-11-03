<?php

namespace App\Filament\Resources\SupplierCredits\Tables;

use App\Models\OrderItem;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class SupplierCreditsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('product_name')
                    ->label('Product')
                    ->searchable()
                    ->weight('medium'),
                TextColumn::make('order.order_number')
                    ->label('Order')
                    ->searchable()
                    ->copyable(),
                TextColumn::make('order.customer_name')
                    ->label('Customer')
                    ->searchable(),
                TextColumn::make('quantity')
                    ->label('Units sold')
                    ->sortable(),
                TextColumn::make('supplier_paid_quantity')
                    ->label('Units paid')
                    ->sortable(),
                TextColumn::make('units_remaining')
                    ->label('Still to pay')
                    ->state(fn (OrderItem $record): int => max(0, $record->quantity - $record->supplier_paid_quantity))
                    ->sortable(),
                TextColumn::make('supplier_unit_cost')
                    ->label('Cost per unit')
                    ->money('GBP')
                    ->placeholder('Set cost'),
                TextColumn::make('amount_remaining')
                    ->label('Amount still owed')
                    ->state(fn (OrderItem $record): ?float => $record->supplier_unit_cost === null
                        ? null
                        : max(0, $record->quantity - $record->supplier_paid_quantity) * (float) $record->supplier_unit_cost)
                    ->money('GBP')
                    ->placeholder('Set cost'),
                TextColumn::make('payment_status')
                    ->label('Status')
                    ->state(fn (OrderItem $record): string => match (true) {
                        $record->supplier_paid_quantity >= $record->quantity => 'Paid',
                        $record->supplier_paid_quantity > 0 => 'Part paid',
                        default => 'Unpaid',
                    })
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Paid' => 'success',
                        'Part paid' => 'warning',
                        default => 'danger',
                    }),
                TextColumn::make('supplier_paid_at')
                    ->label('Last paid')
                    ->date()
                    ->placeholder('—'),
            ])
            ->filters([
                SelectFilter::make('payment_status')
                    ->label('Payment status')
                    ->options([
                        'unpaid' => 'Unpaid',
                        'part_paid' => 'Part paid',
                        'paid' => 'Paid',
                    ])
                    ->query(function ($query, array $data): void {
                        match ($data['value'] ?? null) {
                            'unpaid' => $query->where('supplier_paid_quantity', 0),
                            'part_paid' => $query->where('supplier_paid_quantity', '>', 0)
                                ->whereColumn('supplier_paid_quantity', '<', 'quantity'),
                            'paid' => $query->whereColumn('supplier_paid_quantity', '>=', 'quantity'),
                            default => null,
                        };
                    }),
            ])
            ->recordActions([
                Action::make('markPaid')
                    ->label('Mark all paid')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (OrderItem $record): bool => $record->supplier_paid_quantity < $record->quantity)
                    ->requiresConfirmation()
                    ->action(function (OrderItem $record): void {
                        $record->update([
                            'supplier_paid_quantity' => $record->quantity,
                            'supplier_paid_at' => now(),
                        ]);
                    }),
                EditAction::make()
                    ->label('Record payment'),
            ]);
    }
}
