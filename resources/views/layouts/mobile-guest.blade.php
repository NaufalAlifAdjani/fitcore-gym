@props([
    'title' => 'FitCore Athletic - Mobile',
    'isAuth' => false,
])

{{--
|--------------------------------------------------------------------------
| LAYOUT MOBILE GUEST (FITCORE ATHLETIC)
|--------------------------------------------------------------------------
| PERANGKAT    : Mobile Viewport (max-w-md, responsif sentuh)
| TEMA         : Light Theme (Canvas #F6F6F7, Surface #FFFFFF, Accent #FF5722)
| TYPOGRAPHY   : Inter (Body) & Poppins (Headings)
|--------------------------------------------------------------------------
--}}

@php
    $studioName   = (string) \App\Models\Setting::get('gym_name', 'FitCore Athletic Gym');
    $currentRoute = request()->route()?->getName() ?? '';
    $isHome       = $currentRoute === 'mobile.landing.index';
    $isPackages   = $currentRoute === 'mobile.landing.packages';
    $isPtPricing  = $currentRoute === 'mobile.landing.pt-pricing';
    $isTrainers   = $currentRoute === 'mobile.landing.trainers';
    $isAbout      = $currentRoute === 'mobile.landing.about';
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-[#F6F6F7]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <meta name="theme-color" content="#F6F6F7">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title }}</title>

    <!-- Google Fonts: Inter & Poppins (DESIGN.md) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Poppins:wght@500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        [x-cloak] { display: none !important; }
        .pb-safe { padding-bottom: env(safe-area-inset-bottom, 16px); }
        .pt-safe { padding-top: env(safe-area-inset-top, 0px); }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full bg-[#F6F6F7] text-[#16151A] font-sans antialiased selection:bg-[#FF5722] selection:text-white flex flex-col justify-between {{ $isAuth ? 'py-6 px-4 sm:px-6 pt-safe pb-safe' : 'pt-safe' }}">
    <x-skeleton.top-bar />

    @if ($isAuth)
        <!-- Konten Auth Khusus Login & Register -->
        <main class="w-full max-w-sm mx-auto my-auto">
            {{ $slot }}
        </main>
    @else
        <!-- 1. STICKY HEADER MOBILE GUEST -->
        <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-[#E5E7EB] shadow-xs">
            <!-- Brand Bar & Tombol Masuk -->
            <div class="px-4 py-2.5 sm:py-3 flex items-center justify-between">
                <a href="{{ route('mobile.landing.index') }}" class="flex items-center gap-2">
                    <img src="{{ asset('images/logo/logo.png') }}" class="h-5 sm:h-5.5 w-auto object-contain" alt="FitCore">
                </a>

                <div class="flex items-center gap-2">
                    @auth
                        @php
                            $mobileDashboardRoute = match (auth()->user()->role) {
                                'trainer' => route('mobile.trainer.dashboard'),
                                'admin' => route('admin.dashboard'),
                                default => route('mobile.member.dashboard'),
                            };
                        @endphp
                        <a href="{{ $mobileDashboardRoute }}" class="px-4 py-1.5 rounded-full bg-[#FF5722] hover:bg-[#E64A19] text-white text-xs font-bold shadow-sm shadow-[#FF5722]/25 transition active:scale-95">
                            Ke Dashboard
                        </a>
                    @else
                        <a href="{{ route('mobile.register') }}" class="px-3 py-1.5 rounded-full border border-[#E5E7EB] bg-white text-[#565A66] hover:text-[#16151A] text-xs font-bold transition">
                            Daftar
                        </a>
                        <a href="{{ route('mobile.login') }}" class="px-4 py-1.5 rounded-full bg-[#FF5722] hover:bg-[#E64A19] text-white text-xs font-bold shadow-sm shadow-[#FF5722]/25 transition active:scale-95">
                            Masuk
                        </a>
                    @endauth
                </div>
            </div>

            <!-- Horizontal Navigation Chips Bar -->
            <nav class="flex items-center gap-2 px-4 pb-2.5 overflow-x-auto no-scrollbar scroll-smooth text-xs">
                <a href="{{ route('mobile.landing.index') }}"
                    class="shrink-0 px-3.5 py-1.5 rounded-full font-bold transition duration-150 {{ $isHome ? 'bg-[#FF5722] text-white shadow-sm' : 'bg-white text-[#565A66] hover:text-[#16151A] border border-[#E5E7EB]' }}">
                    Beranda
                </a>
                <a href="{{ route('mobile.landing.packages') }}"
                    class="shrink-0 px-3.5 py-1.5 rounded-full font-bold transition duration-150 {{ $isPackages ? 'bg-[#FF5722] text-white shadow-sm' : 'bg-white text-[#565A66] hover:text-[#16151A] border border-[#E5E7EB]' }}">
                    Paket Gym
                </a>
                <a href="{{ route('mobile.landing.pt-pricing') }}"
                    class="shrink-0 px-3.5 py-1.5 rounded-full font-bold transition duration-150 {{ $isPtPricing ? 'bg-[#FF5722] text-white shadow-sm' : 'bg-white text-[#565A66] hover:text-[#16151A] border border-[#E5E7EB]' }}">
                    Harga Sesi PT
                </a>
                <a href="{{ route('mobile.landing.trainers') }}"
                    class="shrink-0 px-3.5 py-1.5 rounded-full font-bold transition duration-150 {{ $isTrainers ? 'bg-[#FF5722] text-white shadow-sm' : 'bg-white text-[#565A66] hover:text-[#16151A] border border-[#E5E7EB]' }}">
                    Pelatih PT
                </a>
                <a href="{{ route('mobile.landing.about') }}"
                    class="shrink-0 px-3.5 py-1.5 rounded-full font-bold transition duration-150 {{ $isAbout ? 'bg-[#FF5722] text-white shadow-sm' : 'bg-white text-[#565A66] hover:text-[#16151A] border border-[#E5E7EB]' }}">
                    Tentang Kami
                </a>
            </nav>
        </header>

        <!-- 2. KONTEN UTAMA HALAMAN GUEST -->
        <main class="flex-1 w-full max-w-md mx-auto">
            <div id="fc-page-slot">
                {{ $slot }}
            </div>
            <div id="fc-page-skeleton" class="hidden px-4 py-5">
                <x-skeleton.page-shell layout="mobile-guest" />
            </div>
        </main>

        <!-- 3. FOOTER MOBILE GUEST -->
        <footer class="bg-white border-t border-[#E5E7EB] mt-auto py-8 px-5 text-center" x-data="{ legalModal: null }">
            <div class="flex flex-col items-center">
                <img src="{{ asset('images/logo/logo-icon.png') }}" class="w-10 h-10 object-contain mb-3" alt="FitCore">
                <span class="font-poppins font-extrabold text-base text-[#16151A] tracking-tight">FITCORE <span class="text-[#FF5722]">ATHLETIC</span></span>
                <p class="text-xs text-[#565A66] mt-1 max-w-xs leading-relaxed">
                    Studio latihan kekuatan dengan akses 24/7, presensi QR Pass, dan sesi Personal Trainer terjadwal.
                </p>

                <div class="flex flex-wrap items-center justify-center gap-x-3 gap-y-1.5 text-xs font-semibold text-[#565A66] my-4">
                    <a href="{{ route('mobile.landing.packages') }}" class="hover:text-[#FF5722] transition">Paket</a>
                    <span>•</span>
                    <a href="{{ route('mobile.landing.pt-pricing') }}" class="hover:text-[#FF5722] transition">Harga PT</a>
                    <span>•</span>
                    <a href="{{ route('mobile.landing.trainers') }}" class="hover:text-[#FF5722] transition">Pelatih</a>
                    <span>•</span>
                    <a href="{{ route('mobile.landing.about') }}" class="hover:text-[#FF5722] transition">Tentang Kami</a>
                    <span>•</span>
                    <a href="{{ route('mobile.login') }}" class="hover:text-[#FF5722] transition">Masuk Akun</a>
                </div>

                <div class="flex items-center justify-center gap-4 text-[11px] font-medium text-[#565A66] mb-3">
                    <button type="button" @click="legalModal = 'terms'" class="hover:text-[#FF5722] transition cursor-pointer">
                        Syarat &amp; Ketentuan
                    </button>
                    <span>•</span>
                    <button type="button" @click="legalModal = 'privacy'" class="hover:text-[#FF5722] transition cursor-pointer">
                        Kebijakan Privasi
                    </button>
                </div>

                <div class="text-[11px] text-[#A1A1AA] pt-3 border-t border-[#E5E7EB] w-full">
                    © {{ date('Y') }} {{ $studioName }}. Hak Cipta Dilindungi.
                </div>
            </div>

            <!-- Modal Info Syarat & Kebijakan Privasi -->
            <div
                x-cloak
                x-show="legalModal !== null"
                x-transition.opacity
                @click.self="legalModal = null"
                @keydown.escape.window="legalModal = null"
                class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 p-4 backdrop-blur-xs text-left"
                role="dialog"
                aria-modal="true"
            >
                <div class="w-full max-w-sm rounded-2xl bg-white p-5 shadow-xl border border-[#E5E7EB] space-y-3">
                    <div class="flex items-center justify-between border-b border-[#E5E7EB] pb-2.5">
                        <h3 class="font-poppins font-bold text-sm text-[#16151A]" x-text="legalModal === 'privacy' ? 'Kebijakan Privasi FitCore' : 'Syarat & Ketentuan FitCore'"></h3>
                        <button type="button" @click="legalModal = null" class="rounded-full p-1 text-[#565A66] hover:bg-gray-100" aria-label="Tutup">&times;</button>
                    </div>
                    <div class="text-xs text-[#565A66] leading-relaxed">
                        <template x-if="legalModal === 'privacy'">
                            <p>Data identitas, nomor telepon, dan bukti pembayaran member hanya digunakan untuk verifikasi keanggotaan, presensi QR Pass, dan penjadwalan sesi Personal Trainer di {{ $studioName }}.</p>
                        </template>
                        <template x-if="legalModal === 'terms'">
                            <p>Keanggotaan aktif memberikan akses studio 24/7 sesuai durasi paket. Pembelian paket sesi PT memerlukan membership aktif dengan sisa masa aktif minimal setara masa berlaku paket PT.</p>
                        </template>
                    </div>
                    <div class="flex justify-end pt-1">
                        <button type="button" @click="legalModal = null" class="px-4 py-1.5 rounded-full bg-[#FF5722] text-white text-xs font-bold hover:bg-[#E64A19] transition">
                            Mengerti
                        </button>
                    </div>
                </div>
            </div>
        </footer>
    @endif

    <!-- Notifikasi Flash Global -->
    <x-toast />

</body>
</html>