{{--
|--------------------------------------------------------------------------
| FitCore Athletic - Mobile UI
|--------------------------------------------------------------------------
| ROLE         : PERSONAL TRAINER (PT)
| MODUL        : Dashboard Harian & Permintaan Sesi
| VIEW         : mobile.trainer.dashboard
| LAYOUT       : layouts.mobile-trainer
| TEMA         : Light Theme (Canvas #F6F6F7, Surface #FFFFFF, Primary #FF5722, Text #16151A / #565A66)
|--------------------------------------------------------------------------
--}}

@php
    $pendingCount = $pendingSessionsCount ?? $pendingSessions->count();
    $displayTrainerName = str_starts_with($trainer->name, 'Coach') ? $trainer->name : 'Coach ' . $trainer->name;
    $nowWib = \Carbon\Carbon::now('Asia/Jakarta');
    $currentTimeShort = $nowWib->format('H:i');

    $nextSession = $todaySessions->first(function ($s) use ($currentTimeShort) {
        $statusVal = $s->status?->value ?? (string) $s->status;

        return in_array($statusVal, ['pending', 'confirmed', 'scheduled', 'in_progress'], true)
            && substr((string) $s->end_time, 0, 5) > $currentTimeShort;
    });
@endphp

<x-layouts.mobile-trainer title="Dashboard Pelatih - FitCore Coach" active="dashboard">
    <div class="space-y-5" x-data="{
        showRejectModal: false,
        rejectActionUrl: '',
        memberName: '',
        sessionTime: '',
        openRejectModal(actionUrl, name, time) {
            this.rejectActionUrl = actionUrl;
            this.memberName = name;
            this.sessionTime = time;
            this.showRejectModal = true;
        }
    }">

        <!-- 1. Editorial Header (No Emoji Slop) -->
        <header class="space-y-1">
            <div class="flex items-center justify-between gap-2">
                <p class="text-[11px] font-bold uppercase tracking-wider text-[#565A66]">Selamat Bertugas,</p>
                <div class="flex items-center gap-1.5">
                    <span class="text-[10px] font-bold text-[#16151A] bg-white px-2 py-0.5 rounded-full border border-[#E5E7EB]">
                        Shift {{ $trainer->shift_label }}
                    </span>
                    <span class="text-[10px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full border border-emerald-200">
                        PT Aktif
                    </span>
                </div>
            </div>
            <h1 class="font-poppins font-extrabold text-2xl text-[#16151A] tracking-tight leading-tight">
                {{ $displayTrainerName }}
            </h1>
            <p class="font-inter text-xs text-[#565A66]">
                {{ $nowWib->locale('id')->translatedFormat('l, d F Y') }} &middot; {{ $trainer->shift_hours_text }}
            </p>
        </header>

        <!-- 2. Operational Focus Card (Light Mode + Blaze Orange Accent) -->
        <div class="rounded-2xl bg-white border border-[#E5E7EB] border-t-4 border-t-[#FF5722] shadow-sm p-4 space-y-3.5">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <span class="block text-[10px] font-bold uppercase tracking-wider text-[#565A66]">
                        Sesi Hari Ini
                    </span>
                    <div class="mt-0.5 flex items-baseline gap-1.5 tabular-nums">
                        <span class="font-poppins text-3xl font-extrabold text-[#16151A]">
                            {{ $todaySessionsCount }}
                        </span>
                        <span class="text-xs font-medium text-[#565A66]">terjadwal</span>
                    </div>
                </div>

                <div class="text-right">
                    <span class="block text-[10px] font-bold uppercase tracking-wider text-[#565A66]">
                        Butuh Respon
                    </span>
                    <div class="mt-0.5 font-poppins text-2xl font-extrabold tabular-nums {{ $pendingCount > 0 ? 'text-[#FF5722]' : 'text-[#16151A]' }}">
                        {{ $pendingCount }}
                    </div>
                </div>
            </div>

            <div class="rounded-xl bg-[#F6F6F7] border border-[#E5E7EB] p-3">
                @if ($nextSession)
                    <a href="{{ route('mobile.trainer.sessions.show', $nextSession) }}" class="flex items-center justify-between gap-2 group">
                        <div class="min-w-0">
                            <span class="block text-[10px] font-bold uppercase tracking-wider text-[#FF5722]">
                                Sesi Berikutnya
                            </span>
                            <p class="font-poppins text-xs font-bold text-[#16151A] truncate">
                                {{ $nextSession->member?->name ?? 'Member FitCore' }}
                            </p>
                            <p class="text-[11px] text-[#565A66] tabular-nums">
                                {{ substr($nextSession->start_time, 0, 5) }} - {{ substr($nextSession->end_time, 0, 5) }} WIB
                            </p>
                        </div>
                        <span class="w-8 h-8 rounded-full bg-white border border-[#E5E7EB] group-hover:border-[#FF5722] group-hover:text-[#FF5722] flex items-center justify-center text-[#16151A] transition shrink-0 shadow-sm">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                            </svg>
                        </span>
                    </a>
                @else
                    <div class="flex items-center justify-between gap-2 text-[11px] text-[#565A66]">
                        <span>{{ $todaySessionsCount > 0 ? 'Sesi hari ini selesai.' : 'Tidak ada jadwal tersisa hari ini.' }}</span>
                        <a href="{{ route('mobile.trainer.sessions.index') }}" class="font-bold text-[#FF5722] hover:underline shrink-0">
                            Kalender &rarr;
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <!-- 3. Unified Tabular Metric Strip (Non-Slop) -->
        <div class="rounded-2xl bg-white border border-[#E5E7EB] shadow-sm grid grid-cols-2 divide-x divide-[#E5E7EB] overflow-hidden">
            <a href="{{ route('mobile.trainer.commissions.index') }}" class="p-4 flex flex-col justify-between hover:bg-[#FAFAFA] transition">
                <span class="text-[10px] font-bold uppercase tracking-wider text-[#565A66]">Estimasi Komisi</span>
                <div class="mt-1.5 font-poppins text-base font-extrabold text-[#16151A] truncate tabular-nums">
                    Rp {{ number_format($estimatedCommission, 0, ',', '.') }}
                </div>
                <span class="text-[10px] font-semibold text-[#FF5722] mt-1">Lihat rincian &rarr;</span>
            </a>

            <a href="{{ route('mobile.trainer.clients.index') }}" class="p-4 flex flex-col justify-between hover:bg-[#FAFAFA] transition">
                <span class="text-[10px] font-bold uppercase tracking-wider text-[#565A66]">Sesi Selesai</span>
                <div class="mt-1.5 flex items-baseline gap-1.5 tabular-nums">
                    <span class="font-poppins text-xl font-extrabold text-[#16151A]">{{ $completedSessions ?? 0 }}</span>
                    <span class="text-[10px] font-semibold text-[#565A66]">bulan ini</span>
                </div>
                <span class="text-[10px] font-semibold text-[#565A66] mt-1">{{ $activeMembersCount }} klien &rarr;</span>
            </a>
        </div>

        <!-- 4. Permintaan Booking Masuk -->
        <div class="space-y-3">
            <div class="flex items-center justify-between">
                <h3 class="text-xs font-bold uppercase tracking-wider text-[#16151A] font-poppins">
                    Permintaan Masuk ({{ $pendingCount }})
                </h3>
                @if ($pendingCount > $pendingSessions->count())
                    <a href="{{ route('mobile.trainer.sessions.index', ['m' => 'tasks', 'status' => 'pending']) }}" class="text-xs text-[#FF5722] font-bold hover:underline">
                        Lihat Semua
                    </a>
                @endif
            </div>

            @forelse ($pendingSessions as $pending)
                <div class="p-4 rounded-2xl bg-white border border-[#E5E7EB] border-l-4 border-l-[#FF5722] space-y-3 shadow-sm">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-bold text-[#16151A]">
                            {{ \Carbon\Carbon::parse($pending->session_date)->locale('id')->translatedFormat('l, d M Y') }}
                        </span>
                        <span class="text-[11px] font-bold text-[#FF5722] tabular-nums">
                            {{ substr($pending->start_time, 0, 5) }} - {{ substr($pending->end_time, 0, 5) }} WIB
                        </span>
                    </div>

                    <div class="flex items-center gap-3">
                        @if ($pending->member?->avatar_url)
                            <img src="{{ $pending->member->avatar_url }}" alt="{{ $pending->member->name }}" class="w-10 h-10 rounded-full object-cover shrink-0 border border-[#E5E7EB]">
                        @else
                            <div class="w-10 h-10 rounded-full bg-orange-50 border border-orange-200 text-[#FF5722] flex items-center justify-center font-bold text-xs shrink-0">
                                {{ strtoupper(substr($pending->member->name ?? 'M', 0, 2)) }}
                            </div>
                        @endif
                        <div class="min-w-0 flex-1">
                            <h4 class="text-xs sm:text-sm font-bold text-[#16151A] truncate font-poppins">
                                {{ $pending->member->name ?? 'Member FitCore' }}
                            </h4>
                            <p class="text-[11px] text-[#565A66] truncate">
                                {{ ($pending->quota ?? $pending->memberPtQuota)?->ptPackage?->name ?? 'Paket Sesi PT' }}
                            </p>
                        </div>
                        <a href="{{ route('mobile.trainer.sessions.show', $pending) }}" class="text-[#565A66] hover:text-[#FF5722] p-1" title="Lihat Detail">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    </div>

                    <div class="pt-2 border-t border-[#E5E7EB] flex items-center gap-2">
                        <button type="button"
                                @click="openRejectModal('{{ route('mobile.trainer.sessions.reject', $pending) }}', '{{ addslashes($pending->member->name ?? 'Member') }}', '{{ substr($pending->start_time, 0, 5) }} WIB')"
                                class="flex-1 py-2 rounded-full border border-[#E5E7EB] text-[#565A66] hover:text-rose-600 hover:border-rose-300 hover:bg-rose-50 text-xs font-bold transition cursor-pointer text-center">
                            Tolak
                        </button>

                        <form method="POST" action="{{ route('mobile.trainer.sessions.confirm', $pending) }}" class="flex-1">
                            @csrf
                            <button type="submit"
                                    class="w-full py-2 rounded-full bg-[#FF5722] hover:bg-[#E64A19] text-white text-xs font-bold shadow-sm active:scale-[0.98] transition cursor-pointer">
                                Konfirmasi
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="p-4 bg-white rounded-2xl border border-[#E5E7EB] text-center text-xs text-[#565A66] shadow-sm">
                    <p class="font-semibold text-[#16151A]">Tidak Ada Permintaan Baru</p>
                    <p class="text-[11px] mt-0.5">Semua permintaan booking telah direspon.</p>
                </div>
            @endforelse
        </div>

        <!-- 5. Agenda Sesi Hari Ini -->
        <div class="space-y-3">
            <div class="flex items-center justify-between">
                <h3 class="text-xs font-bold uppercase tracking-wider text-[#16151A] font-poppins">
                    Jadwal Hari Ini ({{ $nowWib->copy()->locale('id')->translatedFormat('d M Y') }})
                </h3>
                <a href="{{ route('mobile.trainer.sessions.index', ['d' => $nowWib->toDateString(), 'v' => 'day', 'm' => 'tasks']) }}" class="text-xs text-[#FF5722] font-bold hover:underline">
                    Lihat Semua
                </a>
            </div>

            <div class="rounded-2xl bg-white border border-[#E5E7EB] divide-y divide-[#F1F2F4] overflow-hidden shadow-sm">
                @forelse ($todaySessions as $session)
                    @php
                        $statusVal = $session->status?->value ?? (string) $session->status;
                        $badgeClasses = match ($statusVal) {
                            'confirmed', 'scheduled' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                            'pending' => 'bg-amber-50 text-amber-700 border-amber-200',
                            'completed', 'done' => 'bg-blue-50 text-blue-700 border-blue-200',
                            default => 'bg-gray-100 text-gray-600 border-gray-200',
                        };
                    @endphp
                    <a href="{{ route('mobile.trainer.sessions.show', $session) }}"
                       class="flex items-center justify-between gap-3 p-4 hover:bg-[#FAFAFA] transition">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-12 shrink-0 border-r border-[#E5E7EB] pr-2.5 tabular-nums">
                                <span class="block text-xs font-bold text-[#16151A]">{{ substr($session->start_time, 0, 5) }}</span>
                                <span class="block text-[10px] text-[#565A66]">{{ substr($session->end_time, 0, 5) }}</span>
                            </div>

                            @if ($session->member?->avatar_url)
                                <img src="{{ $session->member->avatar_url }}" alt="{{ $session->member->name }}" class="w-9 h-9 rounded-full object-cover shrink-0 border border-[#E5E7EB]">
                            @else
                                <div class="w-9 h-9 rounded-full bg-gray-100 text-[#16151A] flex items-center justify-center font-bold text-xs shrink-0 border border-[#E5E7EB]">
                                    {{ strtoupper(substr($session->member->name ?? 'M', 0, 2)) }}
                                </div>
                            @endif

                            <div class="min-w-0">
                                <h4 class="text-xs font-bold text-[#16151A] truncate font-poppins">
                                    {{ $session->member->name ?? 'Member FitCore' }}
                                </h4>
                                <p class="text-[11px] text-[#565A66] truncate">
                                    {{ ($session->quota ?? $session->memberPtQuota)?->ptPackage?->name ?? 'Sesi Pelatihan PT' }}
                                </p>
                            </div>
                        </div>

                        <span class="shrink-0 px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $badgeClasses }}">
                            {{ $session->status?->label() ?? 'Sesi' }}
                        </span>
                    </a>
                @empty
                    <div class="p-5 text-center text-xs text-[#565A66]">
                        <p class="font-semibold text-[#16151A]">Tidak Ada Jadwal Hari Ini</p>
                        <p class="text-[11px] mt-0.5">Belum ada jadwal sesi aktif hari ini.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- 6. Kuota Klien Menipis -->
        @if (isset($lowQuotaClients) && $lowQuotaClients->count() > 0)
            <div class="space-y-3">
                <h3 class="text-xs font-bold uppercase tracking-wider text-rose-700 font-poppins">
                    Kuota Klien Menipis (&le; 2 Sesi)
                </h3>

                <div class="rounded-2xl bg-white border border-rose-200 divide-y divide-rose-100 overflow-hidden shadow-sm">
                    @foreach ($lowQuotaClients as $lq)
                        <div class="p-3.5 flex items-center justify-between gap-3">
                            <a href="{{ route('mobile.trainer.clients.show', $lq->member_id) }}" class="min-w-0 flex-1">
                                <h4 class="text-xs font-bold text-[#16151A] font-poppins truncate">
                                    {{ $lq->member->name ?? 'Member FitCore' }}
                                </h4>
                                <p class="text-[10px] text-[#565A66] truncate mt-0.5">
                                    {{ $lq->ptPackage->name ?? 'Paket PT' }} &middot;
                                    <span class="font-bold text-rose-600">Sisa {{ $lq->remaining_sessions }} sesi</span>
                                </p>
                            </a>

                            @if ($lq->member)
                                <x-whatsapp-contact-button
                                    :user="$lq->member"
                                    label="Ingatkan"
                                    size="xs"
                                    :message="'Halo ' . ($lq->member->name ?? 'Member') . ', kuota sesi latihan PT Anda di FitCore tersisa ' . $lq->remaining_sessions . ' sesi. Yuk perpanjang paket agar latihan tetap konsisten!'"
                                />
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- 7. Modal Konfirmasi Penolakan Sesi -->
        <div x-show="showRejectModal"
             x-cloak
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0">

            <div class="bg-white rounded-2xl max-w-sm w-full p-5 shadow-2xl border border-[#E5E7EB] space-y-4"
                 @click.away="showRejectModal = false">
                <div class="w-12 h-12 rounded-full bg-rose-50 text-rose-600 flex items-center justify-center mx-auto border border-rose-200">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </div>

                <div class="text-center">
                    <h3 class="font-poppins font-extrabold text-base text-[#16151A]">Tolak Permintaan Sesi?</h3>
                    <p class="text-xs text-[#565A66] mt-1 leading-relaxed">
                        Permintaan sesi dari <strong class="text-[#16151A]" x-text="memberName"></strong> pada jam <span x-text="sessionTime"></span> akan dibatalkan dan kuota sesi akan dikembalikan ke member.
                    </p>
                </div>

                <form method="POST" :action="rejectActionUrl" class="space-y-3">
                    @csrf
                    <div>
                        <label for="reject_reason" class="block text-xs font-bold text-[#16151A] mb-1">
                            Alasan Penolakan <span class="text-[#565A66] font-normal">(Opsional)</span>
                        </label>
                        <textarea id="reject_reason" name="reason" rows="2" placeholder="Misal: Sedang berhalangan karena jadwal kompetisi..."
                                  class="w-full p-2.5 rounded-xl border border-[#E5E7EB] bg-[#F6F6F7] text-xs text-[#16151A] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#FF5722]/20 focus:border-[#FF5722]"></textarea>
                    </div>

                    <div class="flex items-center gap-2 pt-1">
                        <button type="button"
                                @click="showRejectModal = false"
                                class="flex-1 py-2.5 rounded-full border border-[#E5E7EB] text-xs font-bold text-[#565A66] hover:bg-gray-50 transition">
                            Batal
                        </button>
                        <button type="submit"
                                class="flex-1 py-2.5 rounded-full bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold font-poppins transition shadow-sm">
                            Ya, Tolak Sesi
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-layouts.mobile-trainer>
