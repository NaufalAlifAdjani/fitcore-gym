@props([
    'activeTab' => null,
])

@php
    $isPackages = request()->routeIs('landing.packages') || $activeTab === 'packages';
    $isPtPricing = request()->routeIs('landing.pt-pricing') || $activeTab === 'pt-pricing';
    $isTrainers = request()->routeIs('landing.trainers') || $activeTab === 'trainers';
    $isAbout = request()->routeIs('landing.about') || $activeTab === 'about';
    $isHome = (request()->routeIs('landing.index') || $activeTab === 'home') && ! $isPackages && ! $isPtPricing && ! $isTrainers && ! $isAbout;
@endphp

<!-- STICKY TOP NAVBAR DESKTOP -->
<header class="sticky top-0 z-50 w-full bg-white/95 backdrop-blur-md border-b border-[#E5E7EB] shadow-xs" x-data="{ mobileMenuOpen: false }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between h-20">
        <!-- Brand Logo -->
        <a href="{{ route('landing.index') }}" class="flex items-center gap-3 group">
            <img src="{{ asset('images/logo/logo.png') }}" alt="FitCore Athletic" class="h-8 sm:h-9 w-auto object-contain">
        </a>

        <!-- Navigation Links -->
        <nav class="hidden md:flex items-center gap-1 sm:gap-2">
            <a href="{{ route('landing.index') }}"
                class="px-5 py-2 text-xs font-bold rounded-full transition-all duration-200 {{ $isHome ? 'bg-[#FF5722] text-white shadow-xs' : 'text-[#565A66] hover:text-[#16151A]' }}">
                Beranda
            </a>
            <a href="{{ route('landing.packages') }}"
                class="px-5 py-2 text-xs font-bold rounded-full transition-all duration-200 {{ $isPackages ? 'bg-[#FF5722] text-white shadow-xs' : 'text-[#565A66] hover:text-[#16151A]' }}">
                Paket Gym
            </a>
            <a href="{{ route('landing.pt-pricing') }}"
                class="px-5 py-2 text-xs font-bold rounded-full transition-all duration-200 {{ $isPtPricing ? 'bg-[#FF5722] text-white shadow-xs' : 'text-[#565A66] hover:text-[#16151A]' }}">
                Harga Sesi PT
            </a>
            <a href="{{ route('landing.trainers') }}"
                class="px-5 py-2 text-xs font-bold rounded-full transition-all duration-200 {{ $isTrainers ? 'bg-[#FF5722] text-white shadow-xs' : 'text-[#565A66] hover:text-[#16151A]' }}">
                Pelatih PT
            </a>
            <a href="{{ route('landing.about') }}"
                class="px-5 py-2 text-xs font-bold rounded-full transition-all duration-200 {{ $isAbout ? 'bg-[#FF5722] text-white shadow-xs' : 'text-[#565A66] hover:text-[#16151A]' }}">
                Tentang Kami
            </a>
        </nav>

        <!-- Action Buttons (Masuk / Daftar / Dashboard) -->
        <div class="hidden md:flex items-center gap-4">
            @auth
                <a href="{{ route('dashboard') }}" class="px-5 py-2.5 rounded-full bg-[#FF5722] hover:bg-[#E64A19] text-white text-xs font-bold transition shadow-sm">
                    Ke Dashboard
                </a>
            @else
                @if (! request()->routeIs('login'))
                    <a href="{{ route('login') }}" class="text-xs font-bold text-[#565A66] hover:text-[#16151A] transition px-2 py-2">
                        Masuk
                    </a>
                @endif
                @if (Route::has('register') && ! request()->routeIs('register'))
                    <a href="{{ route('register') }}" class="px-6 py-2.5 rounded-full bg-[#FF5722] hover:bg-[#E64A19] text-white text-xs font-bold transition shadow-xs">
                        Daftar Member
                    </a>
                @endif
            @endauth
        </div>

        <!-- Mobile Hamburger Toggle -->
        <div class="md:hidden flex items-center">
            <button type="button" @click="mobileMenuOpen = !mobileMenuOpen" class="p-2 rounded-xl text-[#16151A] hover:bg-gray-100" aria-label="Toggle Navigation">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>
    </div>

    <!-- Mobile Drawer Menu Dropdown -->
    <div x-cloak x-show="mobileMenuOpen" class="md:hidden border-t border-[#E5E7EB] bg-white px-4 py-4 space-y-2">
        <a href="{{ route('landing.index') }}" class="block px-4 py-2 text-xs font-bold rounded-xl {{ $isHome ? 'bg-[#FF5722] text-white' : 'text-[#565A66]' }}">Beranda</a>
        <a href="{{ route('landing.packages') }}" class="block px-4 py-2 text-xs font-bold rounded-xl {{ $isPackages ? 'bg-[#FF5722] text-white' : 'text-[#565A66]' }}">Paket Gym</a>
        <a href="{{ route('landing.pt-pricing') }}" class="block px-4 py-2 text-xs font-bold rounded-xl {{ $isPtPricing ? 'bg-[#FF5722] text-white' : 'text-[#565A66]' }}">Harga Sesi PT</a>
        <a href="{{ route('landing.trainers') }}" class="block px-4 py-2 text-xs font-bold rounded-xl {{ $isTrainers ? 'bg-[#FF5722] text-white' : 'text-[#565A66]' }}">Pelatih PT</a>
        <a href="{{ route('landing.about') }}" class="block px-4 py-2 text-xs font-bold rounded-xl {{ $isAbout ? 'bg-[#FF5722] text-white' : 'text-[#565A66]' }}">Tentang Kami</a>
        <div class="pt-3 border-t border-[#E5E7EB] flex flex-col gap-2">
            @auth
                <a href="{{ route('dashboard') }}" class="block text-center py-2.5 rounded-full bg-[#FF5722] text-white text-xs font-bold shadow-xs">Ke Dashboard</a>
            @else
                @if (! request()->routeIs('login'))
                    <a href="{{ route('login') }}" class="block text-center py-2.5 rounded-full border border-[#E5E7EB] text-xs font-bold text-[#16151A] hover:border-[#FF5722] hover:text-[#FF5722]">Masuk</a>
                @endif
                @if (Route::has('register') && ! request()->routeIs('register'))
                    <a href="{{ route('register') }}" class="block text-center py-2.5 rounded-full bg-[#FF5722] text-white text-xs font-bold shadow-xs">Daftar Member</a>
                @endif
            @endauth
        </div>
    </div>
</header>
