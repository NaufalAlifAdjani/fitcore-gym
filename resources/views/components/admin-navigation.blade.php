@php
    $ownerNavigationItems = [
        ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'active' => request()->routeIs('admin.dashboard'), 'icon' => 'dashboard'],
        ['label' => 'Paket Membership', 'route' => 'admin.packages.index', 'active' => request()->routeIs('admin.packages.*'), 'icon' => 'packages'],
        ['label' => 'Paket Sesi', 'route' => 'admin.pt-sessions.index', 'active' => request()->routeIs('admin.pt-sessions.*') || request()->routeIs('admin.pt-packages.*'), 'icon' => 'calendar'],
        ['label' => 'Verifikasi Pembayaran', 'route' => 'admin.payments.index', 'active' => request()->routeIs('admin.payments.*'), 'icon' => 'payments'],
        ['label' => 'Scanner Check-in', 'route' => 'admin.checkin.index', 'active' => request()->routeIs('admin.checkin.*') || request()->routeIs('admin.check-in.*'), 'icon' => 'scan'],
        ['label' => 'Tamu Harian (Walk-In)', 'route' => 'admin.walk-in.index', 'active' => request()->routeIs('admin.walk-in.*'), 'icon' => 'walkin'],
        ['label' => 'Manajemen Member', 'route' => 'admin.members.index', 'active' => request()->routeIs('admin.members.*'), 'icon' => 'members'],
        ['label' => 'Manajemen Trainer', 'route' => 'admin.trainers.index', 'active' => request()->routeIs('admin.trainers.*'), 'icon' => 'trainers'],
        ['label' => 'Manajemen Admin', 'route' => 'admin.admins.index', 'active' => request()->routeIs('admin.admins.*'), 'icon' => 'admins'],
        ['label' => 'Log Aktivitas Admin', 'route' => 'admin.activity-logs.index', 'active' => request()->routeIs('admin.activity-logs.*'), 'icon' => 'logs'],
        ['label' => 'Pengaturan', 'route' => 'admin.settings.index', 'active' => request()->routeIs('admin.settings.*'), 'icon' => 'settings'],
    ];

    $adminNavigationItems = [
        ['label' => 'Scanner Check-in', 'route' => 'admin.checkin.index', 'active' => request()->routeIs('admin.checkin.*') || request()->routeIs('admin.check-in.*'), 'icon' => 'scan'],
        ['label' => 'Tamu Harian (Walk-In)', 'route' => 'admin.walk-in.index', 'active' => request()->routeIs('admin.walk-in.*'), 'icon' => 'walkin'],
        ['label' => 'Verifikasi Pembayaran', 'route' => 'admin.payments.index', 'active' => request()->routeIs('admin.payments.*'), 'icon' => 'payments'],
        ['label' => 'Manajemen Member', 'route' => 'admin.members.index', 'active' => request()->routeIs('admin.members.*'), 'icon' => 'members'],
    ];

    $trainerNavigationItems = [
        ['label' => 'Dashboard', 'route' => 'trainer.dashboard', 'active' => request()->routeIs('trainer.dashboard'), 'icon' => 'dashboard'],
        ['label' => 'Jadwal Sesi PT', 'route' => 'trainer.sessions.index', 'active' => request()->routeIs('trainer.sessions.*'), 'icon' => 'calendar'],
        ['label' => 'Klien Saya', 'route' => 'trainer.clients.index', 'active' => request()->routeIs('trainer.clients.*'), 'icon' => 'members'],
        ['label' => 'Pendapatan / Komisi', 'route' => 'trainer.commissions.index', 'active' => request()->routeIs('trainer.commissions.*'), 'icon' => 'payments'],
        ['label' => 'Kartu Trainer', 'route' => 'trainer.card', 'active' => request()->routeIs('trainer.card'), 'icon' => 'scan'],
    ];

    $activeBackofficeItems = Auth::user()->isOwner() ? $ownerNavigationItems : $adminNavigationItems;
@endphp

<!-- Mobile Backdrop Overlay -->
<div
    x-show="sidebarOpen"
    x-transition.opacity
    x-on:click="sidebarOpen = false"
    class="fixed inset-0 z-40 bg-[#16151A]/50 lg:hidden"
    aria-hidden="true"
></div>

<!-- 1. Sidebar (Navigasi Kiri) -->
<aside
    x-bind:class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
    class="fixed inset-y-0 left-0 z-50 flex w-72 flex-col border-r border-[#E5E7EB] bg-white transition-transform duration-200 lg:translate-x-0"
    aria-label="Navigasi utama"
>
    <!-- Brand Logo / Teks -->
    <a href="{{ route('dashboard') }}" class="flex h-16 shrink-0 items-center border-b border-[#E5E7EB] px-6">
        <img src="{{ asset('images/logo/logo.png') }}" alt="FitCore" class="h-8 w-auto object-contain">
    </a>

    <!-- Menu Navigation Items -->
    <div class="flex-1 overflow-y-auto px-4 py-6">
        <!-- Kategori Menu -->
        <nav class="space-y-1">
            @if (Auth::user()->isAdminOrOwner())
                @foreach ($activeBackofficeItems as $item)
                    <a
                        href="{{ route($item['route']) }}"
                        @class([
                            'flex items-center gap-3 rounded-full px-4 py-3 font-inter text-sm transition duration-200 cursor-pointer',
                            'bg-[#FF5722] text-white font-semibold shadow-sm' => $item['active'],
                            'text-[#565A66] hover:bg-[#F6F6F7] hover:text-[#16151A] font-medium' => ! $item['active'],
                        ])
                        aria-current="{{ $item['active'] ? 'page' : 'false' }}"
                        x-on:click="sidebarOpen = false"
                    >
                    @switch($item['icon'])
                        @case('dashboard')
                            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <rect x="3" y="3" width="8" height="8" rx="2" stroke="currentColor" stroke-width="1.8" />
                                <rect x="13" y="3" width="8" height="5" rx="2" stroke="currentColor" stroke-width="1.8" />
                                <rect x="13" y="10" width="8" height="11" rx="2" stroke="currentColor" stroke-width="1.8" />
                                <rect x="3" y="13" width="8" height="8" rx="2" stroke="currentColor" stroke-width="1.8" />
                            </svg>
                            @break
                        @case('packages')
                            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="m12 3 8 4.5v9L12 21l-8-4.5v-9L12 3Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" />
                                <path d="m4.5 7.8 7.5 4.4 7.5-4.4M12 12.2V21" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" />
                            </svg>
                            @break
                        @case('calendar')
                            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <rect x="3.5" y="5" width="17" height="16" rx="2.5" stroke="currentColor" stroke-width="1.8" />
                                <path d="M7.5 3v4M16.5 3v4M4 9.5h16M8 13h2M14 13h2M8 17h2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                            </svg>
                            @break
                        @case('payments')
                            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <rect x="3" y="5" width="18" height="14" rx="2.5" stroke="currentColor" stroke-width="1.8" />
                                <path d="M3 9h18M7 14h4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                            </svg>
                            @break
                        @case('scan')
                            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M8 4H5a1 1 0 0 0-1 1v3m12-4h3a1 1 0 0 1 1 1v3M8 20H5a1 1 0 0 1-1-1v-3m12 4h3a1 1 0 0 0 1-1v-3M7 12h10" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                            </svg>
                            @break
                        @case('members')
                            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <circle cx="9" cy="8" r="3.25" stroke="currentColor" stroke-width="1.8" />
                                <path d="M3.5 20v-1.5A4.5 4.5 0 0 1 8 14h2a4.5 4.5 0 0 1 4.5 4.5V20M16 5a3.25 3.25 0 0 1 0 6.2M17 14.3a4.5 4.5 0 0 1 3.5 4.2V20" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                            </svg>
                            @break
                        @case('trainers')
                            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                                <circle cx="9" cy="7" r="4" />
                                <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                                <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                            </svg>
                            @break
                        @case('walkin')
                            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" />
                            </svg>
                            @break
                        @case('admins')
                            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l7 4v5c0 5-3.5 8.5-7 9-3.5-.5-7-4-7-9V7l7-4z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.5 12.5l1.75 1.75L14.75 10.5" />
                            </svg>
                            @break
                        @case('logs')
                            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                            </svg>
                            @break
                        @case('settings')
                            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.8" />
                                <path d="m19.4 15 .1.1a1.8 1.8 0 1 1-2.5 2.5l-.1-.1a1.8 1.8 0 0 0-3 .9v.2a1.8 1.8 0 1 1-3.6 0v-.2a1.8 1.8 0 0 0-3-.9l-.1.1a1.8 1.8 0 1 1-2.5-2.5l.1-.1a1.8 1.8 0 0 0-.9-3H3.8a1.8 1.8 0 1 1 0-3.6H4a1.8 1.8 0 0 0 .9-3l-.1-.1a1.8 1.8 0 1 1 2.5-2.5l.1.1a1.8 1.8 0 0 0 3-.9v-.2a1.8 1.8 0 1 1 3.6 0V2a1.8 1.8 0 0 0 3 .9l.1-.1a1.8 1.8 0 1 1 2.5 2.5l-.1.1a1.8 1.8 0 0 0 .9 3h.2a1.8 1.8 0 1 1 0 3.6H20a1.8 1.8 0 0 0-.6 3Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                            </svg>
                            @break
                    @endswitch
                        <span class="leading-snug whitespace-normal">{{ $item['label'] }}</span>
                    </a>
                @endforeach
            @elseif (Auth::user()->role === 'trainer')
                @foreach ($trainerNavigationItems as $item)
                    <a
                        href="{{ route($item['route']) }}"
                        @class([
                            'flex items-center gap-3 rounded-full px-4 py-3 font-inter text-sm transition duration-200 cursor-pointer',
                            'bg-[#FF5722] text-white font-semibold shadow-sm' => $item['active'],
                            'text-[#565A66] hover:bg-[#F6F6F7] hover:text-[#16151A] font-medium' => ! $item['active'],
                        ])
                        aria-current="{{ $item['active'] ? 'page' : 'false' }}"
                        x-on:click="sidebarOpen = false"
                    >
                    @switch($item['icon'])
                        @case('dashboard')
                            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <rect x="3" y="3" width="8" height="8" rx="2" stroke="currentColor" stroke-width="1.8" />
                                <rect x="13" y="3" width="8" height="5" rx="2" stroke="currentColor" stroke-width="1.8" />
                                <rect x="13" y="10" width="8" height="11" rx="2" stroke="currentColor" stroke-width="1.8" />
                                <rect x="3" y="13" width="8" height="8" rx="2" stroke="currentColor" stroke-width="1.8" />
                            </svg>
                            @break
                        @case('calendar')
                            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            @break
                        @case('members')
                            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                            @break
                        @case('clock')
                            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            @break
                        @case('payments')
                            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                            @break
                        @case('scan')
                            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M8 4H5a1 1 0 0 0-1 1v3m12-4h3a1 1 0 0 1 1 1v3M8 20H5a1 1 0 0 1-1-1v-3m12 4h3a1 1 0 0 0 1-1v-3M7 12h10" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                            </svg>
                            @break
                    @endswitch
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach
                <a href="{{ route('profile.edit') }}" @class([
                    'flex items-center gap-3 rounded-full px-4 py-3 font-inter text-sm transition duration-200 cursor-pointer',
                    'bg-[#FF5722] text-white font-semibold shadow-sm' => request()->routeIs('profile.*'),
                    'text-[#565A66] hover:bg-[#F6F6F7] hover:text-[#16151A] font-medium' => !request()->routeIs('profile.*'),
                ]) x-on:click="sidebarOpen = false">
                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <circle cx="12" cy="8" r="3.5" stroke="currentColor" stroke-width="1.8" />
                        <path d="M5 20a7 7 0 0 1 14 0" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                    </svg>
                    <span>Profil</span>
                </a>
            @else
                {{-- Member role navigation --}}
                <a href="{{ route('dashboard') }}" @class([
                    'flex items-center gap-3 rounded-full px-4 py-3 font-inter text-sm transition duration-200 cursor-pointer',
                    'bg-[#FF5722] text-white font-semibold shadow-sm' => request()->routeIs('member.dashboard') || request()->routeIs('dashboard'),
                    'text-[#565A66] hover:bg-[#F6F6F7] hover:text-[#16151A] font-medium' => !(request()->routeIs('member.dashboard') || request()->routeIs('dashboard')),
                ]) x-on:click="sidebarOpen = false">
                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <rect x="3" y="3" width="8" height="8" rx="2" stroke="currentColor" stroke-width="1.8" />
                        <rect x="13" y="3" width="8" height="5" rx="2" stroke="currentColor" stroke-width="1.8" />
                        <rect x="13" y="10" width="8" height="11" rx="2" stroke="currentColor" stroke-width="1.8" />
                        <rect x="3" y="13" width="8" height="8" rx="2" stroke="currentColor" stroke-width="1.8" />
                    </svg>
                    <span>Dashboard Member</span>
                </a>
                <a href="{{ route('pt-sessions.index') }}" @class([
                    'flex items-center gap-3 rounded-full px-4 py-3 font-inter text-sm transition duration-200 cursor-pointer',
                    'bg-[#FF5722] text-white font-semibold shadow-sm' => request()->routeIs('pt-sessions.*'),
                    'text-[#565A66] hover:bg-[#F6F6F7] hover:text-[#16151A] font-medium' => !request()->routeIs('pt-sessions.*'),
                ]) x-on:click="sidebarOpen = false">
                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <span>Sesi PT Saya</span>
                </a>
                <a href="{{ route('member.card') }}" @class([
                    'flex items-center gap-3 rounded-full px-4 py-3 font-inter text-sm transition duration-200 cursor-pointer',
                    'bg-[#FF5722] text-white font-semibold shadow-sm' => request()->routeIs('member.card'),
                    'text-[#565A66] hover:bg-[#F6F6F7] hover:text-[#16151A] font-medium' => !request()->routeIs('member.card'),
                ]) x-on:click="sidebarOpen = false">
                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="4" width="18" height="16" rx="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <circle cx="9" cy="10" r="2"/>
                        <path d="M15 8h2M15 12h2M7 16h10"/>
                    </svg>
                    <span>Kartu Member</span>
                </a>
                <a href="{{ route('member.membership.packages') }}" @class([
                    'flex items-center gap-3 rounded-full px-4 py-3 font-inter text-sm transition duration-200 cursor-pointer',
                    'bg-[#FF5722] text-white font-semibold shadow-sm' => request()->routeIs('member.membership.*'),
                    'text-[#565A66] hover:bg-[#F6F6F7] hover:text-[#16151A] font-medium' => !request()->routeIs('member.membership.*'),
                ]) x-on:click="sidebarOpen = false">
                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="m12 3 8 4.5v9L12 21l-8-4.5v-9L12 3Z" stroke-linejoin="round"/>
                        <path d="m4.5 7.8 7.5 4.4 7.5-4.4M12 12.2V21" stroke-linejoin="round"/>
                    </svg>
                    <span>Paket Membership</span>
                </a>
                <a href="{{ route('member.pt-packages.index') }}" @class([
                    'flex items-center gap-3 rounded-full px-4 py-3 font-inter text-sm transition duration-200 cursor-pointer',
                    'bg-[#FF5722] text-white font-semibold shadow-sm' => request()->routeIs('member.pt-packages.*'),
                    'text-[#565A66] hover:bg-[#F6F6F7] hover:text-[#16151A] font-medium' => !request()->routeIs('member.pt-packages.*'),
                ]) x-on:click="sidebarOpen = false">
                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="7" r="4"/>
                        <path d="M5.5 21v-2a6.5 6.5 0 0 1 13 0v2"/>
                    </svg>
                    <span>Sewa PT</span>
                </a>
                <a href="{{ route('profile.edit') }}" @class([
                    'flex items-center gap-3 rounded-full px-4 py-3 font-inter text-sm transition duration-200 cursor-pointer',
                    'bg-[#FF5722] text-white font-semibold shadow-sm' => request()->routeIs('profile.*'),
                    'text-[#565A66] hover:bg-[#F6F6F7] hover:text-[#16151A] font-medium' => !request()->routeIs('profile.*'),
                ]) x-on:click="sidebarOpen = false">
                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <circle cx="12" cy="8" r="3.5" stroke="currentColor" stroke-width="1.8" />
                        <path d="M5 20a7 7 0 0 1 14 0" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                    </svg>
                    <span>Profil</span>
                </a>
            @endif
        </nav>
    </div>

    <div class="shrink-0 border-t border-[#E5E7EB] p-4">
        <button
            type="button"
            x-on:click="showLogoutModal = true; sidebarOpen = false"
            class="flex w-full items-center gap-3 rounded-full px-4 py-3 font-inter text-sm font-medium text-[#565A66] transition duration-200 hover:bg-rose-50 hover:text-rose-600 cursor-pointer"
        >
            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0-4-4m4 4H7m6 4v1a3 3 0 0 1-3 3H6a3 3 0 0 1-3-3V7a3 3 0 0 1 3-3h4a3 3 0 0 1 3 3v1" />
            </svg>
            <span>Keluar dari Akun</span>
        </button>
    </div>
</aside>

<!-- 2. Topbar (Navigasi Atas) -->
<header class="fixed left-0 right-0 top-0 z-30 flex h-16 items-center justify-between gap-4 border-b border-[#E5E7EB] bg-white px-6 sm:px-8 lg:left-72">
    <!-- Kiri: Mobile Hamburger + Judul Halaman -->
    <div class="flex min-w-0 flex-1 items-center gap-3 sm:gap-4">
        <!-- 3. Tombol Hamburger Menu Mobile -->
        <button
            type="button"
            x-on:click="sidebarOpen = true"
            aria-label="Buka navigasi"
            class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-full text-[#565A66] hover:text-[#16151A] hover:bg-[#F6F6F7] focus:text-[#16151A] transition lg:hidden cursor-pointer"
        >
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M4 6h16M4 12h16M4 18h16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
            </svg>
        </button>

        <!-- Judul Halaman di Topbar -->
        <p class="truncate font-poppins font-bold text-lg text-[#16151A]">
            {{ Auth::user()->isOwner() ? 'Portal Owner' : (Auth::user()->isAdmin() ? 'Portal Admin' : (Auth::user()->isTrainer() ? 'Portal Trainer' : 'Portal FitCore')) }}
        </p>
    </div>

    <!-- Kanan: Notifikasi + User Profile Dropdown -->
    <div class="flex shrink-0 items-center gap-2 sm:gap-4">
        <!-- Ikon Notifikasi & Dropdown -->
        <x-notification-dropdown theme="light" />

        <!-- User Profile Dropdown -->
        <div class="relative" x-on:click.outside="profileOpen = false">
            <button
                type="button"
                x-on:click="profileOpen = !profileOpen"
                x-bind:aria-expanded="profileOpen"
                aria-label="Menu profil"
                class="flex items-center gap-2 rounded-full p-1.5 transition hover:bg-[#F6F6F7] sm:gap-3 sm:pl-2 cursor-pointer"
            >
                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-[#FF5722] font-inter text-xs font-bold uppercase text-white shadow-sm">
                    {{ \Illuminate\Support\Str::of(Auth::user()->name)->explode(' ')->map(fn ($part) => \Illuminate\Support\Str::substr($part, 0, 1))->take(2)->implode('') }}
                </span>
                <span class="hidden text-left sm:block">
                    <!-- User Profile Dropdown Teks -->
                    <span class="block max-w-36 truncate font-inter text-sm font-semibold text-[#16151A]">{{ Auth::user()->name }}</span>
                    <!-- User Profile Role / Email -->
                    <span class="block max-w-36 truncate font-inter text-xs text-[#565A66]">{{ Auth::user()->email ?: 'user@fitcore.id' }}</span>
                </span>
                <svg class="hidden h-4 w-4 text-[#565A66] sm:block" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="m7 10 5 5 5-5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </button>

            <!-- Dropdown Menu Box -->
            <div
                x-cloak
                x-show="profileOpen"
                x-transition
                class="absolute right-0 top-12 z-40 w-56 rounded-[16px] border border-[#E5E7EB] bg-white p-2 shadow-lg"
            >
                <div class="border-b border-[#E5E7EB] px-3 py-2 sm:hidden">
                    <p class="truncate font-inter text-sm font-semibold text-[#16151A]">{{ Auth::user()->name }}</p>
                    <p class="truncate font-inter text-xs text-[#565A66]">{{ Auth::user()->email ?: 'user@fitcore.id' }}</p>
                </div>
                <a
                    href="{{ route('profile.edit') }}"
                    class="block rounded-full px-4 py-2.5 font-inter text-sm font-medium text-[#565A66] hover:bg-[#F6F6F7] hover:text-[#16151A] transition"
                >
                    Profil
                </a>
                <button
                    type="button"
                    x-on:click="profileOpen = false; showLogoutModal = true"
                    class="w-full rounded-full px-4 py-2.5 text-left font-inter text-sm font-semibold text-[#FF5722] hover:bg-[#FF5722]/10 transition cursor-pointer"
                >
                    Keluar
                </button>
            </div>
        </div>
    </div>
</header>
