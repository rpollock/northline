<?php

namespace App\Services\RoyalMail;

use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class RoyalMailShippingService
{
    public function services(): array
    {
        return config('royalmail.services', []);
    }

    public function service(string $key): ?array
    {
        return $this->services()[$key] ?? null;
    }

    public function freeShippingThreshold(): float
    {
        return (float) config('royalmail.free_shipping_threshold', 200);
    }

    /**
     * Price for a shipping method after free-shipping threshold is applied.
     */
    public function priceFor(string $method, float $subtotalAfterDiscount): float
    {
        $service = $this->service($method);
        if (! $service) {
            return 0.0;
        }

        $base = (float) ($service['price'] ?? 0);
        if ($subtotalAfterDiscount >= $this->freeShippingThreshold()) {
            return 0.0;
        }

        return $base;
    }

    public function isLive(): bool
    {
        return config('royalmail.mode') === 'live'
            && filled(config('royalmail.client_id'))
            && filled(config('royalmail.client_secret'));
    }

    /**
     * Create a Royal Mail shipment (or demo label) and store the PDF.
     *
     * @return array{tracking_number: string, shipment_id: string, label_path: string, mode: string}
     */
    public function createShipmentAndLabel(Order $order): array
    {
        $order->loadMissing('items');

        if ($this->isLive()) {
            try {
                return $this->createLiveShipment($order);
            } catch (\Throwable $e) {
                Log::error('Royal Mail live shipment failed, falling back to demo label', [
                    'order' => $order->order_number,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return $this->createDemoLabel($order);
    }

    public function packingSlipPdf(Order $order)
    {
        $order->loadMissing('items');

        return Pdf::loadView('pdf.packing-slip', [
            'order' => $order,
            'shipper' => config('royalmail.shipper'),
        ])->setPaper('a4');
    }

    public function labelPdfContents(Order $order): ?string
    {
        if (blank($order->royal_mail_label_path)) {
            return null;
        }

        if (! Storage::disk('local')->exists($order->royal_mail_label_path)) {
            return null;
        }

        return Storage::disk('local')->get($order->royal_mail_label_path);
    }

    protected function createDemoLabel(Order $order): array
    {
        $tracking = 'RM'.strtoupper(Str::random(10));
        $shipmentId = 'DEMO-'.strtoupper(Str::random(8));
        $service = $this->service($order->shipping_method ?: 'special_delivery')
            ?? ['label' => 'Royal Mail Special Delivery Guaranteed by 1pm', 'code' => 'SD1'];

        $pdf = Pdf::loadView('pdf.shipping-label', [
            'order' => $order,
            'shipper' => config('royalmail.shipper'),
            'tracking' => $tracking,
            'shipmentId' => $shipmentId,
            'service' => $service,
            'demo' => true,
        ])->setPaper([0, 0, 288, 432]); // 4x6" label-ish

        $path = 'shipping-labels/'.$order->order_number.'-'.$tracking.'.pdf';
        Storage::disk('local')->put($path, $pdf->output());

        $firstLabel = blank($order->royal_mail_tracking_number);

        $order->update([
            'royal_mail_shipment_id' => $shipmentId,
            'royal_mail_tracking_number' => $tracking,
            'royal_mail_service_code' => $service['code'] ?? null,
            'royal_mail_label_path' => $path,
            'status' => in_array($order->status, ['paid', 'processing'], true) ? 'shipped' : $order->status,
            'shipped_at' => now(),
        ]);

        $order = $order->fresh(['items']);

        if ($firstLabel) {
            app(\App\Services\OrderMailer::class)->dispatched($order);
        }

        app(\App\Services\EvoraOrderClient::class)->push($order);

        return [
            'tracking_number' => $tracking,
            'shipment_id' => $shipmentId,
            'label_path' => $path,
            'mode' => 'demo',
        ];
    }

    protected function createLiveShipment(Order $order): array
    {
        $token = $this->accessToken();
        $service = $this->service($order->shipping_method ?: 'special_delivery');

        if (! $service) {
            throw new RuntimeException('Unknown Royal Mail shipping method.');
        }

        $shipper = config('royalmail.shipper');
        $payload = [
            'shipper' => [
                'shippingAccountId' => config('royalmail.account_number'),
                'reference1' => $order->order_number,
                'address' => [
                    'companyName' => $shipper['company'],
                    'contactName' => $shipper['name'],
                    'line1' => $shipper['line1'],
                    'line2' => $shipper['line2'] ?: null,
                    'town' => $shipper['city'],
                    'county' => $shipper['county'] ?: null,
                    'postcode' => $shipper['postcode'],
                    'countryCode' => $shipper['country'],
                ],
                'emailAddress' => $shipper['email'],
                'phoneNumber' => $shipper['phone'],
            ],
            'destination' => [
                'address' => [
                    'contactName' => $order->customer_name,
                    'line1' => $order->shipping_line1,
                    'line2' => $order->shipping_line2 ?: null,
                    'town' => $order->shipping_city,
                    'county' => $order->shipping_county ?: null,
                    'postcode' => $order->shipping_postcode,
                    'countryCode' => $order->shipping_country ?: 'GB',
                ],
                'emailAddress' => $order->email,
                'phoneNumber' => $order->phone,
            ],
            'shipmentInformation' => [
                'weight' => [
                    'unitOfMeasure' => 'g',
                    'value' => max(100, $order->items->sum('quantity') * 50),
                ],
                'serviceCode' => $service['code'],
                'descriptionOfGoods' => 'Food supplements',
                'contentDetails' => [
                    [
                        'countryOfOrigin' => 'GB',
                        'description' => 'Research compounds',
                        'quantity' => $order->items->sum('quantity'),
                        'value' => (float) $order->subtotal,
                        'weight' => [
                            'unitOfMeasure' => 'g',
                            'value' => max(100, $order->items->sum('quantity') * 50),
                        ],
                    ],
                ],
            ],
        ];

        $response = Http::baseUrl(rtrim(config('royalmail.base_url'), '/'))
            ->withToken($token)
            ->acceptJson()
            ->asJson()
            ->post('/shipping/v2/domestic', $payload);

        if (! $response->successful()) {
            throw new RuntimeException('Royal Mail create shipment failed: '.$response->body());
        }

        $data = $response->json();
        $shipmentId = (string) ($data['shipmentId'] ?? $data['shipmentNumber'] ?? $data['packages'][0]['shipmentNumber'] ?? '');
        $tracking = (string) ($data['trackingNumber'] ?? $data['packages'][0]['trackingNumber'] ?? $shipmentId);

        if ($shipmentId === '') {
            throw new RuntimeException('Royal Mail response missing shipment id.');
        }

        $labelResponse = Http::baseUrl(rtrim(config('royalmail.base_url'), '/'))
            ->withToken($token)
            ->accept('application/pdf')
            ->get('/shipping/v2/'.$shipmentId.'/label');

        if (! $labelResponse->successful()) {
            throw new RuntimeException('Royal Mail label fetch failed: '.$labelResponse->body());
        }

        $path = 'shipping-labels/'.$order->order_number.'-'.$tracking.'.pdf';
        Storage::disk('local')->put($path, $labelResponse->body());

        $firstLabel = blank($order->royal_mail_tracking_number);

        $order->update([
            'royal_mail_shipment_id' => $shipmentId,
            'royal_mail_tracking_number' => $tracking,
            'royal_mail_service_code' => $service['code'],
            'royal_mail_label_path' => $path,
            'status' => 'shipped',
            'shipped_at' => now(),
        ]);

        $order = $order->fresh(['items']);

        if ($firstLabel) {
            app(\App\Services\OrderMailer::class)->dispatched($order);
        }

        app(\App\Services\EvoraOrderClient::class)->push($order);

        return [
            'tracking_number' => $tracking,
            'shipment_id' => $shipmentId,
            'label_path' => $path,
            'mode' => 'live',
        ];
    }

    protected function accessToken(): string
    {
        $response = Http::asForm()
            ->withBasicAuth(config('royalmail.client_id'), config('royalmail.client_secret'))
            ->post(rtrim(config('royalmail.base_url'), '/').'/token', [
                'grant_type' => 'client_credentials',
            ]);

        if (! $response->successful()) {
            throw new RuntimeException('Royal Mail OAuth failed: '.$response->body());
        }

        $token = $response->json('access_token');
        if (blank($token)) {
            throw new RuntimeException('Royal Mail OAuth response missing access_token.');
        }

        return $token;
    }
}
