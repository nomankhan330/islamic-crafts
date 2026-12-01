<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Redirecting to Easypaisa — Islamic Crafts</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #FAF4ED; color: #432C19; }
        .font-serif-lux { font-family: 'Cormorant Garamond', serif; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-md rounded-[2rem] bg-[#FFFDF9] border border-[#E2CEB9] p-8 sm:p-10 text-center shadow-lg">
        <div class="w-16 h-16 mx-auto rounded-2xl bg-gradient-to-br from-[#00A859] to-[#007D42] text-white flex items-center justify-center text-2xl font-bold shadow-md mb-5 animate-pulse">
            ep
        </div>

        <span class="inline-block px-3 py-1 rounded-full bg-[#F5ECE1] border border-[#DFCBB7] text-[10px] font-semibold uppercase tracking-widest text-[#7D5838] mb-3">
            {{ $mode === 'live' ? '🔒 Secure Live Gateway' : '🧪 Easypaisa Sandbox Mode' }}
        </span>

        <h1 class="font-serif-lux italic text-3xl text-[#4A2D16] mb-2">
            {{ !empty($isConfirmStep) ? 'Confirming with Easypaisa...' : 'Connecting to Easypaisa...' }}
        </h1>
        <p class="text-xs text-[#7D5A3C] leading-relaxed mb-5">
            @if($order)
                Please wait while we securely transfer you to Easypaisa for Order <strong class="font-mono text-[#4A2D16]">#{{ $order->order_number }}</strong> (<strong>Rs. {{ number_format($order->total_amount, 0) }}</strong>).
            @else
                Finalizing your secure Easypaisa payment confirmation...
            @endif
        </p>

        <div class="w-full h-1.5 rounded-full bg-[#EFE2D4] overflow-hidden mb-6">
            <div class="h-full w-2/3 bg-[#00A859] rounded-full animate-pulse"></div>
        </div>

        <form id="easypaisa-auto-form" action="{{ $endpoint }}" method="POST">
            @foreach($payload as $key => $value)
                <input type="hidden" name="{{ $key }}" value="{{ $value }}">
            @endforeach

            <button type="submit" class="w-full py-3 px-6 rounded-full bg-[#00A859] hover:bg-[#008A49] text-white text-xs font-semibold shadow-sm transition-colors cursor-pointer">
                Continue to Easypaisa Now →
            </button>
        </form>

        <p class="text-[11px] text-[#9A714C] mt-4">Do not refresh or close this window.</p>
    </div>

    <script>
        window.addEventListener('load', function () {
            setTimeout(function () {
                document.getElementById('easypaisa-auto-form')?.submit();
            }, 900);
        });
    </script>
</body>
</html>
