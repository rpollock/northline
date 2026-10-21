@extends('layouts.app')

@section('title', 'Contact | Northline')
@section('meta_description', 'Contact Northline about an order, a product, or delivery.')

@section('content')
    <section class="border-b border-ap-line bg-ap-navy text-ap-white">
        <div class="ap-shell py-12 lg:py-16">
            <p class="text-xs font-bold tracking-[0.14em] text-ap-teal uppercase">Support</p>
            <h1 class="font-display mt-3 text-4xl font-bold text-ap-white sm:text-5xl">Contact</h1>
            <p class="mt-4 max-w-2xl text-sm leading-relaxed text-white/65">
                Questions about a product, an order, or delivery.
            </p>
        </div>
    </section>

    <section class="ap-shell grid gap-10 py-12 lg:grid-cols-[0.9fr_1.1fr] lg:py-16">
        <aside>
            <h2 class="font-display text-3xl font-bold text-ap-navy">How we can help</h2>
            <ul class="mt-6 space-y-3 text-sm leading-relaxed text-ap-muted">
                <li>What is in a product</li>
                <li>Order and delivery questions</li>
                <li>Catalogue availability</li>
            </ul>
            <p class="mt-8 rounded-[1.4rem] border border-ap-line bg-ap-surface p-5 text-sm text-ap-muted">
                Food supplements are not medicines. We can help with orders, and we do not give medical advice.
            </p>
        </aside>

        <form class="ap-card space-y-5 p-6 lg:p-8" action="#" method="post" onsubmit="return false;">
            @csrf
            <div>
                <label class="mb-2 block text-xs font-bold tracking-[0.08em] text-ap-navy uppercase" for="name">Name</label>
                <input id="name" name="name" type="text" class="w-full rounded-md border border-ap-line px-4 py-3 outline-none focus:border-ap-navy" required>
            </div>
            <div>
                <label class="mb-2 block text-xs font-bold tracking-[0.08em] text-ap-navy uppercase" for="email">Email</label>
                <input id="email" name="email" type="email" class="w-full rounded-md border border-ap-line px-4 py-3 outline-none focus:border-ap-navy" required>
            </div>
            <div>
                <label class="mb-2 block text-xs font-bold tracking-[0.08em] text-ap-navy uppercase" for="message">Message</label>
                <textarea id="message" name="message" rows="6" class="w-full rounded-md border border-ap-line px-4 py-3 outline-none focus:border-ap-navy" required></textarea>
            </div>
            <button type="submit" class="ap-btn">Send message</button>
            <p class="text-xs text-ap-muted">Demo form — wire to mail/CRM when ready.</p>
        </form>
    </section>
@endsection
