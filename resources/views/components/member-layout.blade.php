@props([
    'title' => 'FitCore Athletic - Premium Gym & Performance Center',
    'activeNav' => 'packages',
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-[#F6F6F7]">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title }}</title>

        <!-- Favicon -->
        <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
        <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Poppins:wght@500;600;700;800;900&display=swap" rel="stylesheet">
        
        <style>
            [x-cloak] {
                display: none !important;
            }
        </style>

        <!-- Scripts & Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </head>
    <body class="bg-[#F6F6F7] font-sans antialiased text-[#16151A] selection:bg-[#FF5722] selection:text-white flex flex-col min-h-screen">
        <x-skeleton.top-bar />
        <div class="min-h-screen flex flex-col justify-between bg-[#F6F6F7]">
            <x-member-navbar :active="$activeNav" />

            <main class="flex-1">
                <div id="fc-page-slot">
                    {{ $slot }}
                </div>
                <div id="fc-page-skeleton" class="hidden">
                    <x-skeleton.page-shell layout="member" />
                </div>
            </main>

            <!-- Member Footer -->
            <x-member-footer />
        </div>

        <x-toast />
        <x-email-verified-modal />
        <x-avatar-error-modal />

        @stack('scripts')
        @livewireScriptConfig
    </body>
</html>
