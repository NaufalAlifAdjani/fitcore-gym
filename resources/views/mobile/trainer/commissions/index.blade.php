{{--
|--------------------------------------------------------------------------
| FitCore Athletic - Mobile UI
|--------------------------------------------------------------------------
| ROLE         : PERSONAL TRAINER (PT)
| MODUL        : Pendapatan & Komisi Sesi Latihan Mobile
| VIEW         : mobile.trainer.commissions.index
| LAYOUT       : layouts.mobile-trainer
| TEMA         : Light Theme (Canvas #F6F6F7, Surface #FFFFFF, Primary #FF5722, Text #16151A / #565A66)
|--------------------------------------------------------------------------
--}}

@php
    $monthLabelId = \Carbon\Carbon::parse($selectedMonth.'-01')->locale('id')->translatedFormat('F Y');
@endphp

<x-layouts.mobile-trainer title="Pendapatan & Komisi - FitCore Coach" active="commissions">
    <div class="space-y-4">

        <!-- 1. Editorial Header -->
        <header class="space-y-2 border-b border-[#E5E7EB] pb-3.5">
            <div>
                <h1 class="font-poppins font-extrabold text-2xl text-[#16151A] tracking-tight leading-tight">
                    Pendapatan &amp; Komisi
                </h1>
                <p class="font-inter text-xs text-[#565A66] mt-0.5">
                    Rincian komisi per sesi private training yang telah selesai.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-1.5">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-white text-[#16151A] border border-[#E5E7EB] text-[11px] font-semibold">
                    Shift: {{ $trainer->shift_label }} ({{ $trainer->shift_hours_text }})
                </span>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-orange-50 text-[#FF5722] border border-orange-200 text-[11px] font-bold tabular-nums">
                    Tarif: Rp {{ number_format($currentRate, 0, ',', '.') }} / Sesi
                </span>
            </div>
        </header>

        <!-- 2. Unified Tabular Metric Grid (2x2 with Hairlines) -->
        <div class="rounded-2xl bg-white border border-[#E5E7EB] shadow-sm grid grid-cols-2 divide-y divide-[#E5E7EB] overflow-hidden">
            <div class="p-4 border-r border-[#E5E7EB]">
                <span class="text-[10px] font-bold text-[#565A66] uppercase tracking-wider block font-inter">Komisi Bulan Ini</span>
                <h3 class="text-lg font-extrabold font-poppins text-[#16151A] mt-1 tabular-nums truncate">
                    Rp {{ number_format($monthEarnings, 0, ',', '.') }}
                </h3>
                <p class="text-[10px] text-[#565A66] mt-0.5">{{ $monthLabelId }}</p>
            </div>

            <div class="p-4">
                <span class="text-[10px] font-bold text-[#565A66] uppercase tracking-wider block font-inter">Sesi Selesai</span>
                <h3 class="text-xl font-extrabold font-poppins text-[#16151A] mt-1 tabular-nums">
                    {{ number_format($monthCount) }}
                </h3>
                <p class="text-[10px] text-emerald-600 font-semibold mt-0.5">Bulan ini</p>
            </div>

            <div class="p-4 border-r border-[#E5E7EB]">
                <span class="text-[10px] font-bold text-[#565A66] uppercase tracking-wider block font-inter">Total Seluruh Waktu</span>
                <h3 class="text-lg font-extrabold font-poppins text-[#FF5722] mt-1 tabular-nums truncate">
                    Rp {{ number_format($allTimeEarnings, 0, ',', '.') }}
                </h3>
                <p class="text-[10px] text-[#565A66] mt-0.5 tabular-nums">{{ $allTimeCount }} total sesi</p>
            </div>

            <div class="p-4">
                <span class="text-[10px] font-bold text-[#565A66] uppercase tracking-wider block font-inter">Tarif per Sesi</span>
                <h3 class="text-lg font-extrabold font-poppins text-[#16151A] mt-1 tabular-nums truncate">
                    Rp {{ number_format($currentRate, 0, ',', '.') }}
                </h3>
                <p class="text-[10px] text-[#565A66] mt-0.5">Tarif aktif</p>
            </div>
        </div>

        <!-- 3. Filter Bulan -->
        <form method="GET" action="{{ route('mobile.trainer.commissions.index') }}" class="flex items-center gap-2 rounded-2xl bg-white p-3 border border-[#E5E7EB] shadow-sm">
            <input
                type="month"
                name="month"
                value="{{ $selectedMonth }}"
                class="flex-1 rounded-full border border-[#E5E7EB] bg-[#F6F6F7] px-3.5 py-1.5 text-xs font-semibold text-[#16151A] focus:border-[#FF5722] focus:bg-white focus:outline-none tabular-nums"
            >
            <button
                type="submit"
                class="px-4 py-1.5 rounded-full bg-[#FF5722] hover:bg-[#E64A19] text-white text-xs font-bold transition shadow-sm cursor-pointer shrink-0">
                Filter
            </button>
        </form>

        <!-- 4. Daftar Rincian Sesi Selesai -->
        <div class="space-y-2.5">
            <div class="flex items-center justify-between">
                <h3 class="text-xs font-bold uppercase tracking-wider text-[#16151A] font-poppins">
                    Rincian Sesi ({{ $monthlySessions->total() }})
                </h3>
            </div>

            @if ($monthlySessions->isEmpty())
                <div class="p-8 rounded-2xl bg-white border border-dashed border-[#E5E7EB] text-center space-y-1 shadow-sm">
                    <p class="text-xs font-bold text-[#16151A]">Tidak Ada Sesi di Bulan Ini</p>
                    <p class="text-[11px] text-[#565A66]">
                        Belum ada sesi selesai pada periode {{ $monthLabelId }}.
                    </p>
                </div>
            @else
                <div class="rounded-2xl bg-white border border-[#E5E7EB] shadow-sm divide-y divide-[#F1F2F4] overflow-hidden">
                    @foreach ($monthlySessions as $session)
                        @php
                            $sessionEarnings = $session->trainer_earnings ?: $currentRate;
                        @endphp
                        <a href="{{ route('mobile.trainer.sessions.show', $session) }}"
                           class="block p-4 hover:bg-[#FAFAFA] transition space-y-1.5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs font-bold text-[#16151A]">
                                    {{ \Carbon\Carbon::parse($session->session_date)->locale('id')->translatedFormat('d M Y') }}
                                </span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    Selesai
                                </span>
                            </div>

                            <div class="flex items-center justify-between gap-3">
                                <div class="min-w-0">
                                    <h4 class="text-xs sm:text-sm font-bold text-[#16151A] font-poppins truncate">
                                        {{ $session->member->name ?? 'Member FitCore' }}
                                    </h4>
                                    <p class="text-[11px] text-[#565A66] tabular-nums">
                                        {{ substr($session->start_time, 0, 5) }} - {{ substr($session->end_time, 0, 5) }} WIB
                                    </p>
                                </div>

                                <span class="font-poppins font-extrabold text-sm text-[#16151A] tabular-nums shrink-0">
                                    +Rp {{ number_format($sessionEarnings, 0, ',', '.') }}
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>

                @if ($monthlySessions->hasPages())
                    <div class="pt-2">
                        {{ $monthlySessions->links() }}
                    </div>
                @endif
            @endif
        </div>

    </div>
</x-layouts.mobile-trainer>
