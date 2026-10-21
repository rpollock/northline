@extends('layouts.app')

@section('title', 'Contact | Northline')
@section('meta_description', 'Contact Northline about an order, a product, or delivery.')

@section('content')
    <section class="border-b border-ap-line bg-ap-navy text-ap-white">
        <div class="ap-shell py-12 lg:py-16">
            <p class="text-xs font-bold tracking-[0.14em] text-ap-teal uppercase">Support</p>
            <h1 class="font-display mt-3 text-4xl font-bold text-ap-white sm:text-5xl">Contact</h1>
            <p class="mt-4 max-w-2xl text-sm leading-relaxed text-white/65">
                Questions about a product, an order, or delivery. We reply {{ $business['reply_time'] }}.
            </p>
        </div>
    </section>

    <section class="ap-shell grid gap-10 py-12 lg:grid-cols-[0.9fr_1.1fr] lg:py-16">
        <aside class="space-y-6">
            <div>
                <h2 class="font-display text-3xl font-bold text-ap-navy">Get in touch</h2>
                <dl class="mt-6 space-y-4 text-sm text-ap-muted">
                    <div>
                        <dt class="text-xs font-bold tracking-[0.08em] uppercase text-ap-navy">Email</dt>
                        <dd class="mt-1"><a class="underline hover:text-ap-navy" href="mailto:{{ $business['email'] }}">{{ $business['email'] }}</a></dd>
                    </div>
                    <div>
                        <dt class="text-xs font-bold tracking-[0.08em] uppercase text-ap-navy">Phone</dt>
                        <dd class="mt-1"><a class="underline hover:text-ap-navy" href="tel:{{ preg_replace('/[^\d+]/', '', $business['phone']) }}">{{ $business['phone'] }}</a></dd>
                    </div>
                    @if (filled($business['whatsapp']))
                        <div>
                            <dt class="text-xs font-bold tracking-[0.08em] uppercase text-ap-navy">Live chat</dt>
                            <dd class="mt-1"><a class="underline hover:text-ap-navy" href="https://wa.me/{{ $business['whatsapp'] }}" target="_blank" rel="noopener">Message us on WhatsApp</a></dd>
                        </div>
                    @endif
                    <div>
                        <dt class="text-xs font-bold tracking-[0.08em] uppercase text-ap-navy">Opening hours</dt>
                        <dd class="mt-1">{{ $business['hours'] }}</dd>
                    </div>
                </dl>
            </div>
            <div class="rounded-[1.4rem] border border-ap-line bg-ap-surface p-5 text-sm text-ap-muted">
                <p class="text-xs font-bold tracking-[0.08em] uppercase text-ap-navy">Registered business address</p>
                <div class="mt-3">@include('partials.business-details')</div>
            </div>
            <p class="text-sm text-ap-muted">
                See our <a class="underline" href="{{ route('policies.show', 'shipping') }}">shipping</a>,
                <a class="underline" href="{{ route('policies.show', 'returns') }}">returns</a>,
                <a class="underline" href="{{ route('policies.show', 'privacy') }}">privacy</a> and
                <a class="underline" href="{{ route('policies.show', 'terms') }}">payment terms</a>.
            </p>
        </aside>

        <form class="ap-card space-y-5 p-6 lg:p-8" action="{{ route('contact.store') }}" method="post">
            @csrf
            @if (session('status'))
                <p class="rounded-md border border-ap-teal/40 bg-ap-teal/10 px-4 py-3 text-sm text-ap-navy">{{ session('status') }}</p>
            @endif
            @if ($errors->any())
                <div class="rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif
            <div>
                <label class="mb-2 block text-xs font-bold tracking-[0.08em] text-ap-navy uppercase" for="name">Name</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" class="w-full rounded-md border border-ap-line px-4 py-3 outline-none focus:border-ap-navy" required>
            </div>
            <div>
                <label class="mb-2 block text-xs font-bold tracking-[0.08em] text-ap-navy uppercase" for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" class="w-full rounded-md border border-ap-line px-4 py-3 outline-none focus:border-ap-navy" required>
            </div>
            <div>
                <label class="mb-2 block text-xs font-bold tracking-[0.08em] text-ap-navy uppercase" for="subject">Subject</label>
                <input id="subject" name="subject" type="text" value="{{ old('subject') }}" placeholder="Order number or topic" class="w-full rounded-md border border-ap-line px-4 py-3 outline-none focus:border-ap-navy">
            </div>
            <div>
                <label class="mb-2 block text-xs font-bold tracking-[0.08em] text-ap-navy uppercase" for="message">Message</label>
                <textarea id="message" name="message" rows="6" class="w-full rounded-md border border-ap-line px-4 py-3 outline-none focus:border-ap-navy" required>{{ old('message') }}</textarea>
            </div>
            <div class="hidden" aria-hidden="true">
                <label for="website">Website</label>
                <input id="website" name="website" type="text" tabindex="-1" autocomplete="off">
            </div>
            <button type="submit" class="ap-btn">Send message</button>
            <p class="text-xs text-ap-muted">We use your details only to reply. See our <a class="underline" href="{{ route('policies.show', 'privacy') }}">privacy policy</a>.</p>
        </form>
    </section>
@endsection
