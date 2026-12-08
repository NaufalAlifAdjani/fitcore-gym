{{--
|--------------------------------------------------------------------------
| FitCore Athletic - Mobile UI
|--------------------------------------------------------------------------
| ROLE         : PERSONAL TRAINER (PT)
| MODUL        : Riwayat & Detail Klien Mobile
| VIEW         : mobile.trainer.clients.show
| LAYOUT       : layouts.mobile-trainer
| TEMA         : Light Theme (#F6F6F7, Surface #FFFFFF, Primary #FF5722, Text #16151A / #565A66)
|--------------------------------------------------------------------------
--}}

@php
    $memberCode = $member->memberProfile?->member_code ?? ('MBR-' . str_pad((string) $member->id, 4, '0', STR_PAD_LEFT));
    $todayStart = \Carbon\Carbon::today('Asia/Jakarta')->startOfDay();
@endphp

<x-layouts.mobile-trainer title="Riwayat Member: {{ $member->name }} - FitCore Coach" active="clients">
    <div class="space-y-4">

        <!-- 1. Header Navigasi Atas -->
        <div class="flex items-center justify-between gap-3 pb-1">
            <div class="flex items-center gap-3 min-w-0">
                <a href="{{ route('mobile.trainer.clients.index') }}"
                   class="w-9 h-9 rounded-full bg-white border border-[#E5E7EB] flex items-center justify-center text-[#16151A] hover:bg-gray-50 transition shadow-sm shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                </a>
                <div class="min-w-0">
                    <h1 class="text-lg font-extrabold font-poppins text-[#16151A] tracking-tight truncate">
                        {{ $member->name }}
                    </h1>
                    <p class="text-[11px] font-semibold text-[#565A66]">ID: {{ $memberCode }}</p>
                </div>
            </div>

            <x-whatsapp-contact-button
                :user="$member"
                label="WhatsApp"
                size="xs"
                :message="'Halo ' . $member->name . ', saya Coach ' . $trainer->name . ' dari FitCore Gym'"
            />
        </div>

        <!-- 2. Kartu Profil Member & Metrik Ringkas -->
        <div class="bg-white border border-[#E5E7EB] rounded-2xl p-4 shadow-[0_4px_12px_rgba(0,0,0,0.04)] space-y-4">
            <div class="flex items-center gap-3.5">
                @if ($member->avatar_url)
                    <img src="{{ $member->avatar_url }}" alt="{{ $member->name }}" class="w-14 h-14 rounded-2xl object-cover border border-[#E5E7EB] shadow-sm shrink-0">
                @else
                    <div class="w-14 h-14 rounded-2xl bg-orange-50 border border-orange-200 text-[#FF5722] flex items-center justify-center font-poppins font-extrabold text-lg shrink-0">
                        {{ strtoupper(substr($member->name, 0, 2)) }}
                    </div>
                @endif

                <div class="min-w-0 flex-1 space-y-0.5">
                    <div class="flex flex-wrap items-center gap-1.5">
                        <h2 class="text-sm font-bold font-poppins text-[#16151A] truncate">{{ $member->name }}</h2>
                        @if ($member->memberProfile?->gender)
                            <span class="px-1.5 py-0.5 rounded text-[9px] font-bold bg-gray-100 text-[#565A66] uppercase">
                                {{ $member->memberProfile->gender }}
                            </span>
                        @endif
                    </div>
                    <p class="text-[11px] text-[#565A66] truncate">{{ $member->email }}</p>
                    @if ($member->phone)
                        <p class="text-[11px] font-medium text-[#16151A]">{{ $member->phone }}</p>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-3 gap-2 pt-3 border-t border-[#E5E7EB] text-center">
                <div class="p-2.5 rounded-xl bg-[#F6F6F7] border border-[#E5E7EB]">
                    <span class="block text-[9px] font-bold uppercase text-[#565A66]">Total Sesi</span>
                    <span class="font-poppins text-lg font-extrabold text-[#16151A]">{{ $totalPurchasedSessions ?? $totalSessionsWithTrainer }}</span>
                </div>
                <div class="p-2.5 rounded-xl bg-[#F6F6F7] border border-[#E5E7EB]">
                    <span class="block text-[9px] font-bold uppercase text-[#565A66]">Selesai</span>
                    <span class="font-poppins text-lg font-extrabold text-emerald-600">{{ $completedSessionsWithTrainer }}</span>
                </div>
                <div class="p-2.5 rounded-xl bg-[#F6F6F7] border border-[#E5E7EB]">
                    <span class="block text-[9px] font-bold uppercase text-[#565A66]">Sisa Kuota</span>
                    <span class="font-poppins text-lg font-extrabold {{ $remainingActiveQuota > 0 ? 'text-[#FF5722]' : 'text-gray-400' }}">{{ $remainingActiveQuota }}</span>
                </div>
            </div>
        </div>

        <!-- 3. Paket Kuota Aktif -->
        @if ($activeQuota)
            @php
                $percentage = $activeQuota->total_sessions > 0 ? min(100, max(0, round(($activeQuota->used_sessions / $activeQuota->total_sessions) * 100))) : 0;
                $daysLeft = $activeQuota->end_date
                    ? (int) $todayStart->diffInDays($activeQuota->end_date->copy()->startOfDay(), false)
                    : 0;
            @endphp
            <div class="rounded-2xl bg-gradient-to-r from-orange-50 via-white to-gray-50 p-4 border border-orange-200 shadow-sm space-y-2.5">
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <span class="inline-block px-2 py-0.5 rounded-full text-[9px] font-extrabold uppercase tracking-wider bg-[#FF5722] text-white">
                            Paket Aktif
                        </span>
                        <h3 class="font-poppins text-sm font-bold text-[#16151A] mt-1">
                            {{ $activeQuota->ptPackage?->name ?? 'Paket Personal Trainer' }}
                        </h3>
                    </div>
                    <span class="text-xs font-extrabold font-poppins text-[#FF5722] shrink-0">
                        {{ $activeQuota->remaining_sessions }} / {{ $activeQuota->total_sessions }}
                    </span>
                </div>

                <div class="w-full bg-gray-200 rounded-full h-1.5 overflow-hidden">
                    <div class="bg-[#FF5722] h-1.5 rounded-full transition-all duration-300" style="width: {{ $percentage }}%"></div>
                </div>

                <p class="text-[11px] font-inter text-[#565A66]">
                    Berlaku hingga <strong class="text-[#16151A]">{{ $activeQuota->end_date?->locale('id')->translatedFormat('d F Y') }}</strong> ({{ $daysLeft }} hari lagi).
                </p>
            </div>
        @else
            <div class="rounded-2xl bg-white p-4 border border-[#E5E7EB] text-xs font-inter text-[#565A66] flex items-center justify-between shadow-sm">
                <span>Member saat ini tidak memiliki kuota paket PT aktif.</span>
                <span class="font-bold text-gray-400 shrink-0 ml-2">Kuota Habis</span>
            </div>
        @endif

        <!-- 4. Filter Status Riwayat Sesi -->
        <div class="flex items-center gap-1.5 overflow-x-auto no-scrollbar py-0.5 -mx-3 px-3 sm:mx-0 sm:px-0">
            @foreach ([
                'all' => 'Semua Sesi',
                'completed' => 'Selesai',
                'confirmed' => 'Terkonfirmasi',
                'pending' => 'Menunggu',
                'cancelled' => 'Dibatalkan',
            ] as $key => $label)
                <a href="{{ route('mobile.trainer.clients.show', ['member' => $member->id, 'session_status' => $key]) }}"
                   class="px-3 py-1.5 rounded-full text-xs font-semibold transition shrink-0 whitespace-nowrap {{ $sessionStatusFilter === $key ? 'bg-[#FF5722] text-white shadow-sm' : 'bg-white border border-[#E5E7EB] text-[#565A66] hover:text-[#16151A]' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        <!-- 5. Daftar Riwayat Sesi -->
        <div class="space-y-3">
            @forelse ($sessions as $session)
                <a href="{{ route('mobile.trainer.sessions.show', $session) }}"
                   class="block rounded-2xl bg-white p-4 border border-[#E5E7EB] hover:border-[#FF5722]/40 shadow-sm transition space-y-2">
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-poppins text-xs font-bold text-[#16151A]">
                            {{ $session->session_date->locale('id')->translatedFormat('l, d M Y') }}
                        </span>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $session->status->badgeClasses() }}">
                            {{ $session->status->label() }}
                        </span>
                    </div>

                    <div class="flex items-center justify-between text-xs text-[#565A66]">
                        <span class="font-semibold text-[#FF5722]">{{ $session->time_range }}</span>
                        <span class="truncate max-w-[55%]">{{ $session->session_info }}</span>
                    </div>

                    @if ($session->completed_at)
                        <p class="text-[10px] font-medium text-emerald-600 pt-1 border-t border-gray-100">
                            Diselesaikan: {{ $session->completed_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB
                        </p>
                    @endif
                </a>
            @empty
                <div class="rounded-2xl bg-white border border-dashed border-[#E5E7EB] p-8 text-center">
                    <p class="text-xs font-semibold text-[#565A66]">
                        Tidak ada catatan riwayat sesi latihan dengan status yang dipilih.
                    </p>
                </div>
            @endforelse

            @if ($sessions->hasPages())
                <div class="pt-2">
                    {{ $sessions->links() }}
                </div>
            @endif
        </div>

    </div>
</x-layouts.mobile-trainer>

