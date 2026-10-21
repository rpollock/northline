Pay £{{ number_format((float) $order->total, 2) }} for order {{ $order->order_number }}

Hi {{ $order->customer_name }}, your order is reserved. Open the payment link below — we ship Royal Mail Special Delivery once it lands.

Pay now: {{ $paymentUrl }}

@foreach ($order->items as $item)
{{ $item->product_name }} × {{ $item->quantity }} — £{{ number_format((float) $item->line_total, 2) }}
@endforeach
@if ((float) $order->discount_amount > 0)
Discount: −£{{ number_format((float) $order->discount_amount, 2) }}
@endif
Shipping: £{{ number_format((float) $order->shipping_amount, 2) }}
Total to pay: £{{ number_format((float) $order->total, 2) }}
