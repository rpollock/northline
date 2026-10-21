<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\RoyalMail\RoyalMailShippingService;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ShippingDocumentController extends Controller
{
    public function __construct(private RoyalMailShippingService $royalMail) {}

    public function packingSlip(Order $order): Response
    {
        return $this->royalMail->packingSlipPdf($order)
            ->download($order->order_number.'-packing-slip.pdf');
    }

    public function label(Order $order): Response|StreamedResponse
    {
        if (blank($order->royal_mail_label_path)) {
            $this->royalMail->createShipmentAndLabel($order);
            $order->refresh();
        }

        $contents = $this->royalMail->labelPdfContents($order);
        abort_unless($contents !== null, 404, 'Shipping label not found.');

        return response($contents, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.$order->order_number.'-royal-mail-label.pdf"',
        ]);
    }
}
