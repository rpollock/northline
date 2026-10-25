Someone placed an order

{{ $order->customer_name }} placed order {{ $order->order_number }} for £{{ number_format((float) $order->total, 2) }}
{{ $order->email }}@if ($order->phone) · {{ $order->phone }}@endif

@foreach ($order->items as $item)
{{ $item->product_name }} × {{ $item->quantity }} — £{{ number_format((float) $item->line_total, 2) }}
@endforeach

{{ $order->formattedShippingAddress() }}

{{ url('/admin/orders/'.$order->getKey().'/edit') }}
