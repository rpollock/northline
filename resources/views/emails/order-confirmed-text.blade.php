Order {{ $order->order_number }} confirmed

Hi {{ $order->customer_name }}, we’ve received your payment of £{{ number_format((float) $order->total, 2) }}. We’ll despatch it with {{ $order->shipping_method_label ?: 'Royal Mail Special Delivery' }} and email you the tracking number.

@foreach ($order->items as $item)
{{ $item->product_name }} × {{ $item->quantity }} — £{{ number_format((float) $item->line_total, 2) }}
@endforeach
@if ((float) $order->discount_amount > 0)
Discount: −£{{ number_format((float) $order->discount_amount, 2) }}
@endif
Shipping: £{{ number_format((float) $order->shipping_amount, 2) }}
Total paid: £{{ number_format((float) $order->total, 2) }}

{{ $order->formattedShippingAddress() }}

Questions: {{ config('business.email') }}
