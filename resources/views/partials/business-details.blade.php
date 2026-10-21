@php
    $business = config('business');
    $address = collect($business['address'])->filter()->all();
@endphp
<address class="not-italic leading-relaxed">
    <strong>{{ $business['trading_as'] }}</strong><br>
    {{ $business['structure'] }} trading as {{ $business['trading_as'] }} ({{ $business['legal_name'] }})<br>
    @foreach ($address as $line)
        {{ $line }}<br>
    @endforeach
    Email: <a href="mailto:{{ $business['email'] }}">{{ $business['email'] }}</a><br>
    Phone / WhatsApp: <a href="tel:{{ preg_replace('/[^\d+]/', '', $business['phone']) }}">{{ $business['phone'] }}</a>
</address>
