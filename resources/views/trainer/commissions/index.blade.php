<x-trainer-layout title="Pendapatan &amp; Komisi - FitCore PT Portal">
    @php
        $monthLabelId = \Carbon\Carbon::parse($selectedMonth.'-01')->locale('id')->translatedFormat('F Y');
    @endphp

    <div class="space-y-6">
        <!-- 1. Editorial Header -->
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between border-b border-[#E5E7EB] pb-4">
            <div>
                <h1 class="font-poppins text-2xl sm:text-3xl font-extrabold text-[#16151A] tracking-tight">
                    Pendapatan &amp; Komisi Sesi Latihan
                </h1>
                <p class="mt-1 font-inter text-xs sm:text-sm text-[#565A66]">
                    Rincian komisi per sesi private training yang telah diselesaikan.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2 shrink-0">
                <span class="inline-flex items-center px-3 py-1 rounded-full bg-white text-[#16151A] border border-[#E5E7EB] text-xs font-semibold">
                    Shift: {{ $trainer->shift_label }} ({{ $trainer->shift_hours_text }})
                </span>
                <span class="inline-flex items-center px-3 py-1 rounded-full bg-orange-50 text-[#FF5722] border border-orange-200 text-xs font-bold tabular-nums">
                    Tarif: Rp {{ number_format($currentRate, 0, ',', '.') }} / Sesi
                </span>
            </div>
        </div>

        <!-- 2. Unified Hairline Tabular Metrics Strip (No Rainbow Cards) -->
        <div class="rounded-2xl bg-white border border-[#E5E7EB] shadow-sm grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 lg:divide-x divide-[#E5E7EB] overflow-hidden">
            <div class="p-5 flex flex-col justify-between sm:border-r lg:border-r-0 sm:border-b lg:border-b-0 border-[#E5E7EB]">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-[11px] font-bold text-[#565A66] uppercase tracking-wider font-inter">Komisi Bulan Ini</span>
                    <span class="text-[11px] font-semibold text-[#565A66]">{{ $monthLabelId }}</span>
                </div>
                <div class="mt-2 font-poppins text-2xl font-extrabold text-[#16151A] tabular-nums">
                    Rp {{ number_format($monthEarnings, 0, ',', '.') }}
                </div>
            </div>

            <div class="p-5 flex flex-col justify-between sm:border-b lg:border-b-0 border-[#E5E7EB]">
                <span class="text-[11px] font-bold text-[#565A66] uppercase tracking-wider font-inter">Sesi Selesai Bulan Ini</span>
                <div class="mt-2 flex items-baseline gap-1.5 tabular-nums">
                    <span class="font-poppins text-2xl font-extrabold text-[#16151A]">{{ number_format($monthCount) }}</span>
                    <span class="text-xs font-semibold text-[#565A66]">sesi selesai</span>
                </div>
            </div>

            <div class="p-5 flex flex-col justify-between sm:border-r lg:border-r-0 border-[#E5E7EB]">
                <span class="text-[11px] font-bold text-[#565A66] uppercase tracking-wider font-inter">Total Seluruh Waktu</span>
                <div class="mt-2 font-poppins text-2xl font-extrabold text-[#FF5722] tabular-nums">
                    Rp {{ number_format($allTimeEarnings, 0, ',', '.') }}
                </div>
                <span class="text-[11px] text-[#565A66] mt-0.5 tabular-nums">Dari {{ $allTimeCount }} total sesi</span>
            </div>

            <div class="p-5 flex flex-col justify-between">
                <span class="text-[11px] font-bold text-[#565A66] uppercase tracking-wider font-inter">Tarif Komisi per Sesi</span>
                <div class="mt-2 font-poppins text-2xl font-extrabold text-[#16151A] tabular-nums">
                    Rp {{ number_format($currentRate, 0, ',', '.') }}
                </div>
                <span class="text-[11px] text-[#565A66] mt-0.5">Sesuai kontrak pelatih</span>
            </div>
        </div>

        <!-- 3. Table Card with Integrated Period Filter Header -->
        <div class="rounded-2xl bg-white border border-[#E5E7EB] shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-[#E5E7EB] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h2 class="font-poppins text-base font-bold text-[#16151A]">
                        Riwayat Sesi &amp; Komisi
                    </h2>
                    <p class="text-xs text-[#565A66]">
                        Periode: <strong class="text-[#16151A]">{{ $monthLabelId }}</strong>
                    </p>
                </div>

                <form method="GET" action="{{ route('trainer.commissions.index') }}" class="flex items-center gap-2.5">
                    <label for="month_filter" class="text-xs font-bold text-[#565A66]">Bulan:</label>
                    <input
                        id="month_filter"
                        type="month"
                        name="month"
                        value="{{ $selectedMonth }}"
                        onchange="this.form.submit()"
                        class="text-xs font-inter font-semibold rounded-full border border-[#E5E7EB] bg-[#F6F6F7] px-4 py-2 text-[#16151A] focus:border-[#FF5722] focus:bg-white focus:outline-none transition cursor-pointer tabular-nums"
                    />
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-[#E5E7EB] bg-[#FAFAFA] text-[11px] font-bold text-[#565A66] uppercase tracking-wider font-inter">
                            <th class="py-3.5 px-6">Tanggal &amp; Waktu</th>
                            <th class="py-3.5 px-6">Member Klien</th>
                            <th class="py-3.5 px-6">Paket Latihan</th>
                            <th class="py-3.5 px-6">Komisi Didapatkan</th>
                            <th class="py-3.5 px-6 text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F1F2F4] text-xs font-inter text-[#16151A]">
                        @forelse ($monthlySessions as $session)
                            @php
                                $earnings = $session->trainer_earnings ?: $currentRate;
                            @endphp
                            <tr class="hover:bg-[#FAFAFA] transition duration-150">
                                <td class="py-4 px-6">
                                    <div class="font-bold text-[#16151A]">
                                        {{ $session->session_date->locale('id')->translatedFormat('d M Y') }}
                                    </div>
                                    <div class="text-[11px] text-[#565A66] mt-0.5 tabular-nums">
                                        {{ substr($session->start_time, 0, 5) }} - {{ substr($session->end_time, 0, 5) }} WIB
                                    </div>
                                </td>

                                <td class="py-4 px-6">
                                    <a href="{{ route('trainer.clients.show', $session->member_id) }}" class="font-bold text-[#16151A] hover:text-[#FF5722] transition">
                                        {{ $session->member?->name ?? 'Member FitCore' }}
                                    </a>
                                    <div class="text-[11px] text-[#565A66]">{{ $session->member?->memberProfile?->member_code ?? $session->member?->email }}</div>
                                </td>

                                <td class="py-4 px-6">
                                    <span class="inline-block px-2.5 py-0.5 rounded-full bg-[#F6F6F7] border border-[#E5E7EB] text-[#16151A] font-semibold text-[11px]">
                                        {{ $session->session_info }}
                                    </span>
                                </td>

                                <td class="py-4 px-6">
                                    <div class="font-poppins font-extrabold text-sm text-[#16151A] tabular-nums">
                                        Rp {{ number_format($earnings, 0, ',', '.') }}
                                    </div>
                                </td>

                                <td class="py-4 px-6 text-right">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[11px] font-bold">
                                        Selesai
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-12 px-6 text-center text-[#565A66]">
                                    <p class="text-sm font-bold text-[#16151A]">Belum ada sesi selesai pada bulan ini.</p>
                                    <p class="text-xs text-[#565A66] mt-1">Komisi tercatat otomatis setelah sesi selesai dilaksanakan.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($monthlySessions->hasPages())
                <div class="p-4 border-t border-[#E5E7EB]">
                    {{ $monthlySessions->links() }}
                </div>
            @endif
        </div>
    </div>
</x-trainer-layout>
