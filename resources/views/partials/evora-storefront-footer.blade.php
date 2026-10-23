@php
    $storefront = rtrim((string) config('services.catalogue.url'), '/');
@endphp
<footer class="mt-20 border-t border-ap-line bg-ap-navy text-ap-white">
    <div class="ap-shell grid gap-10 py-14 md:grid-cols-[1.4fr_1fr_1fr]">
        <div>
            <p class="font-display text-3xl font-bold text-ap-white">Evora</p>
            <p class="mt-4 max-w-md text-sm leading-relaxed text-white/65">
                Research-use laboratory kits and peptide pens with clear specifications and tracked UK delivery.
            </p>
        </div>
        <div>
            <p class="text-xs font-bold tracking-[0.14em] uppercase text-ap-teal">Explore</p>
            <ul class="mt-4 space-y-2 text-sm text-white/75">
                <li><a href="{{ $storefront }}/products" class="hover:text-white">All products</a></li>
                <li><a href="{{ $storefront }}/news" class="hover:text-white">News</a></li>
                <li><a href="{{ $storefront }}/collections/weight-management" class="hover:text-white">Weight Management</a></li>
                <li><a href="{{ $storefront }}/collections/strength-recovery" class="hover:text-white">Strength &amp; Recovery</a></li>
                <li><a href="{{ $storefront }}/affiliates" class="hover:text-white">Affiliates</a></li>
                <li><a href="{{ $storefront }}/account/login" class="hover:text-white">Customer login</a></li>
                <li><a href="{{ $storefront }}/contact" class="hover:text-white">Contact</a></li>
            </ul>
        </div>
        <div>
            <p class="text-xs font-bold tracking-[0.14em] uppercase text-ap-teal">Important</p>
            <p class="mt-4 text-sm leading-relaxed text-white/65">
                Products are supplied strictly for laboratory research purposes and are not intended for human or veterinary use.
            </p>
            <ul class="mt-4 space-y-2 text-sm text-white/55">
                <li><a href="{{ $storefront }}/sitemap.xml" class="hover:text-white">Sitemap</a></li>
                <li><a href="{{ $storefront }}/llms.txt" class="hover:text-white">llms.txt</a></li>
                <li><a href="{{ $storefront }}/feeds/google-merchant.xml" class="hover:text-white">Google product feed</a></li>
            </ul>
        </div>
    </div>
    <div class="border-t border-white/10">
        <p class="ap-shell py-4 text-xs text-white/45">
            For laboratory research purposes only.
        </p>
    </div>
</footer>
