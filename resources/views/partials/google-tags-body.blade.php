@php
    $gtm = config('analytics.gtm_id');
@endphp
@if (config('analytics.enabled') && filled($gtm))
    <noscript>
        <iframe src="https://www.googletagmanager.com/ns.html?id={{ $gtm }}"
                height="0" width="0" style="display:none;visibility:hidden"
                title="Google Tag Manager"></iframe>
    </noscript>
@endif
