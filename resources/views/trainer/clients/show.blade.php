<x-trainer-layout title="Riwayat Member: {{ $member->name }} - FitCore PT Portal">
    <div class="space-y-6">
        <!-- 1. Breadcrumbs -->
        <nav class="flex items-center gap-2 text-xs font-inter font-medium text-[#565A66]">
            <a href="{{ route('trainer.dashboard') }}" class="hover:text-[#FF5722] transition">Dashboard</a>
            <span>/</span>
            <a href="{{ route('trainer.clients.index') }}" class="hover:text-[#FF5722] transition">Klien Saya</a>
            <span>/</span>
            <span class="text-[#16151A] font-semibold">{{ $member->name }}</span>
        </nav>

        <!-- 2. Member Profile & Metrics Card -->
        <div class="rounded-2xl bg-white p-6 shadow-sm border border-[#E5E7EB] flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <div class="flex items-center gap-4">
                @if ($member->avatar_url)
                    <img src="{{ $member->avatar_url }}" alt="{{ $member->name }}" class="h-16 w-16 rounded-2xl object-cover border border-[#E5E7EB] shrink-0">
                @else
                    <div class="h-16 w-16 rounded-2xl bg-orange-50 border border-orange-200 text-[#FF5722] font-poppins font-extrabold flex items-center justify-center text-xl shrink-0">
                        {{ strtoupper(substr($member->name, 0, 2)) }}
                    </div>
                @endif

                <div class="space-y-1 min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                        <h1 class="font-poppins text-xl sm:text-2xl font-extrabold text-[#16151A] tracking-tight">
                            {{ $member->name }}
                        </h1>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#F6F6F7] text-[#565A66] border border-[#E5E7EB]">
                            {{ $member->memberProfile?->member_code ?? ('MBR-' . str_pad((string) $member->id, 4, '0', STR_PAD_LEFT)) }}
                        </span>
                    </div>

                    <div class="flex flex-wrap items-center gap-y-1 gap-x-3 text-xs font-inter text-[#565A66]">
                        <span>{{ $member->email }}</span>
                        @if ($member->memberProfile?->gender)
                            <span>&middot;</span>
                            <span class="uppercase font-medium">{{ $member->memberProfile->gender }}</span>
                        @endif
                        @if ($member->phone)
                            <x-whatsapp-contact-button
                                :user="$member"
                                :label="$member->phone"
                                size="xs"
                                :message="'Halo ' . $member->name . ', saya Coach ' . $trainer->name . ' dari FitCore Gym'"
                            />
                        @endif
                    </div>
                </div>
            </div>

            <!-- Unified Inline Metrics -->
            <div class="grid grid-cols-3 gap-6 border-t lg:border-t-0 lg:border-l border-[#E5E7EB] pt-4 lg:pt-0 lg:pl-8 tabular-nums">
                <div>
                    <span class="block text-[10px] font-bold text-[#565A66] uppercase tracking-wider font-inter">Total Sesi</span>
                    <span class="font-poppins text-2xl font-extrabold text-[#16151A]">{{ $totalPurchasedSessions ?? $totalSessionsWithTrainer }}</span>
                </div>
                <div>
                    <span class="block text-[10px] font-bold text-[#565A66] uppercase tracking-wider font-inter">Selesai</span>
                    <span class="font-poppins text-2xl font-extrabold text-emerald-600">{{ $completedSessionsWithTrainer }}</span>
                </div>
                <div>
                    <span class="block text-[10px] font-bold text-[#565A66] uppercase tracking-wider font-inter">Sisa Kuota</span>
                    <span class="font-poppins text-2xl font-extrabold {{ $remainingActiveQuota > 0 ? 'text-[#FF5722]' : 'text-gray-400' }}">
                        {{ $remainingActiveQuota }}
                    </span>
                </div>
            </div>
        </div>

        <!-- 3. Active Quota Package Bar -->
        @if ($activeQuota)
            @php
                $percentage = $activeQuota->total_sessions > 0 ? min(100, round(($activeQuota->used_sessions / $activeQuota->total_sessions) * 100)) : 0;
                $daysRemaining = $activeQuota->end_date ? (int) now('Asia/Jakarta')->startOfDay()->diffInDays($activeQuota->end_date->copy()->startOfDay(), false) : 0;
            @endphp
            <div class="rounded-2xl bg-white p-5 sm:p-6 border border-[#E5E7EB] border-l-4 border-l-[#FF5722] shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-orange-50 text-[#FF5722] border border-orange-200">
                            Paket Aktif
                        </span>
                        <h3 class="font-poppins text-base font-bold text-[#16151A]">
                            {{ $activeQuota->ptPackage?->name ?? 'Paket Personal Trainer' }}
                        </h3>
                    </div>
                    <p class="font-inter text-xs text-[#565A66] mt-1">
                        Berlaku hingga <strong class="text-[#16151A]">{{ $activeQuota->end_date?->locale('id')->translatedFormat('d F Y') }}</strong> ({{ $daysRemaining }} hari lagi).
                    </p>
                </div>

                <div class="sm:text-right shrink-0">
                    <div class="font-poppins text-base font-extrabold text-[#16151A] tabular-nums">
                        {{ $activeQuota->remaining_sessions }} <span class="text-xs font-normal text-[#565A66]">dari {{ $activeQuota->total_sessions }} sesi tersisa</span>
                    </div>
                    <div class="mt-1.5 w-full sm:w-52 bg-gray-100 rounded-full h-1.5 overflow-hidden">
                        <div class="bg-[#FF5722] h-1.5 rounded-full transition-all duration-300" style="width: {{ $percentage }}%"></div>
                    </div>
                </div>
            </div>
        @else
            <div class="rounded-2xl bg-white p-4 border border-[#E5E7EB] text-xs font-inter text-[#565A66] flex items-center justify-between shadow-sm">
                <span>Member saat ini tidak memiliki kuota paket PT aktif.</span>
                <span class="font-bold text-gray-400">Kuota Habis</span>
            </div>
        @endif

        <!-- 4. Sessions History Section -->
        <div class="rounded-2xl bg-white border border-[#E5E7EB] shadow-sm overflow-hidden">
            <div class="p-5 sm:px-6 border-b border-[#E5E7EB] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h2 class="font-poppins text-lg font-bold text-[#16151A]">
                        Riwayat Sesi Latihan
                    </h2>
                    <p class="font-inter text-xs text-[#565A66]">
                        Histori jadwal, kehadiran, dan status penyelesaian sesi bersama member.
                    </p>
                </div>

                <div class="flex items-center gap-1.5 overflow-x-auto pb-1 sm:pb-0">
                    @foreach ([
                        'all' => 'Semua Sesi',
                        'completed' => 'Selesai',
                        'confirmed' => 'Terkonfirmasi',
                        'pending' => 'Menunggu',
                        'cancelled' => 'Dibatalkan',
                    ] as $key => $label)
                        <a href="{{ route('trainer.clients.show', ['member' => $member->id, 'session_status' => $key]) }}"
                           class="px-3.5 py-1.5 rounded-full text-xs font-inter font-bold transition shrink-0 whitespace-nowrap {{ $sessionStatusFilter === $key ? 'bg-[#FF5722] text-white shadow-sm' : 'bg-[#F6F6F7] border border-[#E5E7EB] text-[#565A66] hover:text-[#16151A]' }}">
                            {{ $label }}
                        </a>
                    @endforeach
                </div>
            </div>

            @if ($sessions->isEmpty())
                <div class="p-12 text-center">
                    <p class="font-inter text-sm text-[#565A66]">
                        Tidak ada catatan riwayat sesi latihan dengan status yang dipilih.
                    </p>
                </div>
            @else
                <div class="divide-y divide-[#F1F2F4]">
                    @foreach ($sessions as $session)
                        <div class="p-4 sm:px-6 hover:bg-[#FAFAFA] transition flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div class="flex items-center gap-4 min-w-0">
                                <!-- Compact Date Column -->
                                <div class="w-14 shrink-0 border-r border-[#E5E7EB] pr-3 text-center tabular-nums">
                                    <span class="block text-[10px] font-bold uppercase text-[#565A66]">
                                        {{ $session->session_date->locale('id')->translatedFormat('M') }}
                                    </span>
                                    <span class="font-poppins text-lg font-extrabold text-[#16151A] leading-tight">
                                        {{ $session->session_date->format('d') }}
                                    </span>
                                </div>

                                <div class="min-w-0 space-y-0.5">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="font-poppins text-sm font-bold text-[#16151A]">
                                            {{ $session->session_date->locale('id')->translatedFormat('l, d F Y') }}
                                        </span>
                                        <span class="font-inter text-xs font-semibold text-[#FF5722] tabular-nums">
                                            {{ $session->time_range }}
                                        </span>
                                    </div>
                                    <p class="text-xs font-inter text-[#565A66] truncate">
                                        {{ ($session->quota ?? $session->memberPtQuota)?->ptPackage?->name ?? 'Sesi Private Training' }}
                                        @if ($session->completed_at)
                                            &middot; <span class="text-emerald-600 font-medium">Diselesaikan {{ $session->completed_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</span>
                                        @endif
                                    </p>
                                </div>
                            </div>

                            <span class="shrink-0 self-start sm:self-center inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $session->status->badgeClasses() }}">
                                {{ $session->status->label() }}
                            </span>
                        </div>
                    @endforeach
                </div>

                @if ($sessions->hasPages())
                    <div class="p-4 sm:px-6 border-t border-[#E5E7EB]">
                        {{ $sessions->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>
</x-trainer-layout>
