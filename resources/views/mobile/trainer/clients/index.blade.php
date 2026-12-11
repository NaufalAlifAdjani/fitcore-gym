{{--
|--------------------------------------------------------------------------
| FitCore Athletic - Mobile UI
|--------------------------------------------------------------------------
| ROLE         : PERSONAL TRAINER (PT)
| MODUL        : Daftar Klien & Member Bimbingan Mobile
| VIEW         : mobile.trainer.clients.index
| LAYOUT       : layouts.mobile-trainer
| TEMA         : Light Theme (Canvas #F6F6F7, Surface #FFFFFF, Primary #FF5722, Text #16151A / #565A66)
|--------------------------------------------------------------------------
--}}

<x-layouts.mobile-trainer title="Klien Saya - FitCore Coach" active="clients">
    <div class="space-y-4">

        <!-- 1. Editorial Header -->
        <div class="border-b border-[#E5E7EB] pb-3">
            <h1 class="text-xl font-extrabold font-poppins text-[#16151A] tracking-tight">
                Member &amp; Klien Bimbingan
            </h1>
            <p class="text-xs text-[#565A66] font-inter mt-0.5">
                Portofolio klien, sisa kuota aktif, dan riwayat latihan.
            </p>
        </div>

        <!-- 2. Unified Tabular Metric Strip (3 Columns, No Rainbow Icons) -->
        <div class="rounded-2xl bg-white border border-[#E5E7EB] shadow-sm grid grid-cols-3 divide-x divide-[#E5E7EB] overflow-hidden text-center">
            <div class="p-3">
                <span class="block text-[9px] font-bold uppercase tracking-wider text-[#565A66]">Total</span>
                <span class="font-poppins text-xl font-extrabold text-[#16151A] tabular-nums block mt-0.5">
                    {{ $totalClientsCount ?? $clients->total() }}
                </span>
                <span class="text-[10px] text-[#565A66]">Member</span>
            </div>

            <a href="{{ route('mobile.trainer.clients.index', array_merge(request()->query(), ['status' => 'low_quota'])) }}"
               class="p-3 hover:bg-[#FAFAFA] transition {{ ($statusFilter ?? '') === 'low_quota' ? 'bg-orange-50/60' : '' }}">
                <span class="block text-[9px] font-bold uppercase tracking-wider text-[#565A66]">Menipis</span>
                <span class="font-poppins text-xl font-extrabold {{ ($lowQuotaClientsCount ?? 0) > 0 ? 'text-[#FF5722]' : 'text-[#16151A]' }} tabular-nums block mt-0.5">
                    {{ $lowQuotaClientsCount ?? 0 }}
                </span>
                <span class="text-[10px] text-[#565A66]">&le; 2 Sesi</span>
            </a>

            <div class="p-3">
                <span class="block text-[9px] font-bold uppercase tracking-wider text-[#565A66]">Selesai</span>
                <span class="font-poppins text-xl font-extrabold text-[#16151A] tabular-nums block mt-0.5">
                    {{ $completedSessionsMonth ?? 0 }}
                </span>
                <span class="text-[10px] text-[#565A66]">Bulan Ini</span>
            </div>
        </div>

        <!-- 3. Search & Filter Pills -->
        <div class="space-y-2.5">
            <form method="GET" action="{{ route('mobile.trainer.clients.index') }}" class="relative">
                @if (request('status') && request('status') !== 'all')
                    <input type="hidden" name="status" value="{{ request('status') }}">
                @endif
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#565A66]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <input
                    type="text"
                    name="search"
                    value="{{ $search ?? '' }}"
                    placeholder="Cari nama klien, email, atau ID member..."
                    class="w-full pl-10 pr-8 py-2 rounded-full bg-white border border-[#E5E7EB] text-xs text-[#16151A] placeholder-[#565A66] focus:outline-none focus:border-[#FF5722] focus:ring-2 focus:ring-[#FF5722]/20 shadow-sm font-inter"
                >
                @if (!empty($search))
                    <a href="{{ route('mobile.trainer.clients.index', array_merge(request()->except('search'))) }}"
                       class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-[#565A66] hover:text-[#FF5722] text-sm font-bold"
                       aria-label="Hapus pencarian">
                        &times;
                    </a>
                @endif
            </form>

            <div class="flex items-center gap-1.5 overflow-x-auto no-scrollbar py-0.5">
                @foreach ([
                    'all' => 'Semua',
                    'active_quota' => 'Kuota Aktif',
                    'low_quota' => 'Menipis (≤ 2)',
                    'empty_quota' => 'Habis / Expired',
                ] as $key => $label)
                    <a href="{{ route('mobile.trainer.clients.index', array_merge(request()->except('status'), ['status' => $key])) }}"
                       class="inline-flex items-center px-3.5 py-1.5 rounded-full text-xs font-bold transition shrink-0 whitespace-nowrap {{ ($statusFilter ?? 'all') === $key ? 'bg-[#FF5722] text-white shadow-sm' : 'bg-white border border-[#E5E7EB] text-[#565A66] hover:text-[#16151A]' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </div>

        <!-- 4. Client List -->
        <x-skeleton.results-zone type="mobile-list" :rows="3">
        <div class="space-y-3">
            @forelse ($clients as $client)
                @php
                    $todayJakarta = \Carbon\Carbon::today('Asia/Jakarta');
                    $activeQuotas = $client->ptQuotas->filter(function ($q) use ($todayJakarta) {
                        return $q->status === 'active' && $q->end_date >= $todayJakarta;
                    });
                    $primaryQuota = $activeQuotas->first() ?? $client->ptQuotas->first();
                    $remainingSessions = (int) $activeQuotas->sum('remaining_sessions');
                    $totalSessions = (int) ($activeQuotas->isNotEmpty()
                        ? $activeQuotas->sum('total_sessions')
                        : ($primaryQuota->total_sessions ?? 0));
                    $percentage = $totalSessions > 0 ? min(100, max(0, round(($remainingSessions / $totalSessions) * 100))) : 0;
                    $memberCode = $client->memberProfile->member_code ?? ('MEM-' . str_pad((string) $client->id, 5, '0', STR_PAD_LEFT));
                    $lastSession = $client->memberSessions->first();
                @endphp

                <div class="p-4 rounded-2xl bg-white border border-[#E5E7EB] space-y-3 shadow-sm">
                    <!-- Row 1: Identity & Quota Badge -->
                    <div class="flex items-start justify-between gap-2.5">
                        <div class="flex items-center gap-3 min-w-0">
                            @if ($client->avatar_url)
                                <img src="{{ $client->avatar_url }}" alt="{{ $client->name }}" class="w-10 h-10 rounded-full object-cover border border-[#E5E7EB] shrink-0">
                            @else
                                <div class="w-10 h-10 rounded-full bg-orange-50 border border-orange-200 text-[#FF5722] flex items-center justify-center font-bold text-xs shrink-0">
                                    {{ strtoupper(substr($client->name ?? 'M', 0, 2)) }}
                                </div>
                            @endif

                            <div class="min-w-0">
                                <h4 class="text-sm font-bold text-[#16151A] truncate font-poppins">
                                    {{ $client->name }}
                                </h4>
                                <p class="text-[11px] text-[#565A66] truncate">
                                    {{ $memberCode }} &middot; {{ $primaryQuota?->ptPackage?->name ?? 'Tanpa Paket Aktif' }}
                                </p>
                            </div>
                        </div>

                        @if ($remainingSessions > 2)
                            <span class="shrink-0 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 tabular-nums">
                                Sisa {{ $remainingSessions }}
                            </span>
                        @elseif ($remainingSessions > 0)
                            <span class="shrink-0 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200 tabular-nums">
                                Sisa {{ $remainingSessions }}
                            </span>
                        @else
                            <span class="shrink-0 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-gray-100 text-[#565A66] border border-[#E5E7EB]">
                                Habis
                            </span>
                        @endif
                    </div>

                    <!-- Row 2: Hairline Quota Progress -->
                    <div class="space-y-1.5">
                        <div class="h-1.5 w-full bg-gray-100 rounded-full overflow-hidden">
                            <div class="h-full bg-[#FF5722] rounded-full transition-all duration-300" style="width: {{ $percentage }}%"></div>
                        </div>
                        <div class="flex items-center justify-between text-[11px] text-[#565A66] tabular-nums">
                            <span>Kuota: <strong class="text-[#16151A]">{{ $remainingSessions }}</strong> / {{ $totalSessions }} sesi</span>
                            <span>
                                @if ($lastSession)
                                    Terakhir: {{ \Carbon\Carbon::parse($lastSession->session_date)->locale('id')->translatedFormat('d M Y') }}
                                @else
                                    Belum ada sesi
                                @endif
                            </span>
                        </div>
                    </div>

                    <!-- Row 3: Actions -->
                    <div class="pt-2 border-t border-[#F1F2F4] flex items-center justify-between gap-2">
                        <a href="{{ route('mobile.trainer.clients.show', $client) }}"
                           class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-white border border-[#E5E7EB] hover:border-[#FF5722] hover:text-[#FF5722] text-[#16151A] text-xs font-bold transition">
                            <span>Lihat Riwayat</span>
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>

                        <x-whatsapp-contact-button
                            :user="$client"
                            label="Hubungi"
                            size="xs"
                            :message="'Halo ' . $client->name . ', saya Coach ' . $trainer->name . ' dari FitCore Gym'"
                        />
                    </div>
                </div>
            @empty
                <div class="p-8 rounded-2xl bg-white border border-dashed border-[#E5E7EB] text-center space-y-1 shadow-sm">
                    <p class="text-xs font-bold text-[#16151A]">Belum Ada Klien</p>
                    <p class="text-[11px] text-[#565A66] max-w-xs mx-auto">
                        @if (!empty($search) || ($statusFilter ?? 'all') !== 'all')
                            Tidak ada klien yang cocok dengan filter atau kata kunci pencarian Anda.
                        @else
                            Anda belum memiliki member yang pernah memesan sesi latihan bimbingan.
                        @endif
                    </p>
                </div>
            @endforelse

            @if ($clients->hasPages())
                <div class="pt-2">
                    {{ $clients->links() }}
                </div>
            @endif
        </div>
        </x-skeleton.results-zone>

    </div>
</x-layouts.mobile-trainer>
