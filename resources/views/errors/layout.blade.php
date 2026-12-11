@php
    $delaySeconds = (int) ($delaySeconds ?? 3);

    try {
        $authUser = auth()->check() ? auth()->user() : null;
    } catch (\Throwable) {
        $authUser = null;
    }

    $berandaUrl = \App\Support\RedirectUrlHelper::resolveRoleFallbackUrl($authUser, request());
    $redirectUrl = \App\Support\RedirectUrlHelper::resolveSafePreviousUrl(request(), $berandaUrl);
    $hasDistinctPrevious = $redirectUrl !== $berandaUrl;
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="refresh" content="{{ $delaySeconds }};url={{ $redirectUrl }}">
    <title>{{ $code }} - {{ $heading }} | FitCore Athletic</title>

    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css'])
    @endif

    <style>
        body { font-family: 'Inter', system-ui, -apple-system, sans-serif; }
        h1 { font-family: 'Poppins', system-ui, -apple-system, sans-serif; }
    </style>
</head>
<body class="bg-[#F6F6F7] font-sans antialiased text-[#16151A] min-h-screen flex items-center justify-center p-4 sm:p-6 selection:bg-[#FF5722] selection:text-white">
    <div class="w-full max-w-md sm:max-w-lg mx-auto text-center">
        <div class="mb-6 sm:mb-7 flex items-center justify-center">
            <img src="{{ asset('images/logo/logo.png') }}" alt="FitCore" class="h-8 sm:h-9 w-auto object-contain">
        </div>

        <div class="bg-white border border-[#E5E7EB] border-t-4 border-t-[#FF5722] rounded-2xl p-6 sm:p-10 shadow-sm">
            <p class="text-[11px] font-bold uppercase tracking-widest text-[#FF5722] mb-2">
                HTTP {{ $code }} &bull; {{ $label }}
            </p>
            <h1 class="font-poppins text-xl sm:text-2xl font-extrabold text-[#16151A] tracking-tight leading-snug">
                {{ $heading }}
            </h1>
            <p class="mt-2.5 text-sm text-[#565A66] font-inter leading-relaxed">
                {{ $description }}
            </p>

            <div class="mt-5 inline-flex items-center justify-center gap-2 rounded-full border border-[#E5E7EB] bg-[#F6F6F7] px-3.5 py-1.5 text-xs font-medium text-[#565A66]">
                <span class="h-1.5 w-1.5 rounded-full bg-[#FF5722]" aria-hidden="true"></span>
                <span id="fc-redirect-status" aria-live="polite">
                    Mengalihkan kembali dalam <span id="fc-redirect-countdown" class="font-bold text-[#16151A] tabular-nums">{{ $delaySeconds }}</span> detik&hellip;
                </span>
            </div>

            <div class="mt-6 flex flex-col sm:flex-row items-center justify-center gap-2.5">
                <a
                    href="{{ $redirectUrl }}"
                    class="w-full sm:w-auto inline-flex items-center justify-center rounded-full bg-[#FF5722] px-7 py-3 font-inter text-xs font-bold uppercase tracking-wider text-white shadow-sm hover:bg-[#E64A19] transition focus:outline-none focus:ring-2 focus:ring-[#FF5722] focus:ring-offset-2 focus:ring-offset-white"
                >
                    <span>{{ $hasDistinctPrevious ? 'Kembali ke Halaman Sebelumnya' : 'Kembali ke Beranda' }}</span>
                </a>

                @if ($hasDistinctPrevious)
                    <a
                        href="{{ $berandaUrl }}"
                        class="w-full sm:w-auto inline-flex items-center justify-center rounded-full border border-[#E5E7EB] bg-white px-6 py-3 font-inter text-xs font-bold uppercase tracking-wider text-[#565A66] hover:bg-[#F6F6F7] hover:text-[#16151A] transition focus:outline-none focus:ring-2 focus:ring-[#E5E7EB] focus:ring-offset-2 focus:ring-offset-white"
                    >
                        <span>Ke Beranda</span>
                    </a>
                @endif
            </div>
        </div>

        <p class="mt-6 text-xs text-[#565A66] font-inter">
            &copy; {{ date('Y') }} FitCore Athletic. Hak cipta dilindungi undang-undang.
        </p>
    </div>

    <script>
        (function () {
            var target = @js($redirectUrl);
            var remaining = {{ $delaySeconds }};
            var counterEl = document.getElementById('fc-redirect-countdown');
            var statusEl = document.getElementById('fc-redirect-status');

            var timer = window.setInterval(function () {
                remaining -= 1;

                if (remaining <= 0) {
                    window.clearInterval(timer);
                    if (statusEl) {
                        statusEl.textContent = 'Mengalihkan kembali...';
                    }
                    window.location.replace(target);
                    return;
                }

                if (counterEl) {
                    counterEl.textContent = String(remaining);
                }
            }, 1000);
        })();
    </script>
</body>
</html>

