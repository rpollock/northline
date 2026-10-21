@extends('policies.layout')

@php
    $service = $shipping['services']['special_delivery'];
    $symbol = $business['currency_symbol'];
@endphp

@section('policy')
    <h2>Where we deliver</h2>
    <p>We deliver to addresses in the <strong>United Kingdom</strong> only.</p>

    <h2>Delivery service and cost</h2>
    <p>All orders are sent by <strong>{{ $service['label'] }}</strong>, which is tracked and signed for.</p>
    <ul>
        <li>Standard delivery: <strong>{{ $symbol }}{{ number_format($service['price'], 2) }}</strong> per order</li>
        <li>Orders of <strong>{{ $symbol }}{{ number_format($shipping['free_shipping_threshold'], 0) }} or more</strong> (after any discount): <strong>free</strong></li>
    </ul>
    <p>The delivery charge is shown at checkout before you pay.</p>

    <h2>Dispatch times</h2>
    <p>Paid orders placed before <strong>4pm, Monday to Friday</strong>, are dispatched the same working day. Orders placed after 4pm, at weekends or on UK bank holidays are dispatched the next working day. We dispatch only once payment has been confirmed.</p>
    <p>Most orders arrive by 1pm on the next working day after dispatch. Royal Mail delivery times are not guaranteed during strikes, severe weather or other events outside our control.</p>

    <h2>Tracking</h2>
    <p>We email you a Royal Mail tracking number as soon as your order is dispatched.</p>

    <h2>Packaging</h2>
    <p>Orders are packed in plain, protective packaging.</p>

    <h2>Delivery address</h2>
    <p>Please check your delivery address at checkout. If you spot a mistake, email <a href="mailto:{{ $business['email'] }}">{{ $business['email'] }}</a> as soon as possible and we will update it if the order has not yet been dispatched.</p>

    <h2>Damaged, missing or late parcels</h2>
    <p>If your parcel arrives damaged, has an item missing, or has not arrived within three working days of dispatch, contact us within <strong>48 hours</strong> with your order number and, where relevant, photos. We will arrange a replacement or refund, or open a claim with Royal Mail. See our <a href="{{ route('policies.show', 'returns') }}">returns and refunds policy</a>.</p>
@endsection
