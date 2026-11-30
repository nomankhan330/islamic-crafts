@extends('layouts.app')

@section('title', 'Terms & Conditions — Islamic Crafts')

@section('content')
@php
    $email = \App\Models\StoreSetting::getValue('contact_email', 'salam@islamiccrafts.com');
@endphp

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
    <div class="rounded-[2rem] bg-gradient-to-br from-[#FAF3EA] via-[#F5EADC] to-[#EFE0CE] border border-[#E2CEB9] px-6 py-10 sm:px-12 text-center shadow-sm mb-8">
        <span class="inline-block px-3.5 py-1 rounded-full bg-[#FBF6EE] border border-[#DFCBB7] text-[10px] font-semibold uppercase tracking-[0.2em] text-[#7D5838] mb-3">
            📜 Storefront Agreement
        </span>
        <h1 class="font-serif-lux italic text-4xl sm:text-5xl text-[#4A2D16] font-normal mb-2">Terms & Conditions</h1>
        <p class="text-xs text-[#7D5A3C]">Last updated: {{ now()->format('F Y') }} • Islamic Crafts Pakistan</p>
    </div>

    <div class="rounded-[2rem] bg-[#FAF4ED] border border-[#E2CEB9] p-6 sm:p-10 shadow-xs space-y-7 text-xs sm:text-sm text-[#5C3B20] leading-relaxed">
        <section>
            <h2 class="font-serif-lux text-2xl text-[#4A2D16] font-semibold mb-2">1. Acceptance of Terms</h2>
            <p>By browsing or placing an order on <strong>Islamic Crafts</strong>, you agree to these Terms & Conditions, our <a href="{{ route('privacy') }}" class="text-[#6B4B32] font-semibold underline">Privacy Policy</a>, and our <a href="{{ route('refund') }}" class="text-[#6B4B32] font-semibold underline">Refund & Return Policy</a>.</p>
        </section>

        <section>
            <h2 class="font-serif-lux text-2xl text-[#4A2D16] font-semibold mb-2">2. Handcrafted Nature of Products</h2>
            <p>All resin art, pressed floral pieces, calligraphy plaques, and crochet accessories are 100% handmade in our studio. Subtle variations in floral petal placement, gold-leaf dispersion, or natural color tones are a hallmark of authentic craftsmanship and make each piece one-of-a-kind.</p>
        </section>

        <section>
            <h2 class="font-serif-lux text-2xl text-[#4A2D16] font-semibold mb-2">3. Pricing & Payments</h2>
            <p>All prices listed on our website are in <strong>Pakistani Rupees (PKR)</strong>. We accept Cash on Delivery (COD), Direct Bank Transfer / Raast, and secure online payments via <strong>JazzCash</strong> (Mobile Wallet and Debit/Credit Cards). Promotional codes (such as <code>CRAFTY10</code>) are subject to eligibility and expiry rules.</p>
        </section>

        <section>
            <h2 class="font-serif-lux text-2xl text-[#4A2D16] font-semibold mb-2">4. Production & Delivery Timelines</h2>
            <ul class="list-disc pl-5 space-y-1.5">
                <li><strong>Ready-Made Items:</strong> Dispatched within 2–3 business days across Pakistan.</li>
                <li><strong>Custom / Personalized Orders:</strong> Require 4–7 business days for multi-layer resin curing, detailing, and quality inspection before dispatch.</li>
                <li>Delivery timelines depend on your city and courier transit schedules; live order status can be checked anytime on our <a href="{{ route('orders.track') }}" class="text-[#6B4B32] font-semibold underline">Track Order</a> page.</li>
            </ul>
        </section>

        <section>
            <h2 class="font-serif-lux text-2xl text-[#4A2D16] font-semibold mb-2">5. Intellectual Property & Governing Law</h2>
            <p>All studio photography, designs, branding, and content belong to <strong>Islamic Crafts</strong> and may not be reproduced without permission. These terms are governed by the laws of the Islamic Republic of Pakistan. For inquiries, write to <a href="mailto:{{ $email }}" class="text-[#6B4B32] font-semibold underline">{{ $email }}</a>.</p>
        </section>
    </div>
</div>
@endsection
