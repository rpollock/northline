@php
    $storefront = rtrim((string) config('services.catalogue.url'), '/');
@endphp
<!DOCTYPE html>
<html lang="en" xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="x-apple-disable-message-reformatting">
<title>Order {{ $order->order_number }} confirmed</title>
<style>
  @media only screen and (max-width: 620px) {
    .ev-wrap { width: 100% !important; }
    .ev-pad { padding-left: 22px !important; padding-right: 22px !important; }
    .ev-h1 { font-size: 32px !important; line-height: 37px !important; }
  }
</style>
</head>
<body style="margin:0; padding:0; background-color:#eef0f3; -webkit-text-size-adjust:100%;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#eef0f3;">
  <tr>
    <td align="center" style="padding:24px 12px;">
      <table role="presentation" class="ev-wrap" width="100%" cellpadding="0" cellspacing="0" border="0" style="width:100%; max-width:600px; background-color:#ffffff; border-radius:18px; overflow:hidden;">
        <tr>
          <td align="center" style="background-color:#0b1424; padding:11px 16px; font-family:Helvetica, Arial, sans-serif; font-size:11px; line-height:16px; font-weight:700; letter-spacing:1.6px; text-transform:uppercase; color:#ffffff;">
            Evora Pharma &nbsp;·&nbsp; Payment received
          </td>
        </tr>
        <tr>
          <td class="ev-pad" align="center" style="padding:28px 40px 8px 40px; font-family:Helvetica, Arial, sans-serif;">
            <p style="margin:0 0 10px 0; font-size:12px; line-height:16px; font-weight:700; letter-spacing:1.8px; text-transform:uppercase; color:#5b6270;">{{ $order->order_number }}</p>
            <h1 class="ev-h1" style="margin:0 0 12px 0; font-size:36px; line-height:40px; font-weight:800; letter-spacing:-1.1px; color:#0b1424;">Thank you, your order is confirmed.</h1>
            <p style="margin:0; font-size:16px; line-height:25px; color:#5b6270;">Hi {{ $order->customer_name }}, we’ve received your payment of £{{ number_format((float) $order->total, 2) }}. We’ll despatch it with {{ $order->shipping_method_label ?: 'Royal Mail Special Delivery' }} and email you the tracking number.</p>
          </td>
        </tr>
        <tr>
          <td class="ev-pad" style="padding:20px 40px 0 40px;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#f5f6f7; border-radius:14px;">
              <tr>
                <td style="padding:20px; font-family:Helvetica, Arial, sans-serif;">
                  @foreach ($order->items as $item)
                  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                    <tr>
                      <td style="padding:6px 0; font-size:14px; line-height:20px; color:#5b6270;">{{ $item->product_name }} × {{ $item->quantity }}</td>
                      <td align="right" style="padding:6px 0; font-size:14px; line-height:20px; font-weight:700; color:#0b1424;">£{{ number_format((float) $item->line_total, 2) }}</td>
                    </tr>
                  </table>
                  @endforeach
                  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                    @if ((float) $order->discount_amount > 0)
                    <tr>
                      <td style="padding:10px 0 6px 0; border-top:1px solid #e6e8ec; font-size:14px; color:#5b6270;">Discount @if ($order->discount_code)({{ $order->discount_code }})@endif</td>
                      <td align="right" style="padding:10px 0 6px 0; border-top:1px solid #e6e8ec; font-size:14px; font-weight:700; color:#0b1424;">−£{{ number_format((float) $order->discount_amount, 2) }}</td>
                    </tr>
                    @endif
                    <tr>
                      <td style="padding:10px 0 6px 0; border-top:1px solid #e6e8ec; font-size:14px; color:#5b6270;">Shipping</td>
                      <td align="right" style="padding:10px 0 6px 0; border-top:1px solid #e6e8ec; font-size:14px; font-weight:700; color:#0b1424;">£{{ number_format((float) $order->shipping_amount, 2) }}</td>
                    </tr>
                    <tr>
                      <td style="padding:6px 0 0 0; font-size:16px; font-weight:800; color:#0b1424;">Total paid</td>
                      <td align="right" style="padding:6px 0 0 0; font-size:16px; font-weight:800; color:#0b1424;">£{{ number_format((float) $order->total, 2) }}</td>
                    </tr>
                  </table>
                </td>
              </tr>
            </table>
          </td>
        </tr>
        <tr>
          <td class="ev-pad" style="padding:20px 40px 0 40px; font-family:Helvetica, Arial, sans-serif; font-size:14px; line-height:22px; color:#152033; white-space:pre-line;">{{ $order->formattedShippingAddress() }}</td>
        </tr>
        <tr>
          <td class="ev-pad" align="center" style="padding:24px 40px 8px 40px;">
            <a href="{{ $storefront }}/products" style="display:inline-block; background-color:#0b1424; color:#ffffff; font-family:Helvetica, Arial, sans-serif; font-size:15px; font-weight:700; text-decoration:none; padding:14px 28px; border-radius:999px;">Back to Evora</a>
          </td>
        </tr>
        <tr>
          <td class="ev-pad" style="padding:16px 40px 32px 40px; font-family:Helvetica, Arial, sans-serif; font-size:13px; line-height:20px; color:#5b6270;">
            Questions about this order? Email <a href="mailto:{{ config('business.email') }}" style="color:#0b1424;">{{ config('business.email') }}</a>.
            Products are supplied for laboratory research purposes and are not for human or veterinary use.
          </td>
        </tr>
      </table>
    </td>
  </tr>
</table>
</body>
</html>
