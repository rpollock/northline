<?php

namespace App\Filament\Resources\Orders\Tables;

use App\Filament\Resources\Orders\OrderActions;
use App\Models\Order;
use App\Services\PaymentLinkService;
use App\Services\RoyalMail\RoyalMailShippingService;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Symfony\Component\HttpFoundation\StreamedResponse;

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('order_number')
                    ->searchable()
                    ->sortable()
                    ->weight('medium')
                    ->copyable(),
                TextColumn::make('customer_name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('email')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'paid', 'processing' => 'info',
                        'shipped' => 'primary',
                        'completed' => 'success',
                        'cancelled' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('payment_method')
                    ->label('Payment')
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'payment_link' => 'Payment link',
                        'open_banking' => 'Pay by bank',
                        'stripe' => 'Stripe',
                        'mollie' => 'Mollie',
                        'dev' => 'Dev',
                        default => $state ?: '—',
                    })
                    ->toggleable(),
                TextColumn::make('shipping_method_label')
                    ->label('Shipping')
                    ->toggleable(),
                TextColumn::make('royal_mail_tracking_number')
                    ->label('Tracking')
                    ->copyable()
                    ->placeholder('—')
                    ->toggleable(),
                TextColumn::make('total')
                    ->money('GBP')
                    ->sortable(),
                TextColumn::make('paid_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'paid' => 'Paid',
                        'processing' => 'Processing',
                        'shipped' => 'Shipped',
                        'completed' => 'Completed',
                        'cancelled' => 'Cancelled',
                    ]),
            ])
            ->recordActions([
                Action::make('resendPaymentLink')
                    ->label('Resend payment link')
                    ->icon('heroicon-o-envelope')
                    ->visible(fn (Order $record): bool => ! $record->isPaid())
                    ->requiresConfirmation()
                    ->modalHeading('Resend payment link')
                    ->modalDescription(fn (Order $record) => 'Emails the pay link to '.$record->email.'.')
                    ->action(function (Order $record, PaymentLinkService $paymentLinks): void {
                        $paymentLinks->send($record);

                        Notification::make()
                            ->title('Payment link sent')
                            ->body('Emailed to '.$record->email)
                            ->success()
                            ->send();
                    }),
                Action::make('createLabel')
                    ->label(fn (Order $record) => $record->royal_mail_label_path ? 'Label' : 'Create label')
                    ->icon('heroicon-o-truck')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Royal Mail Special Delivery label')
                    ->modalDescription(fn () => config('royalmail.mode') === 'live'
                        ? 'Creates a live Royal Mail shipment and downloads the label PDF.'
                        : 'Demo mode: printable Special Delivery slip. Add ROYAL_MAIL_* API credentials and set ROYAL_MAIL_MODE=live for production labels.')
                    ->action(function (Order $record, RoyalMailShippingService $royalMail): StreamedResponse {
                        $result = $royalMail->createShipmentAndLabel($record);
                        $record->refresh();

                        Notification::make()
                            ->title('Label ready')
                            ->body('Tracking '.$result['tracking_number'].' ('.$result['mode'].')')
                            ->success()
                            ->send();

                        $contents = $royalMail->labelPdfContents($record);

                        return response()->streamDownload(
                            fn () => print($contents),
                            $record->order_number.'-royal-mail-label.pdf',
                            ['Content-Type' => 'application/pdf']
                        );
                    }),
                OrderActions::cancel(),
                OrderActions::deleteUnpaid(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    OrderActions::deleteUnpaidBulk(),
                ]),
            ]);
    }
}
