@extends('layouts.app')

@section('title', 'Privacy Policy — Islamic Crafts')

@section('content')
@php
    $email = \App\Models\StoreSetting::getValue('contact_email', 'salam@islamiccrafts.com');
    $wa = preg_replace('/[^0-9]/', '', \App\Models\StoreSetting::getValue('whatsapp_number', env('WHATSAPP_NUMBER', '923001234567')));
@endphp

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
    <div class="rounded-[2rem] bg-gradient-to-br from-[#FAF3EA] via-[#F5EADC] to-[#EFE0CE] border border-[#E2CEB9] px-6 py-10 sm:px-12 text-center shadow-sm mb-8">
        <span class="inline-block px-3.5 py-1 rounded-full bg-[#FBF6EE] border border-[#DFCBB7] text-[10px] font-semibold uppercase tracking-[0.2em] text-[#7D5838] mb-3">
            🔒 Legal & Trust
        </span>
        <h1 class="font-serif-lux italic text-4xl sm:text-5xl text-[#4A2D16] font-normal mb-2">Privacy Policy</h1>
        <p class="text-xs text-[#7D5A3C]">Last updated: {{ now()->format('F Y') }} • Islamic Crafts Pakistan</p>
    </div>

    <div class="rounded-[2rem] bg-[#FAF4ED] border border-[#E2CEB9] p-6 sm:p-10 shadow-xs space-y-7 text-xs sm:text-sm text-[#5C3B20] leading-relaxed">
        <section>
            <h2 class="font-serif-lux text-2xl text-[#4A2D16] font-semibold mb-2">1. Information We Collect</h2>
            <p>When you place an order, submit a custom craft inquiry, or subscribe to our VIP newsletter on <strong>Islamic Crafts</strong>, we collect only the details required to fulfill your request: your full name, mobile/WhatsApp number, email address (optional), shipping address, city, and any personalization text or reference photos you share.</p>
        </section>

        <section>
            <h2 class="font-serif-lux text-2xl text-[#4A2D16] font-semibold mb-2">2. How We Use Your Information</h2>
            <ul class="list-disc pl-5 space-y-1.5">
                <li>To handcraft, personalize, package, and deliver your orders safely across Pakistan via registered courier partners.</li>
                <li>To share order confirmations, digital resin/calligraphy previews, and live delivery tracking updates.</li>
                <li>To process secure payments via Cash on Delivery (COD), Bank Transfer, or JazzCash Payment Gateway.</li>
                <li>To send seasonal collection updates only if you explicitly subscribe to our newsletter (you may unsubscribe anytime).</li>
            </ul>
        </section>

        <section>
            <h2 class="font-serif-lux text-2xl text-[#4A2D16] font-semibold mb-2">3. Payment Security (JazzCash & Online Payments)</h2>
            <p>All online payments made via <strong>JazzCash</strong> (Mobile Wallet or Debit/Credit Card) are processed directly on JazzCash's encrypted, PCI-compliant payment servers. <strong>Islamic Crafts never stores your JazzCash MPIN, OTP, or credit/debit card numbers</strong> on our servers. We only record the transaction reference ID and payment status to confirm your order.</p>
        </section>

        <section>
            <h2 class="font-serif-lux text-2xl text-[#4A2D16] font-semibold mb-2">4. Cookies & Browser Storage</h2>
            <p>We use essential session cookies to keep your Shopping Bag active during checkout, and browser local storage to remember your Saved Favorites (Wishlist) for your convenience.</p>
        </section>

        <section>
            <h2 class="font-serif-lux text-2xl text-[#4A2D16] font-semibold mb-2">5. Data Protection & Contact</h2>
            <p>We never sell, rent, or trade your personal details to third parties. Information is shared strictly with our courier and payment partners for order fulfillment. For any privacy questions or data deletion requests, contact us at <a href="mailto:{{ $email }}" class="text-[#6B4B32] font-semibold underline">{{ $email }}</a> or WhatsApp <strong>+{{ $wa }}</strong>.</p>
        </section>
    </div>
</div>
@endsection
