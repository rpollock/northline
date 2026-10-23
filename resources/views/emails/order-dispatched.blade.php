<!DOCTYPE html>
<html lang="en" xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="x-apple-disable-message-reformatting">
<title>Order {{ $order->order_number }} is on its way</title>
</head>
<body style="margin:0; padding:0; background-color:#eef0f3;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#eef0f3;">
  <tr>
    <td align="center" style="padding:24px 12px;">
      <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="width:100%; max-width:600px; background-color:#ffffff; border-radius:18px; overflow:hidden;">
        <tr>
          <td align="center" style="background-color:#0b1424; padding:11px 16px; font-family:Helvetica, Arial, sans-serif; font-size:11px; line-height:16px; font-weight:700; letter-spacing:1.6px; text-transform:uppercase; color:#ffffff;">
            Evora Pharma &nbsp;·&nbsp; Dispatched
          </td>
        </tr>
        <tr>
          <td align="center" style="padding:28px 40px 8px 40px; font-family:Helvetica, Arial, sans-serif;">
            <p style="margin:0 0 10px 0; font-size:12px; line-height:16px; font-weight:700; letter-spacing:1.8px; text-transform:uppercase; color:#5b6270;">{{ $order->order_number }}</p>
            <h1 style="margin:0 0 12px 0; font-size:36px; line-height:40px; font-weight:800; letter-spacing:-1.1px; color:#0b1424;">Your order is on its way.</h1>
            <p style="margin:0; font-size:16px; line-height:25px; color:#5b6270;">Hi {{ $order->customer_name }}, {{ $order->shipping_method_label ?: 'Royal Mail' }} has your parcel. Tracking number <strong style="color:#0b1424;">{{ $order->royal_mail_tracking_number }}</strong>.</p>
          </td>
        </tr>
        <tr>
          <td align="center" style="padding:24px 40px 32px 40px;">
            <a href="https://www.royalmail.com/track-your-item#/tracking-results/{{ urlencode((string) $order->royal_mail_tracking_number) }}" style="display:inline-block; background-color:#0b1424; color:#ffffff; font-family:Helvetica, Arial, sans-serif; font-size:15px; font-weight:700; text-decoration:none; padding:14px 28px; border-radius:999px;">Track with Royal Mail</a>
          </td>
        </tr>
      </table>
    </td>
  </tr>
</table>
</body>
</html>
