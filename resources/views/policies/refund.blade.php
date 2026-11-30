@extends('layouts.app')

@section('title', 'Refund & Return Policy — Islamic Crafts')

@section('content')
@php
    $email = \App\Models\StoreSetting::getValue('contact_email', 'salam@islamiccrafts.com');
    $wa = preg_replace('/[^0-9]/', '', \App\Models\StoreSetting::getValue('whatsapp_number', env('WHATSAPP_NUMBER', '923001234567')));
@endphp

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
    <div class="rounded-[2rem] bg-gradient-to-br from-[#FAF3EA] via-[#F5EADC] to-[#EFE0CE] border border-[#E2CEB9] px-6 py-10 sm:px-12 text-center shadow-sm mb-8">
        <span class="inline-block px-3.5 py-1 rounded-full bg-[#FBF6EE] border border-[#DFCBB7] text-[10px] font-semibold uppercase tracking-[0.2em] text-[#7D5838] mb-3">
            📦 Buyer Assurance
        </span>
        <h1 class="font-serif-lux italic text-4xl sm:text-5xl text-[#4A2D16] font-normal mb-2">Refund & Return Policy</h1>
        <p class="text-xs text-[#7D5A3C]">Last updated: {{ now()->format('F Y') }} • Islamic Crafts Pakistan</p>
    </div>

    <div class="rounded-[2rem] bg-[#FAF4ED] border border-[#E2CEB9] p-6 sm:p-10 shadow-xs space-y-7 text-xs sm:text-sm text-[#5C3B20] leading-relaxed">
        <section>
            <h2 class="font-serif-lux text-2xl text-[#4A2D16] font-semibold mb-2">1. Damaged or Broken in Transit Guarantee</h2>
            <p>Every handcrafted resin platter, floral piece, and calligraphy frame is packaged in multi-layer bubble cushioning inside protective boxes. In the rare event an item arrives damaged, please send us a clear <strong>unboxing photo or short video within 24 hours of delivery</strong> on WhatsApp (<strong>+{{ $wa }}</strong>) or email (<a href="mailto:{{ $email }}" class="text-[#6B4B32] font-semibold underline">{{ $email }}</a>). We will arrange a free replacement or full refund promptly.</p>
        </section>

        <section>
            <h2 class="font-serif-lux text-2xl text-[#4A2D16] font-semibold mb-2">2. Ready-Made (Non-Personalized) Items</h2>
            <p>Unused, ready-made items in their original packaging may be returned or exchanged within <strong>7 days of delivery</strong> if you received an incorrect item or a manufacturing defect. Return shipping for defective/incorrect items is fully covered by Islamic Crafts.</p>
        </section>

        <section>
            <h2 class="font-serif-lux text-2xl text-[#4A2D16] font-semibold mb-2">3. Customized & Personalized Orders</h2>
            <p>Because customized items (such as Nikkah platters with couple names, dates, or custom Arabic calligraphy) are handcrafted exclusively for you after your WhatsApp digital preview approval, they are <strong>non-refundable once crafting/resin pouring has begun</strong>, except in cases of transit damage or spelling errors on our part.</p>
        </section>

        <section>
            <h2 class="font-serif-lux text-2xl text-[#4A2D16] font-semibold mb-2">4. Order Cancellations</h2>
            <p>Standard orders may be cancelled within <strong>12 hours</strong> of placement before dispatch. Custom orders may be cancelled prior to final design approval and resin pouring.</p>
        </section>

        <section>
            <h2 class="font-serif-lux text-2xl text-[#4A2D16] font-semibold mb-2">5. Refund Processing Timeline</h2>
            <p>Approved refunds for orders paid via <strong>JazzCash</strong>, Bank Transfer, or Raast are processed back to the customer's original payment account or bank IBAN within <strong>5–7 business days</strong>.</p>
        </section>
    </div>
</div>
@endsection
