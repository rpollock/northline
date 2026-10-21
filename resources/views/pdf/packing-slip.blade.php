<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Packing slip {{ $order->order_number }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #0b1424; }
        h1 { font-size: 22px; margin: 0 0 4px; }
        h2 { font-size: 14px; margin: 18px 0 6px; text-transform: uppercase; letter-spacing: 0.06em; }
        .muted { color: #6b7280; }
        .row { width: 100%; overflow: hidden; margin-bottom: 16px; }
        .col { width: 48%; float: left; }
        .col + .col { float: right; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { border-bottom: 1px solid #e6e8ec; padding: 8px 4px; text-align: left; }
        th { font-size: 10px; text-transform: uppercase; letter-spacing: 0.06em; color: #6b7280; }
        .badge { display: inline-block; background: #2de4a4; padding: 3px 8px; font-weight: bold; font-size: 10px; }
        .footer { margin-top: 28px; font-size: 10px; color: #6b7280; }
    </style>
</head>
<body>
    <div class="row">
        <div class="col">
            <h1>Northline</h1>
            <div class="muted">Packing slip / order slip</div>
            <div style="margin-top:10px;" class="badge">{{ strtoupper($order->status) }}</div>
        </div>
        <div class="col" style="text-align:right;">
            <strong>{{ $order->order_number }}</strong><br>
            {{ optional($order->paid_at ?? $order->created_at)->format('d M Y H:i') }}<br>
            {{ $order->shipping_method_label }}
        </div>
    </div>

    <div class="row">
        <div class="col">
            <h2>Ship from</h2>
            {{ $shipper['company'] }}<br>
            {{ $shipper['name'] }}<br>
            {{ $shipper['line1'] }}<br>
            @if ($shipper['line2']){{ $shipper['line2'] }}<br>@endif
            {{ $shipper['city'] }} {{ $shipper['postcode'] }}
        </div>
        <div class="col">
            <h2>Ship to</h2>
            {!! nl2br(e($order->formattedShippingAddress())) !!}<br>
            {{ $order->email }}
            @if ($order->phone)<br>{{ $order->phone }}@endif
        </div>
    </div>

    <h2>Items to pick</h2>
    <table>
        <thead>
            <tr>
                <th>Product</th>
                <th>Qty</th>
                <th>Unit</th>
                <th>Line</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($order->items as $item)
                <tr>
                    <td>{{ $item->product_name }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>£{{ number_format((float) $item->unit_price, 2) }}</td>
                    <td>£{{ number_format((float) $item->line_total, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div style="margin-top:16px; text-align:right;">
        Subtotal £{{ number_format((float) $order->subtotal, 2) }}<br>
        Shipping £{{ number_format((float) $order->shipping_amount, 2) }}<br>
        @if ((float) $order->discount_amount > 0)
            Discount −£{{ number_format((float) $order->discount_amount, 2) }}<br>
        @endif
        <strong>Total £{{ number_format((float) $order->total, 2) }}</strong>
    </div>

    @if ($order->royal_mail_tracking_number)
        <h2>Royal Mail</h2>
        Tracking: <strong>{{ $order->royal_mail_tracking_number }}</strong>
    @endif

    <div class="footer">
        Food supplements, not medicines. Generated {{ now()->toDateTimeString() }}.
    </div>
</body>
</html>
