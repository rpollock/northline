@extends('policies.layout')

@section('policy')
    <h2>Who we are</h2>
    <p>{{ $business['trading_as'] }} is the data controller for personal information collected through this website. Our contact details are shown on this page. Contact us at <a href="mailto:{{ $business['email'] }}">{{ $business['email'] }}</a> with any privacy question.</p>

    <h2>What we collect</h2>
    <ul>
        <li><strong>Order details:</strong> name, email address, phone number, delivery address, items ordered and order history.</li>
        <li><strong>Account details:</strong> if you create an account, your login email and a securely hashed password.</li>
        <li><strong>Messages:</strong> anything you send us through the contact form or by email.</li>
        <li><strong>Newsletter:</strong> your email address, if you sign up.</li>
        <li><strong>Usage data:</strong> pages viewed, device and browser type, and referring site, collected through cookies and similar technology.</li>
    </ul>
    <p>We do not see or store your full card or bank details. Payments are handled by our payment provider.</p>

    <h2>How we use it and our legal basis</h2>
    <ul>
        <li>To take payment, deliver your order and provide customer service — <em>performance of a contract</em>.</li>
        <li>To keep accounting and tax records — <em>legal obligation</em>.</li>
        <li>To prevent fraud and keep the site secure — <em>legitimate interests</em>.</li>
        <li>To send marketing emails, only if you opt in — <em>consent</em>. You can unsubscribe at any time.</li>
        <li>To measure and improve the website — <em>consent</em>, through analytics cookies.</li>
    </ul>

    <h2>Who we share it with</h2>
    <p>We share personal information only with service providers who help us run the shop, and only as needed:</p>
    <ul>
        <li>Mollie B.V. — payment processing</li>
        <li>Royal Mail — delivery and tracking</li>
        <li>Our website hosting and email providers</li>
        <li>Google — website analytics, where you allow analytics cookies</li>
    </ul>
    <p>We never sell your personal information. We may disclose information where required by law.</p>

    <h2>International transfers</h2>
    <p>Some providers may process data outside the UK. Where they do, we rely on UK adequacy regulations or approved contractual safeguards.</p>

    <h2>How long we keep it</h2>
    <p>Order and payment records are kept for six years to meet UK tax rules. Account details are kept until you ask us to close your account. Contact messages are kept for up to two years. Newsletter details are kept until you unsubscribe.</p>

    <h2>Cookies</h2>
    <p>We use essential cookies to run your basket, checkout and account login. With your consent, we also use analytics cookies to understand how the site is used. You can block or delete cookies in your browser settings.</p>

    <h2>Your rights</h2>
    <p>Under UK data protection law you can ask to access, correct or delete your information, object to or restrict how we use it, ask for a copy in a portable format, and withdraw consent at any time. Email <a href="mailto:{{ $business['email'] }}">{{ $business['email'] }}</a> and we will reply within one month.</p>
    <p>If you are unhappy with how we handle your information, you can complain to the Information Commissioner's Office at <a href="https://ico.org.uk" target="_blank" rel="noopener">ico.org.uk</a>.</p>
@endsection
