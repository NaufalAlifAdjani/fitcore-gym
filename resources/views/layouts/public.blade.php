{{--
|--------------------------------------------------------------------------
| FitCore Athletic - Web Desktop UI
|--------------------------------------------------------------------------
| ROLE         : GUEST / PUBLIK & AUTHENTICATED
| MODUL        : Public Desktop Layout Shell
| FILE         : resources/views/layouts/public.blade.php
| TEMA         : Light Theme (Canvas #F6F6F7, Surface #FFFFFF, Accent #FF5722)
| DESKRIPSI    : Layout shell web desktop untuk halaman informasi publik
|                (Landing Page, Katalog Paket, Profil Trainer, Tentang Kami).
|--------------------------------------------------------------------------
--}}

@props([
    'title' => 'FitCore Athletic - Gym & Performance Center',
    'activeTab' => 'home',
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-[#F6F6F7]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title }}</title>

    <!-- Google Fonts: Inter & Poppins (DESIGN.md) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700;800;900&display=swap" rel="stylesheet">

    <style>
        [x-cloak] { display: none !important; }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-[#F6F6F7] text-[#16151A] font-sans antialiased selection:bg-[#FF5722] selection:text-white">

    <!-- 1. STICKY TOP NAVBAR DESKTOP -->
    <x-navbar :active-tab="$activeTab" />

    <!-- 2. MAIN CONTENT -->
    <main class="flex-1 w-full">
        {{ $slot }}
    </main>

    <!-- 3. FOOTER DESKTOP -->
    <footer class="bg-white text-[#16151A] pt-16 pb-12 border-t border-[#E5E7EB] mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-10 pb-12 border-b border-[#E5E7EB]">
                <!-- Kolom 1: Brand & Filosofi -->
                <div class="md:col-span-1 space-y-4">
                    <a href="{{ route('landing.index') }}" class="flex items-center gap-3">
                        <img src="{{ asset('images/logo/logo.png') }}" alt="FitCore Athletic" class="h-9 w-auto object-contain">
                    </a>
                    <p class="text-xs text-[#565A66] leading-relaxed">
                        Pusat kebugaran berstandar kejuaraan internasional, pelatih berlisensi tersertifikasi, dan kultur disiplin tanpa kompromi untuk performa atletik puncak.
                    </p>
                </div>

                <!-- Kolom 2: Jam Operasional -->
                <div class="space-y-3">
                    <h4 class="font-poppins font-bold text-sm text-[#16151A] uppercase tracking-wider">Jam Operasional</h4>
                    <div class="space-y-2 text-xs text-[#565A66]">
                        <div class="flex justify-between border-b border-[#E5E7EB] pb-1.5">
                            <span>Akses Member</span>
                            <span class="font-bold text-emerald-600">24 Jam Nonstop (24/7)</span>
                        </div>
                        <div class="flex justify-between border-b border-[#E5E7EB] pb-1.5">
                            <span>Sesi Personal Trainer</span>
                            <span class="font-bold text-[#16151A]">06:00 – 22:00 WIB</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Hari Libur Nasional</span>
                            <span class="font-bold text-emerald-600">Tetap Buka 24 Jam</span>
                        </div>
                    </div>
                </div>

                <!-- Kolom 3: Navigasi Cepat -->
                <div class="space-y-3">
                    <h4 class="font-poppins font-bold text-sm text-[#16151A] uppercase tracking-wider">Navigasi</h4>
                    <ul class="space-y-2 text-xs text-[#565A66]">
                        <li><a href="{{ route('landing.packages') }}" class="hover:text-[#FF5722] transition">Katalog Paket Membership</a></li>
                        <li><a href="{{ route('landing.pt-pricing') }}" class="hover:text-[#FF5722] transition">Harga Sesi Personal Trainer</a></li>
                        <li><a href="{{ route('landing.trainers') }}" class="hover:text-[#FF5722] transition">Daftar Personal Trainer</a></li>
                        <li><a href="{{ route('landing.about') }}" class="hover:text-[#FF5722] transition">Visi &amp; Galeri Fasilitas</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-[#FF5722] transition">Portal Masuk Member</a></li>
                    </ul>
                </div>

                <!-- Kolom 4: Lokasi Studio -->
                <div class="space-y-3">
                    <h4 class="font-poppins font-bold text-sm text-[#16151A] uppercase tracking-wider">Studio SCBD</h4>
                    <p class="text-xs text-[#565A66] leading-relaxed">
                        FitCore Athletic Center, Sudirman Central Business District (SCBD) Lot 8, Jakarta Selatan 12190.
                    </p>
                    <p class="text-xs text-[#565A66]">
                        WhatsApp: <span class="font-bold text-[#16151A]">+62 812-0000-0001</span><br>
                        Email: <span class="font-bold text-[#16151A]">contact@fitcore.test</span>
                    </p>
                </div>
            </div>

            <div class="pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-[#565A66]">
                <p>© {{ date('Y') }} FitCore Athletic Gym Indonesia. Seluruh Hak Cipta Dilindungi.</p>
                <div class="flex items-center gap-6">
                    <a href="#" class="hover:text-[#FF5722] transition">Syarat &amp; Ketentuan</a>
                    <a href="#" class="hover:text-[#FF5722] transition">Kebijakan Privasi</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Notifikasi Global Toast -->
    <x-toast />

</body>
</html>