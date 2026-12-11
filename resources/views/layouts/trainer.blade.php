<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'FitCore PT Portal - Personal Trainer' }}</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Montserrat:wght@700;800;900&family=Poppins:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>

    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body class="font-sans antialiased bg-[#F6F6F7] text-[#16151A]">
    <x-skeleton.top-bar />
    <div x-data="{ sidebarOpen: false, showLogoutModal: false }" x-on:keydown.escape.window="showLogoutModal = false"
        class="min-h-screen flex">
        <!-- Mobile Backdrop Overlay -->
        <div x-cloak x-show="sidebarOpen" x-transition.opacity x-on:click="sidebarOpen = false"
            class="fixed inset-0 z-40 bg-gray-900/50 backdrop-blur-sm lg:hidden" aria-hidden="true"></div>

        <!-- Left Sidebar -->
        <aside x-bind:class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
            class="fixed inset-y-0 left-0 z-50 flex w-64 flex-col justify-between border-r border-gray-100 bg-white transition-transform duration-200 lg:translate-x-0"
            aria-label="Navigasi PT Portal">
            <div class="flex flex-col">
                <!-- Brand Logo -->
                <div class="flex items-center gap-3 px-6 pt-6 pb-5 border-b border-gray-100 mb-4">
                    <img src="{{ asset('images/logo/logo.png') }}" alt="FitCore" class="h-7 w-auto object-contain">
                </div>

                <!-- Main Menu Header -->
                <div class="px-5 mb-2.5">
                    <span class="text-[11px] font-bold text-[#565A66] tracking-wider uppercase font-inter">
                        MAIN MENU
                    </span>
                </div>

                <!-- Navigation Items List -->
                <nav class="space-y-1 px-3">
                    <!-- 1. Dashboard -->
                    <a href="{{ route('trainer.dashboard') }}"
                        class="flex items-center gap-3.5 rounded-xl px-4 py-3 font-inter text-sm font-semibold transition duration-150 {{ request()->routeIs('trainer.dashboard') ? 'bg-[#FF5722] text-white shadow-sm' : 'text-[#16151A] hover:bg-gray-50 hover:text-[#FF5722]' }}">
                        <svg class="h-5 w-5 shrink-0 {{ request()->routeIs('trainer.dashboard') ? 'text-white' : 'text-[#565A66]' }}"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M4 5a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM14 5a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1v-4zM14 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1v-4z" />
                        </svg>
                        <span>Dashboard</span>
                    </a>

                    <!-- 2. Jadwal Sesi PT -->
                    <a href="{{ route('trainer.sessions.index') }}"
                        class="flex items-center gap-3.5 rounded-xl px-4 py-3 font-inter text-sm font-semibold transition duration-150 {{ request()->routeIs('trainer.sessions.*') ? 'bg-[#FF5722] text-white shadow-sm' : 'text-[#16151A] hover:bg-gray-50 hover:text-[#FF5722]' }}">
                        <svg class="h-5 w-5 shrink-0 {{ request()->routeIs('trainer.sessions.*') ? 'text-white' : 'text-[#565A66]' }}"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <span>Jadwal Sesi PT</span>
                    </a>

                    <!-- 3. Klien Saya -->
                    <a href="{{ route('trainer.clients.index') }}"
                        class="flex items-center gap-3.5 rounded-xl px-4 py-3 font-inter text-sm font-semibold transition duration-150 {{ request()->routeIs('trainer.clients.*') ? 'bg-[#FF5722] text-white shadow-sm' : 'text-[#16151A] hover:bg-gray-50 hover:text-[#FF5722]' }}">
                        <svg class="h-5 w-5 shrink-0 {{ request()->routeIs('trainer.clients.*') ? 'text-white' : 'text-[#565A66]' }}"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        <span>Klien Saya</span>
                    </a>

                    <!-- 4. Pendapatan / Komisi -->
                    <a href="{{ route('trainer.commissions.index') }}"
                        class="flex items-center gap-3.5 rounded-xl px-4 py-3 font-inter text-sm font-semibold transition duration-150 {{ request()->routeIs('trainer.commissions.*') ? 'bg-[#FF5722] text-white shadow-sm' : 'text-[#16151A] hover:bg-gray-50 hover:text-[#FF5722]' }}">
                        <svg class="h-5 w-5 shrink-0 {{ request()->routeIs('trainer.commissions.*') ? 'text-white' : 'text-[#565A66]' }}"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        <span>Pendapatan / Komisi</span>
                    </a>

                    <!-- 5. Kartu Trainer -->
                    <a href="{{ route('trainer.card') }}"
                        class="flex items-center gap-3.5 rounded-xl px-4 py-3 font-inter text-sm font-semibold transition duration-150 {{ request()->routeIs('trainer.card') ? 'bg-[#FF5722] text-white shadow-sm' : 'text-[#16151A] hover:bg-gray-50 hover:text-[#FF5722]' }}">
                        <svg class="h-5 w-5 shrink-0 {{ request()->routeIs('trainer.card') ? 'text-white' : 'text-[#565A66]' }}"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                        </svg>
                        <span>Kartu Trainer</span>
                    </a>
                </nav>
            </div>

            <!-- Bottom Sidebar: Keluar dari Akun -->
            <div class="p-4 border-t border-[#E5E7EB]">
                <button type="button" @click="showLogoutModal = true; sidebarOpen = false"
                    class="w-full flex items-center gap-3 rounded-xl px-4 py-2.5 font-inter text-xs font-bold text-[#565A66] hover:bg-rose-50 hover:text-rose-600 transition cursor-pointer">
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    <span>Keluar dari Akun</span>
                </button>
            </div>
        </aside>

        <!-- Main Content Area with Header -->
        <div class="flex-1 lg:pl-64 flex flex-col min-h-screen">
            <!-- Top Header -->
            <header
                class="sticky top-0 z-30 flex h-20 items-center justify-between border-b border-gray-100/80 bg-white/95 px-6 sm:px-10 backdrop-blur-md">
                <!-- Left: Hamburger button for Mobile -->
                <div class="flex items-center gap-3">
                    <button type="button" x-on:click="sidebarOpen = true" aria-label="Buka navigasi"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-gray-200 text-gray-600 hover:bg-gray-50 lg:hidden">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>

                <!-- Right Header: Notifications & Coach Profile -->
                <div class="flex items-center gap-5 sm:gap-6 ml-auto">
                    <!-- Notification Bell & Dropdown -->
                    <x-notification-dropdown theme="light" />

                    <!-- Coach Profile Dropdown -->
                    <div class="relative" x-data="{ profileOpen: false }">
                        <button type="button" @click="profileOpen = !profileOpen"
                            class="flex items-center gap-3 p-1.5 rounded-2xl hover:bg-gray-50 transition-colors focus:outline-none cursor-pointer group">
                            <div class="text-right hidden sm:block">
                                <p class="font-poppins font-bold text-sm text-gray-900 leading-tight group-hover:text-[#FF5722] transition-colors">
                                    {{ Auth::user() ? (str_starts_with(Auth::user()->name, 'Coach') ? Auth::user()->name : 'Coach ' . Auth::user()->name) : 'Coach' }}
                                </p>
                                <p class="font-inter text-xs text-gray-400">
                                    {{ Auth::user()?->trainerProfile?->specialization ?: 'Master Trainer' }}
                                </p>
                            </div>
                            @if (Auth::user()?->avatar_url)
                                <img src="{{ Auth::user()->avatar_url }}" alt="{{ Auth::user()->name }}"
                                    class="h-10 w-10 shrink-0 rounded-full object-cover ring-2 ring-[#FF5722]/20 shadow-sm">
                            @else
                                <div
                                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#FF5722] text-white shadow-sm ring-2 ring-rose-100 group-hover:ring-[#FF5722]/30 transition-all">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                                        <circle cx="12" cy="7" r="4" />
                                    </svg>
                                </div>
                            @endif
                            <svg class="h-4 w-4 text-[#565A66] hidden sm:block transition-transform duration-200" :class="{ 'rotate-180': profileOpen }" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="m7 10 5 5 5-5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </button>

                        <!-- Profile Dropdown -->
                        <div x-cloak x-show="profileOpen" @click.away="profileOpen = false"
                            x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 scale-95"
                            x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-100"
                            x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
                            class="absolute right-0 mt-2 w-56 rounded-2xl bg-white border border-[#E5E7EB] shadow-xl p-2 z-50 text-sm">
                            <div class="border-b border-[#E5E7EB] px-3 py-2 mb-1">
                                <p class="truncate text-xs font-bold text-[#16151A]">{{ Auth::user()?->name }}</p>
                            </div>

                            <a href="{{ route('profile.edit') }}"
                                class="block rounded-xl px-3 py-2.5 text-xs font-semibold text-[#565A66] hover:bg-orange-50/70 hover:text-[#16151A] transition-colors">
                                Pengaturan Profil
                            </a>

                            <a href="{{ route('profile.edit') }}#password"
                                class="block rounded-xl px-3 py-2.5 text-xs font-semibold text-[#565A66] hover:bg-orange-50/70 hover:text-[#16151A] transition-colors">
                                Ganti Kata Sandi
                            </a>

                            <button type="button" @click="profileOpen = false; showLogoutModal = true"
                                class="w-full rounded-xl px-3 py-2.5 text-left text-xs font-bold text-[#FF5722] hover:bg-orange-50 cursor-pointer transition-colors">
                                Keluar
                            </button>
                        </div>
                    </div>
                </div>
            </header>

            <x-toast />

            <!-- Page Body -->
            <main class="flex-1 px-6 py-8 sm:px-10 max-w-7xl w-full mx-auto">
                <div id="fc-page-slot">
                    {{ $slot }}
                </div>
                <div id="fc-page-skeleton" class="hidden">
                    <x-skeleton.page-shell layout="trainer" />
                </div>
            </main>

            <!-- PT Bottom Footer -->
            <footer class="mt-auto border-t border-gray-100 bg-white py-4 px-6 sm:px-10">
                <div class="flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-gray-500 max-w-7xl mx-auto">
                    <p>© {{ date('Y') }} FitCore Athletic Gym Indonesia. Seluruh Hak Cipta Dilindungi.</p>
                    <div class="flex items-center gap-6">
                        <span class="text-gray-400">Personal Trainer Portal</span>
                    </div>
                </div>
            </footer>
        </div>

        <!-- Logout Confirmation Modal -->
        <div x-cloak x-show="showLogoutModal" x-transition.opacity
            class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/60 p-4 backdrop-blur-sm"
            role="dialog" aria-modal="true" aria-labelledby="logout-modal-title"
            x-on:click.self="showLogoutModal = false">
            <div x-transition
                class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl border border-[#E5E7EB] border-t-4 border-t-[#FF5722]">
                <div>
                    <h2 id="logout-modal-title" class="font-poppins text-lg font-extrabold text-[#16151A]">Konfirmasi Keluar</h2>
                    <p class="mt-1.5 font-inter text-sm leading-relaxed text-[#565A66]">
                        Apakah Anda yakin ingin keluar dari sesi Trainer FitCore?
                    </p>
                </div>

                <div class="mt-6 flex flex-col-reverse gap-2.5 sm:flex-row sm:justify-end">
                    <button type="button" x-on:click="showLogoutModal = false"
                        class="rounded-full border border-[#E5E7EB] bg-white px-5 py-2.5 font-inter text-xs font-bold text-[#565A66] transition hover:bg-gray-50 cursor-pointer">
                        Batal
                    </button>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="w-full rounded-full bg-[#FF5722] px-5 py-2.5 font-inter text-xs font-bold text-white transition hover:bg-[#E64A19] shadow-sm cursor-pointer">
                            Ya, Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <x-email-verified-modal />
        <x-avatar-error-modal />
    </div>
    @livewireScriptConfig
    @stack('scripts')
</body>

</html>