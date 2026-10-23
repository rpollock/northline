Order {{ $order->order_number }} is on its way

Hi {{ $order->customer_name }}, {{ $order->shipping_method_label ?: 'Royal Mail' }} has your parcel.

Tracking: {{ $order->royal_mail_tracking_number }}
https://www.royalmail.com/track-your-item#/tracking-results/{{ urlencode((string) $order->royal_mail_tracking_number) }}
