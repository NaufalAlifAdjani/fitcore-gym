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
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Montserrat:wght@700;800;900&display=swap" rel="stylesheet">
        
        <style>
            [x-cloak] {
                display: none !important;
            }
        </style>

        <!-- Scripts & Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-[#F6F6F7] font-sans antialiased text-[#16151A] selection:bg-[#FF5722] selection:text-white flex flex-col min-h-screen">
        <div class="min-h-screen flex flex-col justify-between bg-[#F6F6F7]">
            <x-member-navbar :active="$activeNav" />

            <main class="flex-1">
                {{ $slot }}
            </main>

            <!-- Member Footer -->
            <footer class="mt-auto border-t border-[#E5E7EB] bg-white py-5 px-4 sm:px-6 lg:px-8">
                <div class="mx-auto max-w-7xl flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-[#565A66]">
                    <p>© {{ date('Y') }} FitCore Athletic Gym Indonesia. Seluruh Hak Cipta Dilindungi.</p>
                    <div class="flex items-center gap-6">
                        <a href="#" class="hover:text-[#FF5722] transition">Syarat &amp; Ketentuan</a>
                        <a href="#" class="hover:text-[#FF5722] transition">Kebijakan Privasi</a>
                        <a href="#" class="hover:text-[#FF5722] transition">Bantuan</a>
                    </div>
                </div>
            </footer>
        </div>

        <x-toast />
        <x-email-verified-modal />
        <x-avatar-error-modal />
    </body>
</html>
