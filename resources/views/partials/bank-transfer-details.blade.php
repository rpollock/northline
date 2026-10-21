@php
    $bank = $bankDetails ?? config('payments.bank');
    $reference = $reference ?? null;
@endphp
<div class="rounded-[1.4rem] border border-ap-line bg-ap-surface p-6 text-left text-sm">
    <p class="text-xs font-bold tracking-[0.14em] uppercase text-ap-muted">Bank transfer</p>
    <dl class="mt-4 space-y-2">
        <div class="flex justify-between gap-4">
            <dt class="text-ap-muted">Account name</dt>
            <dd class="font-semibold text-ap-navy">{{ $bank['account_name'] }}</dd>
        </div>
        <div class="flex justify-between gap-4">
            <dt class="text-ap-muted">Sort code</dt>
            <dd class="font-semibold text-ap-navy">{{ $bank['sort_code'] }}</dd>
        </div>
        <div class="flex justify-between gap-4">
            <dt class="text-ap-muted">Account number</dt>
            <dd class="font-semibold text-ap-navy">{{ $bank['account_number'] }}</dd>
        </div>
        @if ($reference)
            <div class="flex justify-between gap-4">
                <dt class="text-ap-muted">Reference</dt>
                <dd class="font-semibold text-ap-navy">{{ $reference }}</dd>
            </div>
        @endif
    </dl>
    <p class="mt-4 text-xs text-ap-muted">
        Use the order number as the payment reference. WhatsApp
        <a class="font-semibold text-ap-navy underline" href="https://wa.me/{{ $bank['whatsapp'] }}">+{{ $bank['whatsapp'] }}</a>
        or Telegram
        <a class="font-semibold text-ap-navy underline" href="https://t.me/{{ $bank['telegram'] }}">@{{ $bank['telegram'] }}</a>
        if you need a hand.
    </p>
</div>
