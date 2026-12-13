@php
    $isMobileRoute = request()->is('m/*') || request()->routeIs('mobile.*');
    $todayString = now('Asia/Jakarta')->toDateString();
    $parsedDate = \Carbon\Carbon::parse($date);
@endphp

<div class="space-y-5">
    <!-- 1. Editorial Page Header -->
    <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between border-b border-[#E5E7EB] pb-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#16151A] tracking-tight font-poppins">
                Jadwal Sesi Personal Trainer
            </h1>
            <span class="sr-only">Semua status sesi: Hari Ini, Menunggu, Terkonfirmasi</span>
        </div>

        <p class="text-xs font-medium text-[#565A66]">
            Kelola agenda latihan dan konfirmasi sesi member.
        </p>
    </div>

    <!-- 2. Calendar & Sessions Surface -->
    <div class="bg-white rounded-2xl border border-[#E5E7EB] p-4 sm:p-6 shadow-sm space-y-5">
        @if (session('success'))
            <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm flex items-center justify-between gap-3">
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                    <span class="font-medium">{{ session('success') }}</span>
                </div>
                <button type="button" @click="$el.parentElement.remove()" class="text-emerald-600 hover:text-emerald-800 p-1 rounded-lg cursor-pointer" aria-label="Tutup notifikasi">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        @endif

        <!-- Top Toolbar: Navigation + View/Mode Controls -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-3.5 pb-4 border-b border-[#E5E7EB]">
            <!-- Left: Today, Prev, Next, Active Period Title -->
            <div class="flex items-center gap-2 sm:gap-2.5 flex-wrap">
                <button
                    type="button"
                    wire:click="goToToday"
                    class="px-4 py-1.5 sm:py-2 text-xs sm:text-sm font-bold text-[#16151A] bg-white border border-[#E5E7EB] rounded-full hover:border-[#FF5722] hover:text-[#FF5722] active:bg-gray-50 transition shadow-sm cursor-pointer"
                    title="Kembali ke Hari Ini">
                    Hari Ini
                </button>

                <div class="flex items-center gap-1">
                    <button
                        type="button"
                        wire:click="previousPeriod"
                        class="w-8 h-8 sm:w-9 sm:h-9 flex items-center justify-center rounded-full border border-[#E5E7EB] text-[#565A66] hover:text-[#16151A] hover:border-gray-300 hover:bg-gray-50 transition cursor-pointer"
                        aria-label="Periode sebelumnya">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                        </svg>
                    </button>

                    <button
                        type="button"
                        wire:click="nextPeriod"
                        class="w-8 h-8 sm:w-9 sm:h-9 flex items-center justify-center rounded-full border border-[#E5E7EB] text-[#565A66] hover:text-[#16151A] hover:border-gray-300 hover:bg-gray-50 transition cursor-pointer"
                        aria-label="Periode berikutnya">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>
                </div>

                <h2 class="text-base sm:text-xl font-bold text-[#16151A] tracking-tight sm:ml-1 font-poppins tabular-nums">
                    @if ($view === 'week')
                        {{ $this->weekDays[0]->locale('id')->translatedFormat('d M') }} &ndash; {{ $this->weekDays[6]->locale('id')->translatedFormat('d M Y') }}
                    @elseif ($view === 'day')
                        {{ $parsedDate->copy()->locale('id')->translatedFormat('l, d F Y') }}
                    @else
                        {{ $parsedDate->copy()->locale('id')->translatedFormat('F Y') }}
                    @endif
                </h2>

                <span
                    wire:loading.delay.short
                    wire:target="goToToday,previousPeriod,nextPeriod,setView,setMode,setTaskStatusFilter,goToDate"
                    class="inline-flex items-center gap-1.5 rounded-full border border-[#E5E7EB] bg-[#F6F6F7] px-2.5 py-0.5 text-[11px] font-semibold text-[#565A66]"
                    aria-live="polite">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#FF5722] animate-pulse"></span>
                    <span>Memuat…</span>
                </span>
            </div>

            <!-- Right: View Dropdown & Segmented Mode Switcher -->
            <div class="flex items-center gap-2 self-start sm:self-auto flex-wrap sm:flex-nowrap">
                <!-- View Dropdown (Hari / Minggu / Bulan) -->
                <div class="relative" x-data="{ open: @entangle('viewDropdownOpen') }" @click.outside="open = false">
                    <button
                        type="button"
                        @click="open = !open"
                        class="px-3.5 sm:px-4 py-1.5 sm:py-2 text-xs sm:text-sm font-semibold text-[#16151A] bg-white border border-[#E5E7EB] rounded-full hover:border-[#FF5722] flex items-center gap-2 shadow-sm transition cursor-pointer">
                        <span>{{ $view === 'month' ? 'Bulan' : ($view === 'week' ? 'Minggu' : 'Hari') }}</span>
                        <svg class="w-4 h-4 text-[#565A66] transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <div x-show="open" x-cloak class="absolute left-0 sm:left-auto sm:right-0 mt-2 w-36 bg-white rounded-2xl shadow-xl border border-[#E5E7EB] py-1.5 z-30">
                        @foreach (['day' => 'Hari', 'week' => 'Minggu', 'month' => 'Bulan'] as $vKey => $vLabel)
                            <button
                                type="button"
                                wire:click="setView('{{ $vKey }}')"
                                @click="open = false"
                                class="w-full text-left px-4 py-2 text-xs sm:text-sm font-medium transition hover:bg-gray-50 flex items-center justify-between cursor-pointer {{ $view === $vKey ? 'text-[#FF5722] font-bold bg-[#FF5722]/10' : 'text-[#565A66] hover:text-[#16151A]' }}">
                                <span>{{ $vLabel }}</span>
                                @if ($view === $vKey)
                                    <svg class="w-4 h-4 text-[#FF5722]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                @endif
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- Segmented Switcher (Kalender / Daftar Sesi) -->
                <div class="inline-flex items-center rounded-full border border-[#E5E7EB] p-1 bg-[#F6F6F7]">
                    <button
                        type="button"
                        wire:click="setMode('calendar')"
                        class="px-3 sm:px-3.5 py-1.5 rounded-full text-xs font-bold flex items-center gap-1.5 transition cursor-pointer whitespace-nowrap {{ $mode === 'calendar' ? 'bg-[#FF5722] text-white shadow-sm' : 'text-[#565A66] hover:text-[#16151A]' }}">
                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <span>Kalender</span>
                    </button>
                    <button
                        type="button"
                        wire:click="setMode('tasks')"
                        class="px-3 sm:px-3.5 py-1.5 rounded-full text-xs font-bold flex items-center gap-1.5 transition cursor-pointer whitespace-nowrap {{ $mode === 'tasks' ? 'bg-[#FF5722] text-white shadow-sm' : 'text-[#565A66] hover:text-[#16151A]' }}">
                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <span>Daftar Sesi</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Skeleton Screen Saat Memuat Periode / Filter / Mode -->
        <div
            wire:loading.delay.short
            wire:target="goToToday,previousPeriod,nextPeriod,setView,setMode,setTaskStatusFilter,goToDate"
            class="w-full"
        >
            <x-skeleton.calendar :mode="$mode" :view="$view" />
        </div>

        <div wire:loading.delay.short.remove wire:target="goToToday,previousPeriod,nextPeriod,setView,setMode,setTaskStatusFilter,goToDate">
        @if ($mode === 'tasks')
            <!-- ==================== MODE: DAFTAR SESI (TASKS) ==================== -->
            <div class="space-y-5">
                <!-- Header & Status Filter Tabs -->
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                    <div>
                        <h3 class="text-base sm:text-lg font-bold text-[#16151A] font-poppins">Daftar Sesi Latihan</h3>
                        <p class="text-xs text-[#565A66]">Filter status dan kelola konfirmasi jadwal member pada periode aktif.</p>
                    </div>

                    <div class="flex items-center gap-1.5 p-1 bg-[#F6F6F7] rounded-full border border-[#E5E7EB] overflow-x-auto max-w-full">
                        @foreach ([
                            'all' => ['label' => 'Semua', 'badge' => 'bg-gray-200 text-[#565A66]'],
                            'pending' => ['label' => 'Menunggu', 'badge' => 'bg-amber-100 text-amber-800'],
                            'confirmed' => ['label' => 'Terkonfirmasi', 'badge' => 'bg-emerald-100 text-emerald-700'],
                            'completed' => ['label' => 'Selesai', 'badge' => 'bg-blue-100 text-blue-700'],
                            'cancelled' => ['label' => 'Dibatalkan', 'badge' => 'bg-zinc-200 text-zinc-700'],
                        ] as $filterKey => $filterMeta)
                            <button
                                type="button"
                                wire:click="setTaskStatusFilter('{{ $filterKey }}')"
                                class="px-3 py-1.5 rounded-full text-xs font-semibold flex items-center gap-1.5 transition cursor-pointer shrink-0 whitespace-nowrap {{ $taskStatusFilter === $filterKey ? 'bg-[#FF5722] text-white shadow-sm' : 'text-[#565A66] hover:text-[#16151A]' }}">
                                <span>{{ $filterMeta['label'] }}</span>
                                <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold tabular-nums {{ $taskStatusFilter === $filterKey ? 'bg-white/20 text-white' : $filterMeta['badge'] }}">
                                    {{ $this->taskStatusCounts[$filterKey] }}
                                </span>
                            </button>
                        @endforeach
                    </div>
                </div>

                @if ($this->tasksList->isEmpty())
                    <div class="py-12 text-center rounded-2xl border border-dashed border-[#E5E7EB] bg-[#FAFAFA]">
                        <p class="font-poppins font-bold text-sm text-[#16151A]">
                            @if ($taskStatusFilter === 'all')
                                Tidak ada jadwal sesi pada periode ini.
                            @else
                                Tidak ada sesi berstatus {{ match($taskStatusFilter) { 'pending' => 'Menunggu', 'confirmed' => 'Terkonfirmasi', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan', default => '' } }} pada periode ini.
                            @endif
                        </p>
                        @if ($taskStatusFilter !== 'all')
                            <button type="button" wire:click="setTaskStatusFilter('all')" class="mt-2.5 text-xs font-bold text-[#FF5722] hover:underline cursor-pointer">
                                Lihat Semua Status Sesi
                            </button>
                        @endif
                    </div>
                @else
                    <div class="space-y-6">
                        @foreach ($this->tasksList as $taskDate => $sessions)
                            <div class="space-y-3">
                                <div class="flex items-center justify-between border-b border-[#F1F2F4] pb-2">
                                    <span class="text-xs sm:text-sm font-bold text-[#16151A] uppercase tracking-wider font-poppins">
                                        {{ $taskDate }}
                                    </span>
                                    <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-[#F6F6F7] text-[#565A66] border border-[#E5E7EB] tabular-nums">
                                        {{ $sessions->count() }} Sesi
                                    </span>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
                                    @foreach ($sessions as $taskSession)
                                        @php
                                            $statusEnum = $taskSession->status;
                                            $isPendingTask = $statusEnum === \App\Enums\PtSessionStatus::Pending;
                                            $taskMember = $taskSession->member;
                                            $detailHref = $isMobileRoute
                                                ? route('mobile.trainer.sessions.show', $taskSession)
                                                : ($taskMember ? route('trainer.clients.show', $taskMember->id) : '#');
                                        @endphp
                                        <div
                                            wire:key="task-session-{{ $taskSession->id }}"
                                            class="flex flex-col justify-between p-4 rounded-2xl bg-white border border-[#E5E7EB] {{ $isPendingTask ? 'border-l-4 border-l-[#FF5722]' : '' }} hover:border-[#FF5722]/50 transition shadow-sm space-y-3">
                                            <div class="flex items-start justify-between gap-3">
                                                <a href="{{ $detailHref }}" class="flex items-center gap-3 min-w-0 group flex-1">
                                                    @if ($taskMember?->avatar_url)
                                                        <img src="{{ $taskMember->avatar_url }}" alt="{{ $taskMember->name }}" class="w-10 h-10 rounded-full object-cover shrink-0 border border-[#E5E7EB]">
                                                    @else
                                                        <div class="w-10 h-10 rounded-full bg-orange-50 border border-orange-200 text-[#FF5722] flex items-center justify-center font-bold text-xs shrink-0">
                                                            {{ strtoupper(substr($taskMember->name ?? 'M', 0, 2)) }}
                                                        </div>
                                                    @endif
                                                    <div class="min-w-0">
                                                        <h4 class="text-sm font-bold text-[#16151A] group-hover:text-[#FF5722] transition truncate font-poppins">
                                                            Sesi PT &bull; {{ $taskMember->name ?? 'Member FitCore' }}
                                                        </h4>
                                                        <p class="text-[11px] text-[#565A66] truncate">
                                                            <span class="font-bold text-[#FF5722] tabular-nums">{{ $taskSession->time_range }}</span>
                                                            &middot; {{ $taskSession->session_info }}
                                                        </p>
                                                    </div>
                                                </a>

                                                <span class="px-2.5 py-0.5 text-[10px] font-bold rounded-full shrink-0 {{ $statusEnum->badgeClasses() }}">
                                                    {{ $statusEnum->label() }}
                                                </span>
                                            </div>

                                            @if ($isPendingTask)
                                                <div class="grid grid-cols-2 gap-2 pt-2.5 border-t border-[#F1F2F4]">
                                                    <button
                                                        type="button"
                                                        wire:click.stop="rejectSession({{ $taskSession->id }})"
                                                        wire:loading.attr="disabled"
                                                        class="w-full px-3 py-2 bg-white hover:bg-rose-50 hover:text-rose-600 hover:border-rose-200 text-[#565A66] font-bold rounded-full text-xs transition cursor-pointer border border-[#E5E7EB] text-center">
                                                        Tolak
                                                    </button>
                                                    <button
                                                        type="button"
                                                        wire:click.stop="confirmSession({{ $taskSession->id }})"
                                                        wire:loading.attr="disabled"
                                                        class="w-full px-3.5 py-2 bg-[#FF5722] hover:bg-[#E64A19] text-white font-bold rounded-full text-xs transition shadow-sm cursor-pointer text-center">
                                                        Terima
                                                    </button>
                                                </div>
                                            @elseif ($isMobileRoute)
                                                <div class="pt-2 border-t border-[#F1F2F4] flex justify-end">
                                                    <a href="{{ route('mobile.trainer.sessions.show', $taskSession) }}" class="text-xs font-bold text-[#FF5722] hover:underline">
                                                        Lihat Detail Sesi &rarr;
                                                    </a>
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        @else
            <!-- ==================== MODE: KALENDER ==================== -->
            @if ($view === 'month')
                @php
                    $selectedMonthSessions = $this->monthSessions->get($date) ?? collect();
                @endphp

                <!-- A. Mobile Touch Calendar Grid (< md, Zero Horizontal Scroll) -->
                <div class="md:hidden space-y-4">
                    <div class="rounded-2xl border border-[#E5E7EB] bg-[#FAFAFA] p-3 space-y-2">
                        <div class="grid grid-cols-7 text-center pb-1.5 border-b border-[#E5E7EB]">
                            @foreach (['MIN', 'SEN', 'SEL', 'RAB', 'KAM', 'JUM', 'SAB'] as $dayHeader)
                                <span class="text-[10px] font-bold text-[#565A66] uppercase tracking-wider">{{ $dayHeader }}</span>
                            @endforeach
                        </div>

                        <div class="grid grid-cols-7 gap-1">
                            @foreach ($this->monthGrid as $gridDate)
                                @php
                                    $dayDateString = $gridDate->toDateString();
                                    $isCurrentMonth = $gridDate->isSameMonth($parsedDate);
                                    $isToday = $dayDateString === $todayString;
                                    $isSelected = $dayDateString === $date;
                                    $daySessions = $this->monthSessions->get($dayDateString) ?? collect();
                                    $hasPending = $daySessions->contains(fn ($s) => $s->status === \App\Enums\PtSessionStatus::Pending);
                                    $hasConfirmed = $daySessions->contains(fn ($s) => in_array($s->status, [\App\Enums\PtSessionStatus::Confirmed, \App\Enums\PtSessionStatus::Scheduled], true));
                                    $hasOther = $daySessions->isNotEmpty() && ! $hasPending && ! $hasConfirmed;
                                @endphp
                                <button
                                    type="button"
                                    wire:key="mobile-month-day-{{ $dayDateString }}"
                                    wire:click="goToDate('{{ $dayDateString }}')"
                                    class="h-11 rounded-xl flex flex-col items-center justify-center transition cursor-pointer select-none {{ $isSelected ? 'bg-[#FF5722] text-white shadow-sm font-bold' : ($isToday ? 'bg-white text-[#FF5722] border border-[#FF5722]/50 font-bold' : ($isCurrentMonth ? 'bg-white text-[#16151A] hover:bg-gray-100 font-medium' : 'text-gray-300 bg-transparent')) }}">
                                    <span class="text-xs tabular-nums">{{ $gridDate->day }}</span>
                                    <div class="flex items-center gap-0.5 mt-0.5 h-1.5">
                                        @if ($hasPending)
                                            <span class="w-1.5 h-1.5 rounded-full {{ $isSelected ? 'bg-white' : 'bg-amber-500' }}"></span>
                                        @endif
                                        @if ($hasConfirmed)
                                            <span class="w-1.5 h-1.5 rounded-full {{ $isSelected ? 'bg-white/90' : 'bg-emerald-500' }}"></span>
                                        @endif
                                        @if ($hasOther)
                                            <span class="w-1.5 h-1.5 rounded-full {{ $isSelected ? 'bg-white/75' : 'bg-blue-500' }}"></span>
                                        @endif
                                    </div>
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <!-- Mobile Selected Day Agenda List -->
                    <div class="rounded-2xl border border-[#E5E7EB] bg-white overflow-hidden">
                        <div class="px-4 py-3 bg-[#FAFAFA] border-b border-[#E5E7EB] flex items-center justify-between">
                            <h3 class="text-xs sm:text-sm font-bold text-[#16151A] font-poppins">
                                {{ $parsedDate->copy()->locale('id')->translatedFormat('l, d F Y') }}
                            </h3>
                            <span class="px-2.5 py-0.5 rounded-full bg-[#FF5722]/10 text-[#FF5722] font-bold text-[11px] tabular-nums">
                                {{ $selectedMonthSessions->count() }} Sesi
                            </span>
                        </div>

                        <div class="divide-y divide-[#F1F2F4]">
                            @forelse ($selectedMonthSessions as $session)
                                @php
                                    $statusEnum = $session->status;
                                    $detailHref = $isMobileRoute
                                        ? route('mobile.trainer.sessions.show', $session)
                                        : route('trainer.clients.show', $session->member_id);
                                @endphp
                                <div wire:key="mobile-month-session-{{ $session->id }}" class="p-3.5 space-y-2.5">
                                    <a href="{{ $detailHref }}" class="flex items-center justify-between gap-2.5 group">
                                        <div class="flex items-center gap-3 min-w-0">
                                            <div class="w-12 shrink-0 border-r border-[#E5E7EB] pr-2 tabular-nums">
                                                <span class="block text-xs font-bold text-[#16151A]">{{ substr($session->start_time, 0, 5) }}</span>
                                                <span class="block text-[10px] text-[#565A66]">{{ substr($session->end_time, 0, 5) }}</span>
                                            </div>
                                            <div class="min-w-0">
                                                <h4 class="text-xs font-bold text-[#16151A] group-hover:text-[#FF5722] truncate font-poppins">
                                                    {{ $session->member->name }}
                                                </h4>
                                                <p class="text-[11px] text-[#565A66] truncate">{{ $session->session_info }}</p>
                                            </div>
                                        </div>
                                        <span class="px-2 py-0.5 text-[10px] font-bold rounded-full shrink-0 {{ $statusEnum->badgeClasses() }}">
                                            {{ $statusEnum->label() }}
                                        </span>
                                    </a>

                                    @if ($statusEnum === \App\Enums\PtSessionStatus::Pending)
                                        <div class="grid grid-cols-2 gap-2 pt-1">
                                            <button type="button" wire:click="rejectSession({{ $session->id }})" wire:loading.attr="disabled"
                                                    class="py-1.5 rounded-full border border-[#E5E7EB] text-xs font-bold text-[#565A66] hover:bg-rose-50 hover:text-rose-600 cursor-pointer">
                                                Tolak
                                            </button>
                                            <button type="button" wire:click="confirmSession({{ $session->id }})" wire:loading.attr="disabled"
                                                    class="py-1.5 rounded-full bg-[#FF5722] hover:bg-[#E64A19] text-white text-xs font-bold shadow-sm cursor-pointer">
                                                Terima
                                            </button>
                                        </div>
                                    @endif
                                </div>
                            @empty
                                <div class="p-6 text-center text-xs text-[#565A66]">
                                    Tidak ada sesi pada tanggal {{ $parsedDate->copy()->locale('id')->translatedFormat('d M Y') }}.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- B. Desktop Full Month Grid (>= md) -->
                <div class="hidden md:block space-y-4">
                    <div class="rounded-2xl border border-[#E5E7EB] overflow-hidden bg-white">
                        <div class="grid grid-cols-7 border-b border-[#E5E7EB] bg-[#FAFAFA]">
                            @foreach (['MIN', 'SEN', 'SEL', 'RAB', 'KAM', 'JUM', 'SAB'] as $dayHeader)
                                <div class="text-[11px] font-bold text-[#565A66] uppercase tracking-wider text-center py-2.5">
                                    {{ $dayHeader }}
                                </div>
                            @endforeach
                        </div>

                        <div class="grid grid-cols-7 divide-x divide-[#E5E7EB]">
                            @foreach ($this->monthGrid as $gridDate)
                                @php
                                    $dayDateString = $gridDate->toDateString();
                                    $isCurrentMonth = $gridDate->isSameMonth($parsedDate);
                                    $isToday = $dayDateString === $todayString;
                                    $isSelected = $dayDateString === $date;
                                    $daySessions = $this->monthSessions->get($dayDateString) ?? collect();
                                    $isFirstOfMonth = $gridDate->day === 1;
                                @endphp

                                <div
                                    wire:key="grid-day-{{ $dayDateString }}"
                                    wire:click="goToDate('{{ $dayDateString }}')"
                                    class="min-h-[115px] p-2 border-b border-[#E5E7EB] flex flex-col transition cursor-pointer select-none {{ $isSelected ? 'bg-[#FF5722]/5 ring-2 ring-inset ring-[#FF5722]' : ($isCurrentMonth ? 'bg-white hover:bg-[#FAFAFA]' : 'bg-gray-50/60 hover:bg-gray-100/60') }}">
                                    <div class="flex items-center justify-center mb-1.5">
                                        @if ($isToday)
                                            <div class="w-7 h-7 rounded-full bg-[#FF5722] text-white font-bold text-xs flex items-center justify-center shadow-sm tabular-nums">
                                                {{ $gridDate->day }}
                                            </div>
                                        @elseif ($isFirstOfMonth)
                                            <div class="text-xs font-bold {{ $isCurrentMonth ? 'text-[#16151A]' : 'text-gray-400' }}">
                                                {{ $gridDate->locale('id')->translatedFormat('d M') }}
                                            </div>
                                        @else
                                            <div class="text-xs tabular-nums {{ $isCurrentMonth ? ($isSelected ? 'text-[#FF5722] font-bold' : 'text-[#16151A] font-semibold') : 'text-gray-400' }}">
                                                {{ $gridDate->day }}
                                            </div>
                                        @endif
                                    </div>

                                    <div class="space-y-1 flex-1 overflow-hidden">
                                        @foreach ($daySessions->take(2) as $sessionItem)
                                            @php
                                                $chipStyle = match($sessionItem->status) {
                                                    \App\Enums\PtSessionStatus::Pending => 'bg-amber-100 text-amber-900 border border-amber-300',
                                                    \App\Enums\PtSessionStatus::Confirmed, \App\Enums\PtSessionStatus::Scheduled => 'bg-emerald-600 text-white',
                                                    \App\Enums\PtSessionStatus::InProgress => 'bg-indigo-600 text-white',
                                                    \App\Enums\PtSessionStatus::Completed, \App\Enums\PtSessionStatus::Done => 'bg-blue-100 text-blue-800 border border-blue-200',
                                                    \App\Enums\PtSessionStatus::Cancelled => 'bg-gray-100 text-gray-400 line-through',
                                                };
                                                $startTimeFormatted = \Carbon\Carbon::parse($sessionItem->start_time)->format('H:i');
                                            @endphp
                                            <div
                                                class="text-[11px] leading-tight px-1.5 py-0.5 rounded font-medium truncate {{ $chipStyle }}"
                                                title="{{ $startTimeFormatted }} - {{ $sessionItem->member->name }} ({{ $sessionItem->status->label() }})">
                                                <span class="font-bold tabular-nums">{{ $startTimeFormatted }}</span>
                                                <span>{{ Str::limit($sessionItem->member->name, 9) }}</span>
                                            </div>
                                        @endforeach

                                        @if ($daySessions->count() > 2)
                                            <div class="text-[10px] text-[#565A66] font-bold px-1">
                                                +{{ $daySessions->count() - 2 }} lainnya
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Desktop Selected Day Quick Detail Drawer -->
                    <div class="rounded-2xl border border-[#E5E7EB] bg-[#FAFAFA] overflow-hidden">
                        <div class="px-5 py-3 border-b border-[#E5E7EB] flex items-center justify-between bg-white">
                            <span class="text-xs font-bold text-[#16151A] font-poppins">
                                Ringkasan Tanggal: {{ $parsedDate->copy()->locale('id')->translatedFormat('l, d F Y') }}
                            </span>
                            <button type="button" wire:click="setView('day')" class="text-xs font-bold text-[#FF5722] hover:underline cursor-pointer">
                                Buka Tampilan Harian ({{ $selectedMonthSessions->count() }} Sesi) &rarr;
                            </button>
                        </div>

                        @if ($selectedMonthSessions->isNotEmpty())
                            <div class="divide-y divide-[#E5E7EB] bg-white">
                                @foreach ($selectedMonthSessions as $daySess)
                                    <div class="px-5 py-3 flex items-center justify-between gap-4">
                                        <div class="flex items-center gap-3 min-w-0">
                                            <span class="text-xs font-bold text-[#16151A] tabular-nums w-28 shrink-0">
                                                {{ substr($daySess->start_time, 0, 5) }} - {{ substr($daySess->end_time, 0, 5) }} WIB
                                            </span>
                                            <a href="{{ route('trainer.clients.show', $daySess->member_id) }}" class="text-xs font-bold text-[#16151A] hover:text-[#FF5722] truncate">
                                                {{ $daySess->member->name }}
                                            </a>
                                            <span class="text-[11px] text-[#565A66] truncate">&middot; {{ $daySess->session_info }}</span>
                                        </div>

                                        <div class="flex items-center gap-2 shrink-0">
                                            @if ($daySess->status === \App\Enums\PtSessionStatus::Pending)
                                                <button type="button" wire:click="rejectSession({{ $daySess->id }})" wire:loading.attr="disabled"
                                                        class="px-3 py-1 rounded-full border border-[#E5E7EB] text-[11px] font-bold text-[#565A66] hover:bg-rose-50 hover:text-rose-600 cursor-pointer">
                                                    Tolak
                                                </button>
                                                <button type="button" wire:click="confirmSession({{ $daySess->id }})" wire:loading.attr="disabled"
                                                        class="px-3 py-1 rounded-full bg-[#FF5722] hover:bg-[#E64A19] text-white text-[11px] font-bold cursor-pointer">
                                                    Terima
                                                </button>
                                            @else
                                                <span class="px-2.5 py-0.5 text-[10px] font-bold rounded-full {{ $daySess->status->badgeClasses() }}">
                                                    {{ $daySess->status->label() }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

            @elseif ($view === 'week')
                <!-- Week View: Mobile Agenda Strip + Desktop 7-Day Grid -->
                <div x-data="{ mobileTab: 'agenda' }" class="space-y-4">
                    <div class="flex items-center justify-between gap-1.5 md:hidden bg-[#F6F6F7] p-1 rounded-full border border-[#E5E7EB]">
                        <button
                            type="button"
                            @click="mobileTab = 'agenda'"
                            :class="mobileTab === 'agenda' ? 'bg-white text-[#16151A] font-bold shadow-sm' : 'text-[#565A66] hover:text-[#16151A]'"
                            class="flex-1 py-1.5 px-3 rounded-full text-xs transition cursor-pointer text-center">
                            Agenda Harian
                        </button>
                        <button
                            type="button"
                            @click="mobileTab = 'grid'"
                            :class="mobileTab === 'grid' ? 'bg-white text-[#16151A] font-bold shadow-sm' : 'text-[#565A66] hover:text-[#16151A]'"
                            class="flex-1 py-1.5 px-3 rounded-full text-xs transition cursor-pointer text-center">
                            Tabel 7 Hari
                        </button>
                    </div>

                    <!-- Mobile Week Strip + List -->
                    <div class="md:hidden space-y-3" x-show="mobileTab === 'agenda'">
                        <div class="grid grid-cols-7 gap-1 p-1.5 bg-[#FAFAFA] rounded-2xl border border-[#E5E7EB]">
                            @foreach ($this->weekDays as $wDate)
                                @php
                                    $wDateString = $wDate->toDateString();
                                    $isToday = $wDateString === $todayString;
                                    $isSelected = $wDateString === $date;
                                    $daySessions = $this->monthSessions->get($wDateString) ?? collect();
                                    $hasPending = $daySessions->contains(fn ($s) => $s->status === \App\Enums\PtSessionStatus::Pending);
                                    $hasConfirmed = $daySessions->contains(fn ($s) => in_array($s->status, [\App\Enums\PtSessionStatus::Confirmed, \App\Enums\PtSessionStatus::Scheduled], true));
                                    $hasOther = $daySessions->isNotEmpty() && ! $hasPending && ! $hasConfirmed;
                                @endphp
                                <button
                                    type="button"
                                    wire:key="mobile-week-strip-{{ $wDateString }}"
                                    wire:click="goToDate('{{ $wDateString }}')"
                                    class="flex flex-col items-center justify-center py-2 px-0.5 rounded-xl transition cursor-pointer select-none {{ $isSelected ? 'bg-[#FF5722] text-white shadow-sm font-bold' : ($isToday ? 'bg-white text-[#FF5722] font-semibold border border-[#FF5722]/40 shadow-sm' : 'text-[#565A66] hover:bg-white') }}">
                                    <span class="text-[10px] uppercase tracking-wider {{ $isSelected ? 'text-white/80' : 'text-[#565A66]' }}">{{ $wDate->locale('id')->translatedFormat('D') }}</span>
                                    <span class="text-sm font-bold mt-0.5 tabular-nums">{{ $wDate->day }}</span>
                                    <div class="flex items-center gap-0.5 mt-1 h-1.5">
                                        @if ($hasPending)
                                            <span class="w-1.5 h-1.5 rounded-full {{ $isSelected ? 'bg-white' : 'bg-amber-500' }}"></span>
                                        @endif
                                        @if ($hasConfirmed)
                                            <span class="w-1.5 h-1.5 rounded-full {{ $isSelected ? 'bg-white/90' : 'bg-emerald-500' }}"></span>
                                        @endif
                                        @if ($hasOther)
                                            <span class="w-1.5 h-1.5 rounded-full {{ $isSelected ? 'bg-white/70' : 'bg-blue-500' }}"></span>
                                        @endif
                                    </div>
                                </button>
                            @endforeach
                        </div>

                        @php
                            $weekSelectedDaySessions = $this->monthSessions->get($date) ?? collect();
                        @endphp
                        <div class="rounded-2xl border border-[#E5E7EB] bg-white overflow-hidden shadow-sm">
                            <div class="px-4 py-3 bg-[#FAFAFA] border-b border-[#E5E7EB] flex items-center justify-between">
                                <h4 class="text-xs sm:text-sm font-bold text-[#16151A] font-poppins">
                                    {{ $parsedDate->copy()->locale('id')->translatedFormat('l, d F Y') }}
                                </h4>
                                <span class="px-2.5 py-0.5 rounded-full bg-[#FF5722]/10 text-[#FF5722] font-bold text-[11px] tabular-nums">
                                    {{ $weekSelectedDaySessions->count() }} Sesi
                                </span>
                            </div>

                            <div class="divide-y divide-[#F1F2F4]">
                                @forelse ($weekSelectedDaySessions as $session)
                                    @php
                                        $statusEnum = $session->status;
                                        $detailHref = $isMobileRoute
                                            ? route('mobile.trainer.sessions.show', $session)
                                            : route('trainer.clients.show', $session->member_id);
                                    @endphp
                                    <div wire:key="week-mobile-agenda-session-{{ $session->id }}" class="p-3.5 space-y-2.5">
                                        <a href="{{ $detailHref }}" class="flex items-start gap-3 min-w-0 group">
                                            <div class="w-10 h-10 rounded-full bg-orange-50 border border-orange-200 flex items-center justify-center font-bold text-[#FF5722] text-xs overflow-hidden shrink-0">
                                                @if ($session->member?->avatar_url)
                                                    <img src="{{ $session->member->avatar_url }}" alt="{{ $session->member->name }}" class="w-full h-full object-cover">
                                                @else
                                                    {{ strtoupper(substr($session->member->name, 0, 2)) }}
                                                @endif
                                            </div>
                                            <div class="min-w-0 flex-1">
                                                <div class="flex items-center justify-between gap-2 flex-wrap">
                                                    <span class="font-bold text-sm text-[#16151A] group-hover:text-[#FF5722] truncate">{{ $session->member->name }}</span>
                                                    <span class="px-2 py-0.5 text-[10px] font-bold rounded-full shrink-0 {{ $statusEnum->badgeClasses() }}">
                                                        {{ $statusEnum->label() }}
                                                    </span>
                                                </div>
                                                <div class="text-xs text-[#565A66] mt-0.5 flex items-center gap-2 flex-wrap">
                                                    <span class="font-semibold text-[#16151A] tabular-nums">{{ $session->time_range }}</span>
                                                    <span>&middot;</span>
                                                    <span class="truncate">{{ $session->session_info }}</span>
                                                </div>
                                            </div>
                                        </a>

                                        @if ($statusEnum === \App\Enums\PtSessionStatus::Pending)
                                            <div class="grid grid-cols-2 gap-2 pt-2 border-t border-[#F1F2F4]">
                                                <button
                                                    type="button"
                                                    wire:click.stop="rejectSession({{ $session->id }})"
                                                    wire:loading.attr="disabled"
                                                    class="w-full px-3 py-1.5 bg-white hover:bg-rose-50 hover:text-rose-600 text-[#565A66] font-bold rounded-full text-xs transition cursor-pointer border border-[#E5E7EB] text-center">
                                                    Tolak
                                                </button>
                                                <button
                                                    type="button"
                                                    wire:click.stop="confirmSession({{ $session->id }})"
                                                    wire:loading.attr="disabled"
                                                    class="w-full px-3.5 py-1.5 bg-[#FF5722] hover:bg-[#E64A19] text-white font-bold rounded-full text-xs transition shadow-sm cursor-pointer text-center">
                                                    Terima
                                                </button>
                                            </div>
                                        @endif
                                    </div>
                                @empty
                                    <div class="py-8 text-center text-[#565A66]">
                                        <p class="font-semibold text-xs text-[#16151A]">Tidak ada sesi pada hari ini</p>
                                        <p class="text-[11px] text-[#565A66] mt-0.5">Pilih tanggal lain pada strip di atas.</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <!-- Desktop 7-Day Grid -->
                    <div :class="mobileTab === 'grid' ? 'block' : 'hidden md:block'">
                        <div class="rounded-2xl border border-[#E5E7EB] overflow-hidden bg-white">
                            <div class="overflow-x-auto">
                                <div class="min-w-[700px] md:min-w-0">
                                    <div class="grid grid-cols-7 border-b border-[#E5E7EB] bg-[#FAFAFA]">
                                        @foreach (['MIN', 'SEN', 'SEL', 'RAB', 'KAM', 'JUM', 'SAB'] as $dayHeader)
                                            <div class="text-[11px] font-bold text-[#565A66] uppercase tracking-wider text-center py-2.5">
                                                {{ $dayHeader }}
                                            </div>
                                        @endforeach
                                    </div>

                                    <div class="grid grid-cols-7 divide-x divide-[#E5E7EB]">
                                        @foreach ($this->weekDays as $wDate)
                                            @php
                                                $wDateString = $wDate->toDateString();
                                                $isToday = $wDateString === $todayString;
                                                $isSelected = $wDateString === $date;
                                                $daySessions = $this->monthSessions->get($wDateString) ?? collect();
                                            @endphp
                                            <div
                                                wire:key="week-day-{{ $wDateString }}"
                                                wire:click="goToDate('{{ $wDateString }}')"
                                                class="min-h-[220px] p-2 flex flex-col transition cursor-pointer select-none {{ $isSelected ? 'bg-[#FF5722]/5 ring-2 ring-inset ring-[#FF5722]' : 'bg-white hover:bg-[#FAFAFA]' }}">
                                                <div class="flex items-center justify-center mb-2">
                                                    @if ($isToday)
                                                        <div class="w-7 h-7 rounded-full bg-[#FF5722] text-white font-bold text-xs flex items-center justify-center shadow-sm tabular-nums">
                                                            {{ $wDate->day }}
                                                        </div>
                                                    @else
                                                        <div class="text-xs sm:text-sm tabular-nums {{ $isSelected ? 'text-[#FF5722] font-bold' : 'text-[#16151A] font-semibold' }}">
                                                            {{ $wDate->day }}
                                                        </div>
                                                    @endif
                                                </div>

                                                <div class="space-y-1.5 flex-1 overflow-hidden">
                                                    @forelse ($daySessions as $sessionItem)
                                                        @php
                                                            $chipStyle = match($sessionItem->status) {
                                                                \App\Enums\PtSessionStatus::Pending => 'bg-amber-100 text-amber-900 border border-amber-300 font-medium',
                                                                \App\Enums\PtSessionStatus::Confirmed, \App\Enums\PtSessionStatus::Scheduled => 'bg-emerald-600 text-white font-medium',
                                                                \App\Enums\PtSessionStatus::InProgress => 'bg-indigo-600 text-white font-medium',
                                                                \App\Enums\PtSessionStatus::Completed, \App\Enums\PtSessionStatus::Done => 'bg-blue-100 text-blue-800 border border-blue-200 font-medium',
                                                                \App\Enums\PtSessionStatus::Cancelled => 'bg-gray-100 text-gray-400 line-through font-medium',
                                                            };
                                                            $startTimeFormatted = \Carbon\Carbon::parse($sessionItem->start_time)->format('H:i');
                                                            $endTimeFormatted = \Carbon\Carbon::parse($sessionItem->end_time)->format('H:i');
                                                        @endphp
                                                        <div
                                                            class="text-[10px] leading-tight p-1.5 rounded-lg shadow-sm {{ $chipStyle }}"
                                                            title="{{ $sessionItem->time_range }} - {{ $sessionItem->member->name }} ({{ $sessionItem->status->label() }})">
                                                            <div class="font-bold whitespace-nowrap tabular-nums">{{ $startTimeFormatted }} - {{ $endTimeFormatted }}</div>
                                                            <div class="truncate mt-0.5">{{ $sessionItem->member->name }}</div>
                                                        </div>
                                                    @empty
                                                        <div class="text-[10px] text-gray-400 text-center py-4">-</div>
                                                    @endforelse
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            @else
                <!-- Day View (Jadwal Harian) -->
                <div class="rounded-2xl border border-[#E5E7EB] overflow-hidden bg-white">
                    <div class="px-5 sm:px-6 py-4 bg-[#FAFAFA] border-b border-[#E5E7EB] flex items-center justify-between gap-3">
                        <div>
                            <h3 class="text-sm sm:text-base font-bold text-[#16151A] font-poppins">
                                {{ $parsedDate->copy()->locale('id')->translatedFormat('l, d F Y') }}
                            </h3>
                            <p class="text-xs text-[#565A66] mt-0.5">Agenda sesi latihan pada tanggal terpilih</p>
                        </div>
                        <span class="px-3 py-1 rounded-full bg-[#FF5722]/10 text-[#FF5722] font-bold text-xs border border-[#FF5722]/20 tabular-nums shrink-0">
                            {{ $this->sessions->count() }} Sesi
                        </span>
                    </div>

                    @if ($this->sessions->isEmpty())
                        <div class="py-12 px-6 text-center text-[#565A66]">
                            <p class="font-poppins font-bold text-sm text-[#16151A]">Tidak ada sesi pada hari ini</p>
                            <p class="text-xs text-[#565A66] mt-1">Silakan pilih tanggal lain pada kalender.</p>
                        </div>
                    @else
                        <div class="divide-y divide-[#F1F2F4]">
                            @foreach ($this->sessions as $session)
                                @php
                                    $statusEnum = $session->status;
                                    $classes = $statusEnum->badgeClasses();
                                    $dayMemberAvatarUrl = $session->member?->avatar_url;
                                    $detailHref = $isMobileRoute
                                        ? route('mobile.trainer.sessions.show', $session)
                                        : route('trainer.clients.show', $session->member_id);
                                @endphp
                                <div wire:key="day-session-{{ $session->id }}" class="flex flex-col sm:flex-row sm:items-center justify-between gap-3.5 p-4 sm:px-6 hover:bg-[#FAFAFA] transition">
                                    <a href="{{ $detailHref }}" class="flex items-center gap-3.5 min-w-0 flex-1 group">
                                        <!-- Time Rail -->
                                        <div class="w-14 shrink-0 border-r border-[#E5E7EB] pr-3 tabular-nums">
                                            <span class="block font-poppins font-bold text-sm text-[#16151A]">
                                                {{ substr($session->start_time, 0, 5) }}
                                            </span>
                                            <span class="block text-[11px] text-[#565A66]">
                                                {{ substr($session->end_time, 0, 5) }}
                                            </span>
                                        </div>

                                        <div class="w-10 h-10 rounded-full bg-orange-50 border border-orange-200 flex items-center justify-center font-bold text-[#FF5722] text-xs overflow-hidden shrink-0">
                                            @if ($dayMemberAvatarUrl)
                                                <img src="{{ $dayMemberAvatarUrl }}" alt="{{ $session->member->name }}" class="w-full h-full object-cover">
                                            @else
                                                {{ strtoupper(substr($session->member->name, 0, 2)) }}
                                            @endif
                                        </div>

                                        <div class="min-w-0 flex-1">
                                            <div class="flex items-center justify-between sm:justify-start gap-2 flex-wrap">
                                                <h4 class="font-bold text-sm text-[#16151A] group-hover:text-[#FF5722] truncate transition font-poppins">
                                                    {{ $session->member->name }}
                                                </h4>
                                                <span class="px-2.5 py-0.5 text-[10px] font-bold rounded-full shrink-0 {{ $classes }}">
                                                    {{ $statusEnum->label() }}
                                                </span>
                                            </div>
                                            <div class="text-xs text-[#565A66] mt-0.5 flex items-center gap-2 flex-wrap">
                                                <span class="font-semibold text-[#16151A] whitespace-nowrap tabular-nums">{{ $session->time_range }}</span>
                                                <span>&middot;</span>
                                                <span class="truncate">{{ $session->session_info }}</span>
                                            </div>
                                        </div>
                                    </a>

                                    <div class="flex items-center gap-2 sm:self-auto shrink-0 w-full sm:w-auto pt-2.5 border-t border-[#F1F2F4] sm:border-0 sm:pt-0">
                                        @if ($statusEnum === \App\Enums\PtSessionStatus::Pending)
                                            <div class="grid grid-cols-2 gap-2 w-full sm:w-auto sm:flex sm:items-center sm:gap-2">
                                                <button
                                                    type="button"
                                                    wire:click="rejectSession({{ $session->id }})"
                                                    wire:loading.attr="disabled"
                                                    class="w-full sm:w-auto px-4 py-1.5 bg-white hover:bg-rose-50 hover:text-rose-600 hover:border-rose-200 text-[#565A66] font-bold rounded-full text-xs transition cursor-pointer border border-[#E5E7EB] text-center">
                                                    Tolak
                                                </button>
                                                <button
                                                    type="button"
                                                    wire:click="confirmSession({{ $session->id }})"
                                                    wire:loading.attr="disabled"
                                                    class="w-full sm:w-auto px-4 py-1.5 bg-[#FF5722] hover:bg-[#E64A19] text-white font-bold rounded-full text-xs transition shadow-sm cursor-pointer text-center">
                                                    Terima
                                                </button>
                                            </div>
                                        @elseif ($statusEnum === \App\Enums\PtSessionStatus::Confirmed || $statusEnum === \App\Enums\PtSessionStatus::Scheduled)
                                            <span class="inline-flex items-center justify-center gap-1.5 px-3 py-1 bg-emerald-50 text-emerald-700 border border-emerald-200 font-bold rounded-full text-xs w-full sm:w-auto">
                                                <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                                </svg>
                                                Terkonfirmasi
                                            </span>
                                        @elseif ($statusEnum === \App\Enums\PtSessionStatus::InProgress)
                                            <span class="inline-flex items-center justify-center gap-1.5 px-3 py-1 bg-indigo-50 text-indigo-700 border border-indigo-200 font-bold rounded-full text-xs w-full sm:w-auto">
                                                Berlangsung
                                            </span>
                                        @elseif ($statusEnum === \App\Enums\PtSessionStatus::Completed || $statusEnum === \App\Enums\PtSessionStatus::Done)
                                            <span class="inline-flex items-center justify-center gap-1.5 px-3 py-1 bg-blue-50 text-blue-700 border border-blue-200 font-bold rounded-full text-xs w-full sm:w-auto">
                                                <svg class="w-3.5 h-3.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                                </svg>
                                                Selesai
                                            </span>
                                        @elseif ($statusEnum === \App\Enums\PtSessionStatus::Cancelled)
                                            <span class="inline-flex items-center justify-center px-3 py-1 bg-zinc-100 text-zinc-500 border border-zinc-200 font-semibold rounded-full text-xs w-full sm:w-auto">
                                                Dibatalkan
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endif
        @endif
        </div>
    </div>
</div>
