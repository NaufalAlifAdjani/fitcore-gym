<x-trainer-layout>
    @php
        $trainerName = $trainerProfile?->user?->name ?? $trainer->name;
        $displayTrainerName = str_starts_with($trainerName, 'Coach') ? $trainerName : 'Coach ' . $trainerName;
        $pendingCount = $pendingSessionsCount ?? $pendingSessions->count();
        $nowWib = \Carbon\Carbon::now('Asia/Jakarta');
        $currentTimeShort = $nowWib->format('H:i');

        $nextSession = $todaySessions->first(function ($s) use ($currentTimeShort) {
            $statusVal = $s->status?->value ?? (string) $s->status;

            return in_array($statusVal, ['pending', 'confirmed', 'scheduled', 'in_progress'], true)
                && substr((string) $s->end_time, 0, 5) > $currentTimeShort;
        });
    @endphp

    <div class="space-y-6">
        <!-- 1. Editorial Athletic Header -->
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between border-b border-[#E5E7EB] pb-5">
            <div class="space-y-1.5">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider bg-[#FF5722]/10 text-[#FF5722] border border-[#FF5722]/20">
                        Shift {{ $trainer->shift_label }}
                    </span>
                    <span class="font-inter text-xs font-medium text-[#565A66]">
                        {{ $trainer->shift_hours_text }} &middot; {{ $nowWib->locale('id')->translatedFormat('l, d F Y') }}
                    </span>
                </div>
                <h1 class="font-poppins text-2xl sm:text-3xl font-extrabold text-[#16151A] tracking-tight">
                    {{ $displayTrainerName }}
                </h1>
            </div>

            <div class="flex items-center gap-2.5 shrink-0">
                <a href="{{ route('trainer.sessions.index', ['d' => $nowWib->toDateString(), 'v' => 'day']) }}"
                   class="inline-flex items-center gap-2 rounded-full bg-[#FF5722] hover:bg-[#E64A19] px-5 py-2.5 font-inter text-xs font-bold text-white shadow-sm transition">
                    <span>Jadwal Hari Ini</span>
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            </div>
        </div>

        <!-- 2. Asymmetric Operational Anchor + Unified Tabular Metrics Strip -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
            <!-- Primary Anchor: Light Editorial Focus Card (Sesi Hari Ini & Agenda Berikutnya) -->
            <div class="lg:col-span-5 rounded-2xl bg-white border border-[#E5E7EB] border-t-4 border-t-[#FF5722] shadow-sm p-6 flex flex-col justify-between">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-[#565A66] font-inter">
                            Sesi Hari Ini
                        </span>
                        <div class="mt-1 flex items-baseline gap-2 tabular-nums">
                            <span class="font-poppins text-4xl font-extrabold tracking-tight text-[#16151A]">
                                {{ $todaySessionsCount }}
                            </span>
                            <span class="font-inter text-xs font-semibold text-[#565A66]">
                                Sesi Terjadwal
                            </span>
                        </div>
                    </div>

                    @if ($pendingCount > 0)
                        <a href="{{ route('trainer.sessions.index', ['m' => 'tasks', 'status' => 'pending']) }}"
                           class="inline-flex items-center gap-1.5 rounded-full bg-orange-50 text-[#FF5722] border border-orange-200 px-3 py-1 text-[11px] font-bold hover:bg-[#FF5722] hover:text-white transition">
                            <span>{{ $pendingCount }} Butuh Respon</span>
                        </a>
                    @endif
                </div>

                <div class="mt-5 rounded-xl bg-[#F6F6F7] border border-[#E5E7EB] p-4">
                    @if ($nextSession)
                        <div class="flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <span class="block text-[10px] font-bold uppercase tracking-wider text-[#FF5722]">
                                    Agenda Berikutnya
                                </span>
                                <p class="font-poppins text-sm font-bold text-[#16151A] truncate mt-0.5">
                                    {{ $nextSession->member?->name ?? 'Member FitCore' }}
                                </p>
                                <p class="font-inter text-xs text-[#565A66] tabular-nums mt-0.5">
                                    {{ substr($nextSession->start_time, 0, 5) }} - {{ substr($nextSession->end_time, 0, 5) }} WIB &middot; {{ $nextSession->status?->label() }}
                                </p>
                            </div>
                            <a href="{{ route('trainer.sessions.index', ['d' => $nowWib->toDateString(), 'v' => 'day']) }}"
                               class="shrink-0 w-9 h-9 rounded-full bg-white border border-[#E5E7EB] hover:border-[#FF5722] hover:text-[#FF5722] flex items-center justify-center text-[#16151A] transition shadow-sm"
                               aria-label="Lihat sesi terdekat">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                </svg>
                            </a>
                        </div>
                    @else
                        <div class="flex items-center justify-between gap-3">
                            <p class="font-inter text-xs text-[#565A66]">
                                {{ $todaySessionsCount > 0 ? 'Seluruh jadwal sesi hari ini telah melewati jam latihan.' : 'Belum ada sesi terjadwal untuk hari ini.' }}
                            </p>
                            <a href="{{ route('trainer.sessions.index') }}" class="shrink-0 text-xs font-bold text-[#FF5722] hover:underline whitespace-nowrap">
                                Kalender &rarr;
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Secondary: Unified Hairline Tabular Metrics (Non-Slop) -->
            <div class="lg:col-span-7 rounded-2xl bg-white border border-[#E5E7EB] shadow-sm grid grid-cols-1 sm:grid-cols-2 divide-y sm:divide-y-0 divide-[#E5E7EB] overflow-hidden">
                <!-- Cell 1: Estimasi Komisi -->
                <a href="{{ route('trainer.commissions.index') }}"
                   class="p-5 sm:p-6 flex flex-col justify-between hover:bg-[#FAFAFA] transition sm:border-r sm:border-b border-[#E5E7EB] group">
                    <div class="flex items-center justify-between gap-2">
                        <h3 class="font-inter text-xs font-bold uppercase tracking-wider text-[#565A66]">
                            Estimasi Komisi
                        </h3>
                        <span class="text-[11px] font-semibold text-[#565A66]">{{ $currentMonthLabel }}</span>
                    </div>
                    <div class="mt-3">
                        <div class="font-poppins text-2xl sm:text-3xl font-extrabold text-[#16151A] tracking-tight tabular-nums group-hover:text-[#FF5722] transition-colors">
                            Rp {{ number_format($estimatedCommission, 0, ',', '.') }}
                        </div>
                        <p class="mt-1 font-inter text-xs text-[#565A66] tabular-nums">
                            Tarif Rp {{ number_format($commissionRate, 0, ',', '.') }} / sesi &rarr;
                        </p>
                    </div>
                </a>

                <!-- Cell 2: Total Sesi Selesai -->
                <div class="p-5 sm:p-6 flex flex-col justify-between sm:border-b border-[#E5E7EB]">
                    <div class="flex items-center justify-between gap-2">
                        <h3 class="font-inter text-xs font-bold uppercase tracking-wider text-[#565A66]">
                            Total Sesi Selesai
                        </h3>
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700">
                            Bulan Ini
                        </span>
                    </div>
                    <div class="mt-3">
                        <div class="flex items-baseline gap-1.5 tabular-nums">
                            <span class="font-poppins text-3xl font-extrabold text-[#16151A] tracking-tight">
                                {{ $completedSessions }}
                            </span>
                            <span class="font-inter text-xs font-semibold text-[#565A66]">
                                Sesi
                            </span>
                        </div>
                        <p class="mt-1 font-inter text-xs text-[#565A66] tabular-nums">
                            Akumulasi keseluruhan: {{ $totalCompletedSessions }} sesi
                        </p>
                    </div>
                </div>

                <!-- Cell 3: Total Member Aktif -->
                <a href="{{ route('trainer.clients.index') }}"
                   class="p-5 sm:p-6 flex flex-col justify-between hover:bg-[#FAFAFA] transition sm:border-r border-[#E5E7EB] group">
                    <div class="flex items-center justify-between gap-2">
                        <h3 class="font-inter text-xs font-bold uppercase tracking-wider text-[#565A66]">
                            Total Member Aktif
                        </h3>
                    </div>
                    <div class="mt-3">
                        <div class="flex items-baseline gap-1.5 tabular-nums">
                            <span class="font-poppins text-3xl font-extrabold text-[#16151A] tracking-tight group-hover:text-[#FF5722] transition-colors">
                                {{ $activeMembersCount }}
                            </span>
                            <span class="font-inter text-xs font-semibold text-[#565A66]">
                                Member
                            </span>
                        </div>
                        <p class="mt-1 font-inter text-xs text-[#565A66]">
                            Kelola daftar klien &rarr;
                        </p>
                    </div>
                </a>

                <!-- Cell 4: Antrean Konfirmasi -->
                <a href="{{ route('trainer.sessions.index', ['m' => 'tasks', 'status' => 'pending']) }}"
                   class="p-5 sm:p-6 flex flex-col justify-between hover:bg-[#FAFAFA] transition group">
                    <div class="flex items-center justify-between gap-2">
                        <h3 class="font-inter text-xs font-bold uppercase tracking-wider text-[#565A66]">
                            Antrean Konfirmasi
                        </h3>
                        @if ($pendingCount > 0)
                            <span class="h-2 w-2 rounded-full bg-[#FF5722]"></span>
                        @endif
                    </div>
                    <div class="mt-3">
                        <div class="flex items-baseline gap-1.5 tabular-nums">
                            <span class="font-poppins text-3xl font-extrabold {{ $pendingCount > 0 ? 'text-[#FF5722]' : 'text-[#16151A]' }} tracking-tight">
                                {{ $pendingCount }}
                            </span>
                            <span class="font-inter text-xs font-semibold text-[#565A66]">
                                Menunggu
                            </span>
                        </div>
                        <p class="mt-1 font-inter text-xs text-[#565A66]">
                            Tinjau di daftar sesi &rarr;
                        </p>
                    </div>
                </a>
            </div>
        </div>

        <!-- 3. Main Operational Sections (2-Column Grid) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <!-- Left Column: Jadwal Sesi Hari Ini (lg:col-span-7) -->
            <div class="lg:col-span-7 rounded-2xl bg-white border border-[#E5E7EB] shadow-sm overflow-hidden">
                <div class="flex items-center justify-between px-6 py-4 border-b border-[#E5E7EB]">
                    <div>
                        <h2 class="font-poppins text-base font-bold text-[#16151A]">
                            Jadwal Sesi Hari Ini
                        </h2>
                    </div>
                    <a href="{{ route('trainer.sessions.index', ['d' => $nowWib->toDateString(), 'v' => 'day']) }}"
                       class="inline-flex items-center gap-1 font-inter text-xs font-bold text-[#FF5722] hover:text-[#E64A19] transition">
                        <span>Buka Kalender</span>
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>

                <div class="divide-y divide-[#F1F2F4]">
                    @forelse ($todaySessions as $session)
                        @php
                            $member = $session->member;
                            $memberName = $member?->name ?? 'Member FitCore';
                            $memberCode = $member?->memberProfile?->member_code ?? ('MC-' . str_pad((string) $session->member_id, 4, '0', STR_PAD_LEFT));
                            $packageName = ($session->quota ?? $session->memberPtQuota)?->ptPackage?->name ?? 'Paket PT';

                            $parts = explode(' ', trim($memberName));
                            $initials = count($parts) >= 2
                                ? strtoupper(substr($parts[0], 0, 1) . substr($parts[1], 0, 1))
                                : strtoupper(substr($memberName, 0, 2));

                            $startTimeFormatted = substr($session->start_time, 0, 5);
                            $endTimeFormatted = substr($session->end_time, 0, 5);

                            $statusVal = $session->status?->value ?? (string) $session->status;
                            $badgeClass = match ($statusVal) {
                                'completed', 'done' => 'bg-blue-50 text-blue-700 border-blue-200',
                                'in_progress' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                                'confirmed', 'scheduled' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                'pending' => 'bg-amber-50 text-amber-700 border-amber-200',
                                default => 'bg-gray-100 text-gray-600 border-gray-200',
                            };
                            $statusLabel = match ($statusVal) {
                                'completed', 'done' => 'Selesai',
                                'in_progress' => 'Berlangsung',
                                'confirmed', 'scheduled' => 'Terkonfirmasi',
                                'pending' => 'Menunggu',
                                default => ucfirst((string) $session->status),
                            };
                        @endphp

                        <div class="flex items-center justify-between gap-4 px-6 py-4 hover:bg-[#FAFAFA] transition">
                            <div class="flex items-center gap-4 min-w-0">
                                <!-- Time Rail -->
                                <div class="shrink-0 w-16 border-r border-[#E5E7EB] pr-3 tabular-nums">
                                    <span class="block font-poppins font-bold text-sm text-[#16151A] leading-tight">
                                        {{ $startTimeFormatted }}
                                    </span>
                                    <span class="block font-inter text-[11px] text-[#565A66]">
                                        {{ $endTimeFormatted }}
                                    </span>
                                </div>

                                <!-- Member Info -->
                                <div class="flex items-center gap-3 min-w-0">
                                    @if ($member?->avatar_url)
                                        <img src="{{ $member->avatar_url }}" alt="{{ $memberName }}" class="h-10 w-10 shrink-0 rounded-full object-cover border border-[#E5E7EB]">
                                    @else
                                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-orange-50 border border-orange-200 text-[#FF5722] font-poppins text-xs font-bold">
                                            {{ $initials }}
                                        </div>
                                    @endif

                                    <div class="min-w-0">
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <a href="{{ route('trainer.clients.show', $session->member_id) }}"
                                               class="font-poppins font-bold text-sm text-[#16151A] hover:text-[#FF5722] truncate transition">
                                                {{ $memberName }}
                                            </a>
                                            <span class="font-inter text-[11px] font-medium text-[#565A66] shrink-0">
                                                #{{ $memberCode }}
                                            </span>
                                        </div>
                                        <p class="font-inter text-xs text-[#565A66] truncate mt-0.5">
                                            {{ $packageName }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <span class="shrink-0 inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold border {{ $badgeClass }}">
                                {{ $statusLabel }}
                            </span>
                        </div>
                    @empty
                        <div class="px-6 py-12 text-center">
                            <p class="font-poppins font-bold text-sm text-[#16151A]">
                                Tidak Ada Sesi Hari Ini
                            </p>
                            <p class="font-inter text-xs text-[#565A66] mt-1">
                                Belum ada sesi latihan yang terjadwal untuk hari ini.
                            </p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Right Column: Permintaan Booking & Peringatan Kuota (lg:col-span-5) -->
            <div class="lg:col-span-5 space-y-6">
                <!-- 1. Permintaan Booking Baru -->
                <div class="rounded-2xl bg-white border border-[#E5E7EB] shadow-sm overflow-hidden">
                    <div class="flex items-center justify-between px-6 py-4 border-b border-[#E5E7EB]">
                        <div class="flex items-center gap-2">
                            <h2 class="font-poppins text-base font-bold text-[#16151A]">
                                Permintaan Booking
                            </h2>
                            @if ($pendingCount > 0)
                                <span class="inline-flex items-center justify-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#FF5722] text-white tabular-nums">
                                    {{ $pendingCount }}
                                </span>
                            @endif
                        </div>
                        @if ($pendingCount > $pendingSessions->count())
                            <a href="{{ route('trainer.sessions.index', ['m' => 'tasks', 'status' => 'pending']) }}"
                               class="text-xs font-bold text-[#FF5722] hover:underline">
                                Lihat Semua
                            </a>
                        @endif
                    </div>

                    <div class="p-4 space-y-3">
                        @forelse ($pendingSessions as $pending)
                            @php
                                $pMember = $pending->member;
                                $pMemberName = $pMember?->name ?? 'Member FitCore';
                                $pPackageName = ($pending->quota ?? $pending->memberPtQuota)?->ptPackage?->name ?? 'Paket PT';
                                $pDateFormatted = \Carbon\Carbon::parse($pending->session_date)->locale('id')->translatedFormat('l, d M Y');
                                $pTimeFormatted = substr($pending->start_time, 0, 5) . ' - ' . substr($pending->end_time, 0, 5) . ' WIB';
                            @endphp

                            <div class="p-4 rounded-xl border border-[#E5E7EB] border-l-4 border-l-[#FF5722] bg-[#FAFAFA] space-y-3">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="min-w-0">
                                        <h4 class="font-poppins font-bold text-sm text-[#16151A] truncate">
                                            {{ $pMemberName }}
                                        </h4>
                                        <p class="font-inter text-xs text-[#565A66] truncate mt-0.5">
                                            {{ $pPackageName }}
                                        </p>
                                    </div>
                                    <span class="shrink-0 inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                        Menunggu
                                    </span>
                                </div>

                                <div class="text-xs font-inter font-semibold text-[#16151A] tabular-nums">
                                    {{ $pDateFormatted }} &middot; <span class="text-[#FF5722]">{{ $pTimeFormatted }}</span>
                                </div>

                                <div class="flex items-center gap-2 pt-1">
                                    <form action="{{ route('trainer.sessions.reject', $pending) }}" method="POST"
                                          class="flex-1"
                                          onsubmit="return confirm('Apakah Anda yakin ingin menolak sesi ini? Kuota akan dikembalikan ke member.')">
                                        @csrf
                                        <button type="submit"
                                                class="w-full py-2 px-3 rounded-full bg-white hover:bg-rose-50 hover:text-rose-600 hover:border-rose-200 text-[#565A66] border border-[#E5E7EB] font-inter text-xs font-bold transition cursor-pointer">
                                            Tolak
                                        </button>
                                    </form>

                                    <form action="{{ route('trainer.sessions.confirm', $pending) }}" method="POST"
                                          class="flex-1">
                                        @csrf
                                        <button type="submit"
                                                class="w-full py-2 px-3 rounded-full bg-[#FF5722] hover:bg-[#E64A19] text-white font-inter text-xs font-bold shadow-sm transition cursor-pointer">
                                            Terima
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="py-6 text-center">
                                <p class="font-inter text-xs font-medium text-[#565A66]">
                                    Tidak ada permintaan booking yang menunggu konfirmasi.
                                </p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- 2. Peringatan Sisa Kuota Klien -->
                <div class="rounded-2xl bg-white border border-[#E5E7EB] shadow-sm overflow-hidden">
                    <div class="flex items-center justify-between px-6 py-4 border-b border-[#E5E7EB]">
                        <h2 class="font-poppins text-base font-bold text-[#16151A]">
                            Peringatan Sisa Kuota
                        </h2>
                        <span class="text-[11px] font-semibold text-[#565A66]">&le; 2 Sesi</span>
                    </div>

                    <div class="divide-y divide-[#F1F2F4]">
                        @forelse ($lowQuotaClients as $quota)
                            @php
                                $qMember = $quota->member;
                                $qMemberName = $qMember?->name ?? 'Member FitCore';
                                $qMemberCode = $qMember?->memberProfile?->member_code ?? ('MC-' . str_pad((string) $quota->member_id, 4, '0', STR_PAD_LEFT));
                                $qPackageName = $quota->ptPackage?->name ?? 'Paket PT';
                                $percentUsed = $quota->total_sessions > 0 ? min(100, round(($quota->used_sessions / $quota->total_sessions) * 100)) : 100;
                            @endphp

                            <a href="{{ route('trainer.clients.show', $quota->member_id) }}"
                               class="block px-6 py-4 hover:bg-[#FAFAFA] transition space-y-2 group">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="min-w-0">
                                        <h4 class="font-poppins font-bold text-sm text-[#16151A] group-hover:text-[#FF5722] truncate transition">
                                            {{ $qMemberName }}
                                        </h4>
                                        <span class="font-inter text-[11px] text-[#565A66]">
                                            #{{ $qMemberCode }} &middot; {{ $qPackageName }}
                                        </span>
                                    </div>
                                    <span class="shrink-0 inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold tabular-nums {{ $quota->remaining_sessions <= 1 ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                                        Sisa {{ $quota->remaining_sessions }} Sesi
                                    </span>
                                </div>

                                <div class="w-full bg-gray-100 rounded-full h-1.5 overflow-hidden">
                                    <div class="bg-[#FF5722] h-1.5 rounded-full" style="width: {{ $percentUsed }}%"></div>
                                </div>

                                <div class="flex justify-between items-center text-[11px] font-inter text-[#565A66] tabular-nums">
                                    <span>Terpakai: {{ $quota->used_sessions }}</span>
                                    <span>Total: {{ $quota->total_sessions }} sesi</span>
                                </div>
                            </a>
                        @empty
                            <div class="px-6 py-6 text-center">
                                <p class="font-inter text-xs text-[#565A66]">
                                    Semua klien bimbingan memiliki sisa kuota yang mencukupi.
                                </p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-trainer-layout>
