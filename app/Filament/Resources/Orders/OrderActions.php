<?php

namespace App\Filament\Resources\Orders;

use App\Models\Order;
use App\Services\OrderLifecycle;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Notifications\Notification;

class OrderActions
{
    public static function cancel(): Action
    {
        return Action::make('cancelOrder')
            ->label('Cancel order')
            ->icon('heroicon-o-x-circle')
            ->color('danger')
            ->visible(fn (Order $record): bool => $record->status !== 'cancelled')
            ->requiresConfirmation()
            ->modalHeading('Cancel this order')
            ->modalDescription('Marks the order cancelled. This does not refund a card payment.')
            ->action(function (Order $record): void {
                app(OrderLifecycle::class)->cancel($record);

                Notification::make()
                    ->title('Order cancelled')
                    ->success()
                    ->send();
            });
    }

    public static function deleteUnpaid(): DeleteAction
    {
        return DeleteAction::make()
            ->label('Delete order')
            ->visible(fn (Order $record): bool => ! $record->isPaid())
            ->modalHeading('Delete unpaid order')
            ->modalDescription('Removes this unpaid order from checkout and the shop admin. Paid orders can be cancelled instead.')
            ->using(function (Order $record): bool {
                app(OrderLifecycle::class)->deleteUnpaid($record);

                return true;
            });
    }

    public static function deleteUnpaidBulk(): DeleteBulkAction
    {
        return DeleteBulkAction::make()
            ->label('Delete unpaid')
            ->modalDescription('Deletes unpaid orders in this selection. Paid orders stay in the list.')
            ->successNotificationTitle('Unpaid orders deleted. Paid orders were left in place.')
            ->using(function (iterable $records): void {
                foreach ($records as $record) {
                    if (! $record instanceof Order || $record->isPaid()) {
                        continue;
                    }

                    app(OrderLifecycle::class)->deleteUnpaid($record);
                }
            });
    }
}
