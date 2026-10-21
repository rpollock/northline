<!DOCTYPE html>
<html lang="en" xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="x-apple-disable-message-reformatting">
<title>Pay £{{ number_format((float) $order->total, 2) }} for order {{ $order->order_number }}</title>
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
            Order reserved &nbsp;·&nbsp; Pay to dispatch &nbsp;·&nbsp; Special Delivery by 1pm
          </td>
        </tr>
        <tr>
          <td class="ev-pad" align="center" style="padding:28px 40px 8px 40px; font-family:Helvetica, Arial, sans-serif;">
            <p style="margin:0 0 10px 0; font-family:Helvetica, Arial, sans-serif; font-size:12px; line-height:16px; font-weight:700; letter-spacing:1.8px; text-transform:uppercase; color:#5b6270;">{{ $order->order_number }}</p>
            <h1 class="ev-h1" style="margin:0 0 12px 0; font-family:Helvetica, Arial, sans-serif; font-size:36px; line-height:40px; font-weight:800; letter-spacing:-1.1px; color:#0b1424;">Pay £{{ number_format((float) $order->total, 2) }} to dispatch.</h1>
            <p style="margin:0; font-family:Helvetica, Arial, sans-serif; font-size:16px; line-height:25px; color:#5b6270;">Hi {{ $order->customer_name }}, your order is reserved. Open the payment link below — we ship Royal Mail Special Delivery once it lands.</p>
          </td>
        </tr>
        <tr>
          <td class="ev-pad" align="center" style="padding:24px 40px 8px 40px;">
            <a href="{{ $paymentUrl }}" style="display:inline-block; background-color:#0b1424; color:#ffffff; font-family:Helvetica, Arial, sans-serif; font-size:15px; font-weight:700; letter-spacing:0.4px; text-decoration:none; padding:14px 28px; border-radius:999px;">Pay £{{ number_format((float) $order->total, 2) }} now</a>
          </td>
        </tr>
        <tr>
          <td class="ev-pad" style="padding:20px 40px 0 40px;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#f5f6f7; border-radius:14px;">
              <tr>
                <td style="padding:20px; font-family:Helvetica, Arial, sans-serif;">
                  <p style="margin:0 0 12px 0; font-family:Helvetica, Arial, sans-serif; font-size:12px; line-height:16px; font-weight:700; letter-spacing:1.8px; text-transform:uppercase; color:#5b6270;">Amount due</p>
                  @foreach ($order->items as $item)
                  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                    <tr>
                      <td style="padding:6px 0; font-family:Helvetica, Arial, sans-serif; font-size:14px; line-height:20px; color:#5b6270;">{{ $item->product_name }} × {{ $item->quantity }}</td>
                      <td align="right" style="padding:6px 0; font-family:Helvetica, Arial, sans-serif; font-size:14px; line-height:20px; font-weight:700; color:#0b1424;">£{{ number_format((float) $item->line_total, 2) }}</td>
                    </tr>
                  </table>
                  @endforeach
                  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                    @if ((float) $order->discount_amount > 0)
                    <tr>
                      <td style="padding:10px 0 6px 0; border-top:1px solid #e6e8ec; font-family:Helvetica, Arial, sans-serif; font-size:14px; line-height:20px; color:#5b6270;">Discount</td>
                      <td align="right" style="padding:10px 0 6px 0; border-top:1px solid #e6e8ec; font-family:Helvetica, Arial, sans-serif; font-size:14px; line-height:20px; font-weight:700; color:#0b1424;">−£{{ number_format((float) $order->discount_amount, 2) }}</td>
                    </tr>
                    @endif
                    <tr>
                      <td style="padding:10px 0 6px 0; border-top:1px solid #e6e8ec; font-family:Helvetica, Arial, sans-serif; font-size:14px; line-height:20px; color:#5b6270;">Shipping</td>
                      <td align="right" style="padding:10px 0 6px 0; border-top:1px solid #e6e8ec; font-family:Helvetica, Arial, sans-serif; font-size:14px; line-height:20px; font-weight:700; color:#0b1424;">£{{ number_format((float) $order->shipping_amount, 2) }}</td>
                    </tr>
                    <tr>
                      <td style="padding:6px 0 0 0; font-family:Helvetica, Arial, sans-serif; font-size:16px; line-height:22px; font-weight:800; color:#0b1424;">Total to pay</td>
                      <td align="right" style="padding:6px 0 0 0; font-family:Helvetica, Arial, sans-serif; font-size:16px; line-height:22px; font-weight:800; color:#0b1424;">£{{ number_format((float) $order->total, 2) }}</td>
                    </tr>
                  </table>
                </td>
              </tr>
            </table>
          </td>
        </tr>
        <tr>
          <td class="ev-pad" style="padding:20px 40px 32px 40px; font-family:Helvetica, Arial, sans-serif; font-size:13px; line-height:20px; color:#5b6270;">
            If the button does not work, paste this link into your browser:<br>
            <a href="{{ $paymentUrl }}" style="color:#0b1424; word-break:break-all;">{{ $paymentUrl }}</a>
          </td>
        </tr>
      </table>
    </td>
  </tr>
</table>
</body>
</html>
