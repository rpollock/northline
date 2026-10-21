@extends('policies.layout')

@section('policy')
    <h2>Your right to cancel</h2>
    <p>If you are a consumer in the UK, you can cancel your order for any reason within <strong>14 days</strong> of the day you receive it, under the Consumer Contracts Regulations 2013.</p>
    <p>To cancel, email <a href="mailto:{{ $business['email'] }}">{{ $business['email'] }}</a> or use our <a href="{{ route('contact') }}">contact form</a> with your order number. You then have a further 14 days to send the items back.</p>

    <h2>Sealed products</h2>
    <p>For health protection and hygiene reasons, products must be returned <strong>unopened, with the seal intact</strong>. Products that have been unsealed after delivery cannot be returned unless they are faulty or not as described.</p>

    <h2>How to return an item</h2>
    <ol>
        <li>Contact us first so we can confirm the return.</li>
        <li>Pack the items securely and send them to the address below, including your order number.</li>
        <li>Use a tracked service. You pay the return postage unless the item is faulty, damaged or incorrect.</li>
    </ol>
    <p>Returns address:</p>
    @include('partials.business-details')

    <h2>Refunds</h2>
    <p>We refund you within <strong>14 days</strong> of receiving the returned items, or of receiving evidence that you have sent them back, whichever is sooner. Refunds are made to your original payment method, in {{ $business['currency'] }}.</p>
    <p>If you cancel the whole order, we also refund the standard delivery charge you paid. We may reduce a refund if an item has been handled beyond what is needed to check it.</p>

    <h2>Faulty, damaged or incorrect items</h2>
    <p>If an item is faulty, damaged in transit or not what you ordered, contact us within <strong>48 hours</strong> of delivery with your order number and photos. We will send a replacement or give a full refund, including delivery, and cover the cost of any return. This does not affect your statutory rights under the Consumer Rights Act 2015.</p>

    <h2>Cancelling before dispatch</h2>
    <p>If your order has not yet been dispatched, contact us and we will cancel it and refund you in full.</p>
@endsection
