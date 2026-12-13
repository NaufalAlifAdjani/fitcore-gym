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
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Poppins:wght@500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        [x-cloak] { display: none !important; }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-[#F6F6F7] text-[#16151A] font-sans antialiased selection:bg-[#FF5722] selection:text-white">
    <x-skeleton.top-bar />

    <!-- 1. STICKY TOP NAVBAR DESKTOP -->
    <x-navbar :active-tab="$activeTab" />

    <!-- 2. MAIN CONTENT -->
    <main class="flex-1 w-full">
        <div id="fc-page-slot">
            {{ $slot }}
        </div>
        <div id="fc-page-skeleton" class="hidden">
            <x-skeleton.page-shell layout="public" />
        </div>
    </main>

    <!-- 3. FOOTER DESKTOP (Single Source of Truth) -->
    <x-footer />

    <!-- Notifikasi Global Toast -->
    <x-toast />

</body>
</html>