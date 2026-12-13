<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'FitCore Gym') }}</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">

    <!-- Google Fonts: Inter & Poppins (DESIGN.md) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Poppins:wght@500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        [x-cloak] { display: none !important; }
    </style>

    <!-- Scripts & Styles via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-[#F8F9FA] text-gray-900 min-h-screen flex flex-col">

    <!-- Top Navigation Bar Component -->
    <x-navbar />

    <!-- Split Screen Main Layout -->
    <main class="flex-1 grid grid-cols-1 lg:grid-cols-2" x-data="{ role: 'member', showPassword: false }">
        <!-- Left Side: Hero Banner Component -->
        <x-auth-hero />

        <!-- Right Side: Form Container Slot -->
        <div class="bg-white p-8 sm:p-12 lg:p-16 flex items-center justify-center">
            <div class="w-full max-w-md">
                <x-toast />
                {{ $slot }}
            </div>
        </div>
    </main>

</body>

</html>