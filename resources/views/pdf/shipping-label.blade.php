<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Royal Mail label {{ $order->order_number }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #000; margin: 10px; }
        .brand { font-size: 14px; font-weight: bold; letter-spacing: 0.08em; text-transform: uppercase; }
        .box { border: 2px solid #000; padding: 10px; margin-top: 8px; }
        .tracking { font-size: 18px; font-weight: bold; letter-spacing: 0.12em; margin: 10px 0; }
        .barcode {
            font-family: DejaVu Sans Mono, monospace;
            font-size: 16px;
            letter-spacing: 0.28em;
            border-top: 18px solid #000;
            border-bottom: 18px solid #000;
            padding: 6px 0;
            text-align: center;
            margin: 12px 0;
        }
        .muted { color: #444; font-size: 10px; }
        .demo { background: #ffe08a; padding: 4px 6px; font-weight: bold; display: inline-block; margin-bottom: 6px; }
    </style>
</head>
<body>
    @if (!empty($demo))
        <div class="demo">DEMO LABEL — set ROYAL_MAIL_MODE=live + API credentials for production labels</div>
    @endif

    <div class="brand">Royal Mail · {{ $service['label'] ?? 'Tracked' }}</div>
    <div class="muted">Service {{ $service['code'] ?? '—' }} · Shipment {{ $shipmentId }}</div>

    <div class="box">
        <div class="muted">DELIVER TO</div>
        <div style="font-size:14px; font-weight:bold; margin-top:4px;">{{ $order->customer_name }}</div>
        <div>{{ $order->shipping_line1 }}</div>
        @if ($order->shipping_line2)<div>{{ $order->shipping_line2 }}</div>@endif
        <div>{{ $order->shipping_city }}</div>
        @if ($order->shipping_county)<div>{{ $order->shipping_county }}</div>@endif
        <div style="font-size:16px; font-weight:bold; margin-top:4px;">{{ $order->shipping_postcode }}</div>
        <div>{{ $order->shipping_country ?: 'GB' }}</div>
    </div>

    <div class="tracking">{{ $tracking }}</div>
    <div class="barcode">*|{{ $tracking }}|*</div>

    <div class="box">
        <div class="muted">RETURN / FROM</div>
        <div>{{ $shipper['company'] }}</div>
        <div>{{ $shipper['line1'] }}</div>
        <div>{{ $shipper['city'] }} {{ $shipper['postcode'] }}</div>
        <div class="muted" style="margin-top:8px;">Order {{ $order->order_number }} · Food supplements</div>
    </div>
</body>
</html>
