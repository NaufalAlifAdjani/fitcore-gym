<x-trainer-layout title="Klien Saya - FitCore PT Portal">
    <div class="space-y-6">
        <!-- 1. Editorial Header -->
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between border-b border-[#E5E7EB] pb-4">
            <div>
                <h1 class="font-poppins text-2xl sm:text-3xl font-extrabold text-[#16151A] tracking-tight">
                    Klien Bimbingan Saya
                </h1>
                <p class="mt-1 font-inter text-xs sm:text-sm text-[#565A66]">
                    Pantau portofolio member, sisa kuota aktif, dan riwayat sesi latihan.
                </p>
            </div>
        </div>

        <!-- 2. Unified Tabular Metrics Strip (No Rainbow Icon Boxes) -->
        <div class="rounded-2xl bg-white border border-[#E5E7EB] shadow-sm grid grid-cols-1 sm:grid-cols-3 divide-y sm:divide-y-0 sm:divide-x divide-[#E5E7EB] overflow-hidden">
            <div class="p-5 flex flex-col justify-between">
                <span class="font-inter text-[11px] font-bold uppercase tracking-wider text-[#565A66]">
                    Total Klien
                </span>
                <div class="mt-2 flex items-baseline gap-1.5 tabular-nums">
                    <span class="font-poppins text-3xl font-extrabold text-[#16151A] tracking-tight">
                        {{ $totalClientsCount }}
                    </span>
                    <span class="font-inter text-xs font-semibold text-[#565A66]">member</span>
                </div>
            </div>

            <a href="{{ route('trainer.clients.index', array_merge(request()->query(), ['status' => 'low_quota'])) }}"
               class="p-5 flex flex-col justify-between hover:bg-[#FAFAFA] transition group"
               title="Filter klien yang sisa kuotanya menipis (≤ 2 sesi) atau habis">
                <div class="flex items-center justify-between gap-2">
                    <span class="font-inter text-[11px] font-bold uppercase tracking-wider text-[#565A66]">
                        Perlu Perpanjangan
                    </span>
                    <span class="font-inter text-[11px] font-semibold text-[#FF5722] group-hover:underline">
                        Filter &rarr;
                    </span>
                </div>
                <div class="mt-2 flex items-baseline gap-1.5 tabular-nums">
                    <span class="font-poppins text-3xl font-extrabold {{ $lowQuotaClientsCount > 0 ? 'text-[#FF5722]' : 'text-[#16151A]' }} tracking-tight">
                        {{ $lowQuotaClientsCount }}
                    </span>
                    <span class="font-inter text-xs font-semibold text-[#565A66]">member (&le; 2 sesi / habis)</span>
                </div>
            </a>

            <div class="p-5 flex flex-col justify-between">
                <span class="font-inter text-[11px] font-bold uppercase tracking-wider text-[#565A66]">
                    Sesi Selesai Bulan Ini
                </span>
                <div class="mt-2 flex items-baseline gap-1.5 tabular-nums">
                    <span class="font-poppins text-3xl font-extrabold text-[#16151A] tracking-tight">
                        {{ $completedSessionsMonth }}
                    </span>
                    <span class="font-inter text-xs font-semibold text-[#565A66]">sesi terlaksana</span>
                </div>
            </div>
        </div>

        <!-- 3. Filter & Search Toolbar -->
        <div class="rounded-2xl bg-white p-4 border border-[#E5E7EB] shadow-sm">
            <form method="GET" action="{{ route('trainer.clients.index') }}" class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                <div class="relative flex-1">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#565A66]">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input
                        type="text"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Cari nama, email, nomor HP, atau ID member..."
                        class="w-full pl-10 pr-4 py-2 rounded-full border border-[#E5E7EB] bg-[#F6F6F7] text-xs sm:text-sm font-inter text-[#16151A] placeholder-[#565A66] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#FF5722]/20 focus:border-[#FF5722] transition"
                    >
                </div>

                <div class="flex items-center gap-1.5 overflow-x-auto pb-1 lg:pb-0">
                    @foreach ([
                        'all' => 'Semua Klien',
                        'active_quota' => 'Kuota Aktif',
                        'low_quota' => 'Perlu Perpanjangan',
                        'empty_quota' => 'Kuota Habis',
                    ] as $key => $label)
                        <a href="{{ route('trainer.clients.index', array_merge(request()->query(), ['status' => $key])) }}"
                           class="px-3.5 py-2 rounded-full text-xs font-inter font-bold transition shrink-0 whitespace-nowrap {{ $statusFilter === $key ? 'bg-[#FF5722] text-white shadow-sm' : 'bg-[#F6F6F7] text-[#565A66] hover:text-[#16151A] border border-[#E5E7EB]' }}">
                            {{ $label }}
                        </a>
                    @endforeach

                    @if ($search !== '' || $statusFilter !== 'all')
                        <a href="{{ route('trainer.clients.index') }}"
                           class="px-3 py-2 rounded-full text-xs font-inter font-semibold text-[#565A66] hover:text-[#FF5722] transition shrink-0">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- 4. Client List / Cards (Clean Structured Table-Like Rows) -->
        <x-skeleton.results-zone type="table" :rows="5" :cols="4" :show-header="false">
        @if ($clients->isEmpty())
            <div class="rounded-2xl bg-white border border-dashed border-[#E5E7EB] p-12 text-center shadow-sm">
                <h3 class="font-poppins text-base font-bold text-[#16151A]">
                    Tidak Ada Klien Ditemukan
                </h3>
                <p class="font-inter text-xs sm:text-sm text-[#565A66] max-w-md mx-auto mt-1">
                    @if ($search !== '' || $statusFilter !== 'all')
                        Tidak ada data klien yang cocok dengan filter atau kata kunci pencarian Anda.
                    @else
                        Belum ada member yang melakukan booking sesi latihan bersama Anda.
                    @endif
                </p>
                @if ($search !== '' || $statusFilter !== 'all')
                    <div class="mt-4">
                        <a href="{{ route('trainer.clients.index') }}" class="inline-flex items-center px-4 py-2 rounded-full border border-[#E5E7EB] bg-[#F6F6F7] text-xs font-bold text-[#16151A] hover:border-[#FF5722] hover:text-[#FF5722] transition">
                            Reset Pencarian
                        </a>
                    </div>
                @endif
            </div>
        @else
            <div class="rounded-2xl bg-white border border-[#E5E7EB] shadow-sm divide-y divide-[#F1F2F4] overflow-hidden">
                @foreach ($clients as $client)
                    @php
                        $todayJakarta = \Carbon\Carbon::today('Asia/Jakarta');
                        $activeQuotas = $client->ptQuotas->filter(function ($q) use ($todayJakarta) {
                            return $q->status === 'active' && $q->end_date >= $todayJakarta;
                        });
                        $remainingQuotaSum = (int) $activeQuotas->sum('remaining_sessions');
                        $totalPurchasedSessions = (int) ($activeQuotas->isNotEmpty()
                            ? $activeQuotas->sum('total_sessions')
                            : $client->ptQuotas->sum('total_sessions'));
                        $completedSessionsTogether = $client->memberSessions->whereIn('status', [\App\Enums\PtSessionStatus::Completed, \App\Enums\PtSessionStatus::Done])->count();
                        $lastSession = $client->memberSessions->first();
                        $memberCode = $client->memberProfile?->member_code ?? ('MBR-' . str_pad((string) $client->id, 4, '0', STR_PAD_LEFT));
                    @endphp

                    <div class="p-4 sm:px-6 sm:py-5 hover:bg-[#FAFAFA] transition flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                        <!-- Identity -->
                        <div class="flex items-center gap-3.5 min-w-0 lg:w-1/3">
                            @if ($client->avatar_url)
                                <img src="{{ $client->avatar_url }}" alt="{{ $client->name }}" class="h-11 w-11 rounded-full object-cover border border-[#E5E7EB] shrink-0">
                            @else
                                <div class="h-11 w-11 rounded-full bg-orange-50 border border-orange-200 text-[#FF5722] font-poppins font-bold flex items-center justify-center text-sm shrink-0">
                                    {{ strtoupper(substr($client->name, 0, 2)) }}
                                </div>
                            @endif

                            <div class="min-w-0">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <a href="{{ route('trainer.clients.show', $client->id) }}"
                                       class="font-poppins text-sm font-bold text-[#16151A] hover:text-[#FF5722] truncate transition">
                                        {{ $client->name }}
                                    </a>
                                    <span class="font-inter text-[11px] font-semibold text-[#565A66]">
                                        {{ $memberCode }}
                                    </span>
                                </div>
                                <p class="font-inter text-xs text-[#565A66] truncate mt-0.5">
                                    {{ $client->email }}
                                    @if ($lastSession)
                                        &middot; Terakhir: {{ \Carbon\Carbon::parse($lastSession->session_date)->locale('id')->translatedFormat('d M Y') }}
                                    @endif
                                </p>
                            </div>
                        </div>

                        <!-- Inline Tabular Stats (No Nested Gray Boxes) -->
                        <div class="flex flex-wrap items-center gap-5 sm:gap-8 text-xs font-inter tabular-nums">
                            <div>
                                <span class="block text-[10px] font-bold uppercase tracking-wider text-[#565A66]">Kuota</span>
                                @if ($remainingQuotaSum > 2)
                                    <span class="inline-flex items-center mt-0.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        Sisa {{ $remainingQuotaSum }} Sesi
                                    </span>
                                @elseif ($remainingQuotaSum > 0)
                                    <span class="inline-flex items-center mt-0.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                        Sisa {{ $remainingQuotaSum }} Sesi
                                    </span>
                                @else
                                    <span class="inline-flex items-center mt-0.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-gray-100 text-[#565A66] border border-[#E5E7EB]">
                                        Kuota Habis
                                    </span>
                                @endif
                            </div>

                            <div>
                                <span class="block text-[10px] font-bold uppercase tracking-wider text-[#565A66]">Sesi Selesai</span>
                                <span class="font-poppins text-sm font-bold text-[#16151A] mt-0.5 block">{{ $completedSessionsTogether }}</span>
                            </div>

                            <div>
                                <span class="block text-[10px] font-bold uppercase tracking-wider text-[#565A66]">Total Sesi</span>
                                <span class="font-poppins text-sm font-bold text-[#16151A] mt-0.5 block">{{ $totalPurchasedSessions }}</span>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="flex items-center gap-2 shrink-0">
                            @if ($client->phone)
                                <x-whatsapp-contact-button
                                    :user="$client"
                                    label="WhatsApp"
                                    size="sm"
                                    :message="'Halo ' . $client->name . ', saya Coach ' . $trainer->name . ' dari FitCore Gym'"
                                />
                            @endif

                            <a href="{{ route('trainer.clients.show', $client->id) }}"
                               class="inline-flex items-center gap-1.5 rounded-full border border-[#E5E7EB] bg-white hover:border-[#FF5722] hover:text-[#FF5722] px-4 py-1.5 font-inter text-xs font-bold text-[#16151A] transition">
                                <span>Lihat Riwayat Sesi</span>
                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                </svg>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            @if ($clients->hasPages())
                <div>
                    {{ $clients->links() }}
                </div>
            @endif
        @endif
        </x-skeleton.results-zone>
    </div>
</x-trainer-layout>
