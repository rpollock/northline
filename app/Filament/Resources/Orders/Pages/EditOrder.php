<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Filament\Resources\Orders\OrderActions;
use App\Filament\Resources\Orders\OrderResource;
use App\Services\RoyalMail\RoyalMailShippingService;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EditOrder extends EditRecord
{
    protected static string $resource = OrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('packingSlip')
                ->label('Print packing slip')
                ->icon('heroicon-o-document-text')
                ->action(function (RoyalMailShippingService $royalMail): StreamedResponse {
                    $pdf = $royalMail->packingSlipPdf($this->record);

                    return response()->streamDownload(
                        fn () => print($pdf->output()),
                        $this->record->order_number.'-packing-slip.pdf',
                        ['Content-Type' => 'application/pdf']
                    );
                }),

            Action::make('royalMailLabel')
                ->label(fn () => $this->record->royal_mail_label_path ? 'Reprint Royal Mail label' : 'Create Royal Mail label')
                ->icon('heroicon-o-truck')
                ->color('success')
                ->requiresConfirmation()
                ->modalHeading('Create Royal Mail shipping label')
                ->modalDescription(fn () => config('royalmail.mode') === 'live'
                    ? 'This will create a live Royal Mail shipment and download the label PDF.'
                    : 'Demo mode: generates a printable Royal Mail-style shipping slip (set ROYAL_MAIL_MODE=live + API credentials for production labels).')
                ->action(function (RoyalMailShippingService $royalMail): StreamedResponse {
                    $result = $royalMail->createShipmentAndLabel($this->record);
                    $this->record->refresh();

                    Notification::make()
                        ->title('Royal Mail label ready')
                        ->body('Tracking: '.$result['tracking_number'].' ('.$result['mode'].')')
                        ->success()
                        ->send();

                    $contents = $royalMail->labelPdfContents($this->record);

                    return response()->streamDownload(
                        fn () => print($contents),
                        $this->record->order_number.'-royal-mail-label.pdf',
                        ['Content-Type' => 'application/pdf']
                    );
                }),

            OrderActions::cancel(),
            OrderActions::deleteUnpaid(),
        ];
    }
}
