@extends('admin.layouts.admin')

@section('title', 'Storefront Settings')
@section('header_title', 'Storefront Settings')

@section('content')

<div class="max-w-4xl space-y-6">

    <!-- Espresso Header -->
    <div class="relative rounded-[2rem] bg-gradient-to-br from-[#4A2E19] via-[#5B3A20] to-[#361F0E] text-[#FAF4ED] p-6 sm:p-8 shadow-md overflow-hidden">
        <div class="pointer-events-none absolute -top-16 -right-16 w-56 h-56 rounded-full bg-[#C6A47E]/15 blur-3xl"></div>
        <div class="relative">
            <span class="inline-flex items-center space-x-2 px-3 py-1 rounded-full bg-[#FAF4ED]/10 border border-[#DFCBB7]/25 text-[10px] font-semibold uppercase tracking-[0.2em] text-[#E6C9A8] mb-3">
                <span>⚙️</span>
                <span>Studio Configuration</span>
            </span>
            <h2 class="font-serif-lux italic text-3xl text-[#FDF8F1] font-normal">Manage Storefront Details</h2>
            <p class="text-xs sm:text-sm text-[#DBC4AC] mt-1">Update your WhatsApp concierge number, Instagram links, delivery rules, and announcement bar anytime.</p>
        </div>
    </div>

    <form action="{{ route('admin.settings.update') }}" method="POST" class="bg-[#FAF4ED] border border-[#E8DACB] rounded-3xl p-6 sm:p-8 shadow-xs space-y-6">
        @csrf

        <!-- Contact & Social -->
        <div>
            <h3 class="font-serif-lux text-xl font-semibold text-[#4A301A] pb-2 mb-4 border-b border-[#EADBCC]">Contact & Social Channels</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-[#52351E] mb-1.5">WhatsApp Number (with country code) *</label>
                    <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number', $settings['whatsapp_number']) }}" required placeholder="923001234567" class="w-full bg-[#F5ECE1] border border-[#DFCBB7] rounded-xl px-4 py-2.5 text-xs text-[#432C19] outline-none focus:border-[#6B4B32]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#52351E] mb-1.5">Contact Email</label>
                    <input type="email" name="contact_email" value="{{ old('contact_email', $settings['contact_email']) }}" placeholder="salam@islamiccrafts.com" class="w-full bg-[#F5ECE1] border border-[#DFCBB7] rounded-xl px-4 py-2.5 text-xs text-[#432C19] outline-none focus:border-[#6B4B32]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#52351E] mb-1.5">Instagram Handle</label>
                    <input type="text" name="instagram_handle" value="{{ old('instagram_handle', $settings['instagram_handle']) }}" placeholder="@islamiccrafts" class="w-full bg-[#F5ECE1] border border-[#DFCBB7] rounded-xl px-4 py-2.5 text-xs text-[#432C19] outline-none focus:border-[#6B4B32]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#52351E] mb-1.5">Instagram Profile URL</label>
                    <input type="text" name="instagram_url" value="{{ old('instagram_url', $settings['instagram_url']) }}" placeholder="https://instagram.com/islamiccrafts" class="w-full bg-[#F5ECE1] border border-[#DFCBB7] rounded-xl px-4 py-2.5 text-xs text-[#432C19] outline-none focus:border-[#6B4B32]">
                </div>
            </div>
        </div>

        <!-- Delivery & Studio -->
        <div>
            <h3 class="font-serif-lux text-xl font-semibold text-[#4A301A] pb-2 mb-4 border-b border-[#EADBCC]">Shipping & Studio Hours</h3>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-[#52351E] mb-1.5">Free Delivery Above (Rs.)</label>
                    <input type="number" name="free_delivery_threshold" value="{{ old('free_delivery_threshold', $settings['free_delivery_threshold']) }}" min="0" class="w-full bg-[#F5ECE1] border border-[#DFCBB7] rounded-xl px-4 py-2.5 text-xs text-[#432C19] outline-none focus:border-[#6B4B32]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#52351E] mb-1.5">Standard Delivery Fee (Rs.)</label>
                    <input type="number" name="delivery_fee" value="{{ old('delivery_fee', $settings['delivery_fee']) }}" min="0" class="w-full bg-[#F5ECE1] border border-[#DFCBB7] rounded-xl px-4 py-2.5 text-xs text-[#432C19] outline-none focus:border-[#6B4B32]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#52351E] mb-1.5">Studio Hours</label>
                    <input type="text" name="studio_hours" value="{{ old('studio_hours', $settings['studio_hours']) }}" class="w-full bg-[#F5ECE1] border border-[#DFCBB7] rounded-xl px-4 py-2.5 text-xs text-[#432C19] outline-none focus:border-[#6B4B32]">
                </div>
            </div>
        </div>

        <!-- Announcement Banner -->
        <div>
            <h3 class="font-serif-lux text-xl font-semibold text-[#4A301A] pb-2 mb-4 border-b border-[#EADBCC]">Top Announcement Bar</h3>
            <label class="block text-xs font-semibold text-[#52351E] mb-1.5">Storefront Announcement Text</label>
            <input type="text" name="announcement_text" value="{{ old('announcement_text', $settings['announcement_text']) }}" class="w-full bg-[#F5ECE1] border border-[#DFCBB7] rounded-xl px-4 py-2.5 text-xs text-[#432C19] outline-none focus:border-[#6B4B32]">
        </div>

        <!-- JazzCash Payment Gateway Settings -->
        <div class="rounded-2xl bg-[#F5ECE1]/80 border border-[#DFCBB7] p-5 sm:p-6 space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-[#E4D1BD]">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-[#9C1C23] to-[#C8232C] text-white font-bold flex items-center justify-center text-xs shadow-xs flex-shrink-0">
                        JC
                    </div>
                    <div>
                        <h3 class="font-serif-lux text-xl font-semibold text-[#4A301A] leading-tight">JazzCash Payment Gateway</h3>
                        <p class="text-[11px] text-[#8A6749]">Enable or disable JazzCash Wallet & Card checkout anytime</p>
                    </div>
                </div>

                <!-- Enable / Disable Visual Switch -->
                <label class="inline-flex items-center space-x-3 cursor-pointer select-none bg-[#FAF4ED] border border-[#DFCBB7] px-4 py-2 rounded-full shadow-2xs">
                    <div class="relative">
                        <input type="checkbox"
                               id="jazzcash-enabled-toggle"
                               name="jazzcash_enabled"
                               value="1"
                               {{ old('jazzcash_enabled', $settings['jazzcash_enabled']) === '1' ? 'checked' : '' }}
                               class="sr-only peer">
                        <div class="w-10 h-5 bg-[#D8C5B2] rounded-full peer peer-checked:bg-emerald-600 transition-colors"></div>
                        <div class="absolute top-0.5 left-0.5 w-4 h-4 bg-white rounded-full shadow-xs transition-transform peer-checked:translate-x-5"></div>
                    </div>
                    <span id="jazzcash-toggle-label" class="text-xs font-semibold {{ $settings['jazzcash_enabled'] === '1' ? 'text-emerald-800' : 'text-[#7A5A3E]' }}">
                        {{ $settings['jazzcash_enabled'] === '1' ? '● Enabled on Checkout' : '○ Disabled (Hidden)' }}
                    </span>
                </label>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-[#52351E] mb-1.5">Environment Mode</label>
                    <select name="jazzcash_mode" class="w-full bg-[#FAF4ED] border border-[#DFCBB7] rounded-xl px-4 py-2.5 text-xs text-[#432C19] outline-none focus:border-[#6B4B32]">
                        <option value="sandbox" {{ old('jazzcash_mode', $settings['jazzcash_mode']) === 'sandbox' ? 'selected' : '' }}>🧪 Sandbox (Testing Mode)</option>
                        <option value="live" {{ old('jazzcash_mode', $settings['jazzcash_mode']) === 'live' ? 'selected' : '' }}>🔒 Live (Production Mode)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#52351E] mb-1.5">Merchant ID (<code>pp_MerchantID</code>)</label>
                    <input type="text" name="jazzcash_merchant_id" value="{{ old('jazzcash_merchant_id', $settings['jazzcash_merchant_id']) }}" placeholder="e.g. MC12345" class="w-full font-mono bg-[#FAF4ED] border border-[#DFCBB7] rounded-xl px-4 py-2.5 text-xs text-[#432C19] outline-none focus:border-[#6B4B32]">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#52351E] mb-1.5">Password (<code>pp_Password</code>)</label>
                    <input type="password" name="jazzcash_password" value="{{ old('jazzcash_password', $settings['jazzcash_password']) }}" placeholder="JazzCash Merchant Password" class="w-full font-mono bg-[#FAF4ED] border border-[#DFCBB7] rounded-xl px-4 py-2.5 text-xs text-[#432C19] outline-none focus:border-[#6B4B32]">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#52351E] mb-1.5">Integrity Salt (HMAC Key)</label>
                    <input type="password" name="jazzcash_integrity_salt" value="{{ old('jazzcash_integrity_salt', $settings['jazzcash_integrity_salt']) }}" placeholder="JazzCash Integrity Salt" class="w-full font-mono bg-[#FAF4ED] border border-[#DFCBB7] rounded-xl px-4 py-2.5 text-xs text-[#432C19] outline-none focus:border-[#6B4B32]">
                </div>
            </div>

            <div class="rounded-xl bg-[#FAF4ED] border border-[#E4D1BD] p-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-[11px]">
                <div class="min-w-0">
                    <span class="font-semibold text-[#52351E] block">Return / Callback URL (Paste in JazzCash Portal):</span>
                    <code class="text-[#8A6749] break-all">{{ route('payment.jazzcash.callback') }}</code>
                </div>
                <button type="button" onclick="navigator.clipboard.writeText('{{ route('payment.jazzcash.callback') }}'); this.textContent='Copied ✓'; setTimeout(()=>this.textContent='Copy URL',1500);" class="px-3 py-1.5 rounded-lg bg-[#6B4B32] text-white text-[11px] font-semibold flex-shrink-0 cursor-pointer">
                    Copy URL
                </button>
            </div>
        </div>

        <!-- Easypaisa Payment Gateway Settings -->
        <div class="rounded-2xl bg-[#F5ECE1]/80 border border-[#DFCBB7] p-5 sm:p-6 space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-[#E4D1BD]">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-[#00A859] to-[#007D42] text-white font-bold flex items-center justify-center text-xs shadow-xs flex-shrink-0">
                        ep
                    </div>
                    <div>
                        <h3 class="font-serif-lux text-xl font-semibold text-[#4A301A] leading-tight">Easypaisa Payment Gateway</h3>
                        <p class="text-[11px] text-[#8A6749]">Enable or disable Easypaisa Mobile Account & Card checkout anytime</p>
                    </div>
                </div>

                <!-- Enable / Disable Visual Switch -->
                <label class="inline-flex items-center space-x-3 cursor-pointer select-none bg-[#FAF4ED] border border-[#DFCBB7] px-4 py-2 rounded-full shadow-2xs">
                    <div class="relative">
                        <input type="checkbox"
                               id="easypaisa-enabled-toggle"
                               name="easypaisa_enabled"
                               value="1"
                               {{ old('easypaisa_enabled', $settings['easypaisa_enabled']) === '1' ? 'checked' : '' }}
                               class="sr-only peer">
                        <div class="w-10 h-5 bg-[#D8C5B2] rounded-full peer peer-checked:bg-emerald-600 transition-colors"></div>
                        <div class="absolute top-0.5 left-0.5 w-4 h-4 bg-white rounded-full shadow-xs transition-transform peer-checked:translate-x-5"></div>
                    </div>
                    <span id="easypaisa-toggle-label" class="text-xs font-semibold {{ $settings['easypaisa_enabled'] === '1' ? 'text-emerald-800' : 'text-[#7A5A3E]' }}">
                        {{ $settings['easypaisa_enabled'] === '1' ? '● Enabled on Checkout' : '○ Disabled (Hidden)' }}
                    </span>
                </label>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-[#52351E] mb-1.5">Environment Mode</label>
                    <select name="easypaisa_mode" class="w-full bg-[#FAF4ED] border border-[#DFCBB7] rounded-xl px-4 py-2.5 text-xs text-[#432C19] outline-none focus:border-[#6B4B32]">
                        <option value="sandbox" {{ old('easypaisa_mode', $settings['easypaisa_mode']) === 'sandbox' ? 'selected' : '' }}>🧪 Sandbox (Testing Mode)</option>
                        <option value="live" {{ old('easypaisa_mode', $settings['easypaisa_mode']) === 'live' ? 'selected' : '' }}>🔒 Live (Production Mode)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#52351E] mb-1.5">Store ID (<code>storeId</code>)</label>
                    <input type="text" name="easypaisa_store_id" value="{{ old('easypaisa_store_id', $settings['easypaisa_store_id']) }}" placeholder="e.g. 12345" class="w-full font-mono bg-[#FAF4ED] border border-[#DFCBB7] rounded-xl px-4 py-2.5 text-xs text-[#432C19] outline-none focus:border-[#6B4B32]">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#52351E] mb-1.5">Hash Key (AES-128 Key)</label>
                    <input type="password" name="easypaisa_hash_key" value="{{ old('easypaisa_hash_key', $settings['easypaisa_hash_key']) }}" placeholder="Easypay 16-char Hash Key" class="w-full font-mono bg-[#FAF4ED] border border-[#DFCBB7] rounded-xl px-4 py-2.5 text-xs text-[#432C19] outline-none focus:border-[#6B4B32]">
                </div>
            </div>

            <div class="rounded-xl bg-[#FAF4ED] border border-[#E4D1BD] p-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-[11px]">
                <div class="min-w-0">
                    <span class="font-semibold text-[#52351E] block">PostBack / Callback URL (Paste in Easypay Merchant Portal):</span>
                    <code class="text-[#8A6749] break-all">{{ route('payment.easypaisa.callback') }}</code>
                </div>
                <button type="button" onclick="navigator.clipboard.writeText('{{ route('payment.easypaisa.callback') }}'); this.textContent='Copied ✓'; setTimeout(()=>this.textContent='Copy URL',1500);" class="px-3 py-1.5 rounded-lg bg-[#00A859] text-white text-[11px] font-semibold flex-shrink-0 cursor-pointer">
                    Copy URL
                </button>
            </div>
        </div>

        <div class="pt-2 flex justify-end">
            <button type="submit" class="btn-luxury px-7 py-3 rounded-full text-xs font-semibold shadow-sm cursor-pointer">
                Save Storefront Settings ✨
            </button>
        </div>
    </form>

</div>

<script>
function bindGatewayToggle(toggleId, labelId) {
    document.getElementById(toggleId)?.addEventListener('change', function () {
        const label = document.getElementById(labelId);
        if (!label) return;
        if (this.checked) {
            label.textContent = '● Enabled on Checkout';
            label.classList.remove('text-[#7A5A3E]');
            label.classList.add('text-emerald-800');
        } else {
            label.textContent = '○ Disabled (Hidden)';
            label.classList.remove('text-emerald-800');
            label.classList.add('text-[#7A5A3E]');
        }
    });
}
bindGatewayToggle('jazzcash-enabled-toggle', 'jazzcash-toggle-label');
bindGatewayToggle('easypaisa-enabled-toggle', 'easypaisa-toggle-label');
</script>

@endsection
