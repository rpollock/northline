<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Someone placed an order</title>
</head>
<body style="margin:0; padding:0; background-color:#eef0f3;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#eef0f3;">
  <tr>
    <td align="center" style="padding:24px 12px;">
      <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="width:100%; max-width:600px; background-color:#ffffff; border-radius:18px; overflow:hidden;">
        <tr>
          <td align="center" style="background-color:#0b1424; padding:11px 16px; font-family:Helvetica, Arial, sans-serif; font-size:11px; font-weight:700; letter-spacing:1.6px; text-transform:uppercase; color:#ffffff;">Someone placed an order</td>
        </tr>
        <tr>
          <td style="padding:28px 40px 8px 40px; font-family:Helvetica, Arial, sans-serif;">
            <p style="margin:0 0 10px 0; font-size:12px; font-weight:700; letter-spacing:1.8px; text-transform:uppercase; color:#5b6270;">{{ $order->order_number }}</p>
            <h1 style="margin:0 0 12px 0; font-size:32px; line-height:36px; font-weight:800; color:#0b1424;">{{ $order->customer_name }} placed an order for £{{ number_format((float) $order->total, 2) }}</h1>
            <p style="margin:0; font-size:16px; line-height:25px; color:#5b6270;">{{ $order->email }}@if ($order->phone) · {{ $order->phone }}@endif</p>
          </td>
        </tr>
        <tr>
          <td style="padding:20px 40px 0 40px; font-family:Helvetica, Arial, sans-serif; font-size:15px; line-height:24px; color:#152033;">
            @foreach ($order->items as $item)
              <p style="margin:0 0 6px 0;">{{ $item->product_name }} × {{ $item->quantity }} — £{{ number_format((float) $item->line_total, 2) }}</p>
            @endforeach
          </td>
        </tr>
        <tr>
          <td style="padding:18px 40px 0 40px; font-family:Helvetica, Arial, sans-serif; font-size:15px; line-height:24px; color:#152033; white-space:pre-line;">{{ $order->formattedShippingAddress() }}</td>
        </tr>
        <tr>
          <td align="center" style="padding:24px 40px 32px 40px;">
            <a href="{{ url('/admin/orders/'.$order->getKey().'/edit') }}" style="display:inline-block; background-color:#0b1424; color:#ffffff; font-family:Helvetica, Arial, sans-serif; font-size:15px; font-weight:700; text-decoration:none; padding:14px 28px; border-radius:999px;">Open order</a>
          </td>
        </tr>
      </table>
    </td>
  </tr>
</table>
</body>
</html>
