@php
    $catalogue = rtrim((string) config('services.catalogue.url'), '/');
    $backUrl = session('storefront.return_to') ?: ($catalogue !== '' ? $catalogue.'/cart' : route('cart.show'));
@endphp
<a href="{{ $backUrl }}" data-site-back class="{{ $backClass ?? 'inline-flex items-center text-sm font-semibold text-ap-navy underline' }}">Back</a>
<script>
    if (!window.evoraSiteBack) {
        window.evoraSiteBack = true;
        document.addEventListener('click', (event) => {
        const link = event.target.closest('[data-site-back]');
        if (!link) return;

        let previous = null;
        try {
            previous = document.referrer ? new URL(document.referrer) : null;
        } catch (error) {
            previous = null;
        }

        const sameSite = previous && previous.host === location.host && !previous.pathname.startsWith('/checkout/handoff');
            if (sameSite && window.history.length > 1) {
                event.preventDefault();
                history.back();
            }
        });
    }
</script>
