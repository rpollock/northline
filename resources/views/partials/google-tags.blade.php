@php
    $enabled = (bool) config('analytics.enabled');
    $ids = array_values(array_filter([
        config('analytics.ga4_id'),
        config('analytics.ads_id'),
        config('analytics.gt_id'),
        config('analytics.merchant_id'),
    ]));
    $gtm = config('analytics.gtm_id');
    $primary = $ids[0] ?? null;
@endphp

@if ($enabled && ($primary || $gtm))
    @if ($gtm)
        <script>
            (function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
            new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
            j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
            'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
            })(window,document,'script','dataLayer','{{ $gtm }}');
        </script>
    @endif

    @if ($primary)
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ $primary }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('set', 'linker', @json(['domains' => config('analytics.linker_domains', []), 'accept_incoming' => true]));
            @foreach ($ids as $id)
            gtag('config', @json($id));
            @endforeach
        </script>
    @endif

    @stack('analytics')
@endif
