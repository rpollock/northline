@extends('policies.layout')

@section('policy')
    <h2>Who we are</h2>
    <p>This website is run by {{ $business['trading_as'] }} ("we", "us"), a {{ strtolower($business['structure']) }} business registered at the address shown on this page. Contact us at <a href="mailto:{{ $business['email'] }}">{{ $business['email'] }}</a> or {{ $business['phone'] }}.</p>

    <h2>Currency and prices</h2>
    <p>All prices are shown and charged in <strong>{{ $business['currency'] }} (pounds sterling, {{ $business['currency_symbol'] }})</strong>. Prices include VAT where applicable. Delivery charges are shown separately at checkout before you pay.</p>

    <h2>Payment terms</h2>
    <ul>
        <li>Payment is due <strong>in full when you place your order</strong>. We do not offer credit or payment in instalments.</li>
        <li>Payments are processed securely by our payment provider, Mollie. You choose from the payment methods shown at checkout, such as debit or credit card.</li>
        <li>Your card or bank account is charged once, for the order total shown at checkout.</li>
        <li>We do not dispatch an order until payment has been confirmed. If payment is not completed, the order is not processed and we may cancel it.</li>
        <li>We email you an order confirmation and a link to complete payment if it was not finished at checkout.</li>
    </ul>

    <h2>Placing an order</h2>
    <p>When you place an order you are offering to buy the items at the price shown. A contract is formed when we confirm your payment by email. We may refuse or cancel an order if an item is unavailable, if there is an obvious pricing error, or if we suspect fraud. If we cancel after you have paid, we refund you in full.</p>

    <h2>Age</h2>
    <p>You must be 18 or over to buy from this website.</p>

    <h2>What we sell</h2>
    <p>We sell food supplements: everyday vitamins, minerals and similar products. Each product page shows the name, a description of what is in the pack, and the price in {{ $business['currency'] }}, including VAT. The amount per serving and the recommended daily amount are printed on the product label.</p>

    <h2>Food supplements</h2>
    <p>These products are food supplements. They are not medicines, and they are not a substitute for a varied and balanced diet and a healthy lifestyle. Do not exceed the stated recommended daily dose. Keep them out of the reach of young children. We do not claim that any product diagnoses, treats, cures or prevents a disease.</p>

    <h2>Delivery</h2>
    <p>Delivery areas, costs and times are set out in our <a href="{{ route('policies.show', 'shipping') }}">shipping policy</a>. Risk in the goods passes to you on delivery.</p>

    <h2>Cancellations and refunds</h2>
    <p>Your right to cancel and how refunds work are set out in our <a href="{{ route('policies.show', 'returns') }}">returns and refunds policy</a>. Refunds are paid to your original payment method.</p>

    <h2>Disputes and chargebacks</h2>
    <p>If there is a problem with a payment or an order, please contact us first so we can put it right quickly.</p>

    <h2>Privacy</h2>
    <p>How we use your personal information is explained in our <a href="{{ route('policies.show', 'privacy') }}">privacy policy</a>.</p>

    <h2>Liability</h2>
    <p>Nothing in these terms limits your statutory rights as a consumer, or our liability for death or personal injury caused by negligence, or for fraud. Otherwise, our total liability for any order is limited to the amount you paid for it.</p>

    <h2>Governing law</h2>
    <p>These terms are governed by the laws of England and Wales. You may bring proceedings in the courts of England and Wales, or in your local courts where the law allows.</p>
@endsection
