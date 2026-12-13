@props([
    'title' => 'FitCore Athletic - Portal Member',
    'activeNav' => null,
    'active' => null,
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-[#F6F6F7]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'FitCore Athletic - Portal Member' }}</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">

    <!-- Google Fonts: Inter & Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Poppins:wght@500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Styles / Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="min-h-screen flex flex-col bg-[#F6F6F7] font-sans text-[#16151A] antialiased selection:bg-[#FF5722] selection:text-white">
    <x-skeleton.top-bar />

    <!-- NAVBAR -->
    <x-member-navbar :active="$active ?? $activeNav" />

    <!-- CONTENT WRAPPER -->
    <main class="flex-1 w-full">
        <div id="fc-page-slot">
            {{ $slot }}
        </div>
        <div id="fc-page-skeleton" class="hidden">
            <x-skeleton.page-shell layout="member" />
        </div>
    </main>

    <!-- SHARED MEMBER FOOTER -->
    <x-member-footer />

    <x-toast />
    <x-email-verified-modal />
    <x-avatar-error-modal />

    @livewireScriptConfig
</body>
</html>
