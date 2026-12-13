{{--
ROLE: MEMBER
MODUL: Ubah Jadwal Sesi PT Mobile
VIEW: mobile.member.pt-sessions.edit
TEMA: LIGHT THEME (#F6F6F7, Surface #FFFFFF, Primary #FF5722, Text #16151A / #565A66)
--}}

@php
    $resolvedDuration = $sessionDuration ?? (int) \App\Models\Setting::get('pt_session_duration', config('pt_booking.session_duration_minutes', 60));
    $tFirstName = $trainer ? strtolower(explode(' ', trim(str_replace('Coach ', '', $trainer->name)))[0]) : '';
    $trainerPhoto = ($tFirstName && file_exists(public_path("images/trainers/coach-{$tFirstName}.jpg")))
        ? asset("images/trainers/coach-{$tFirstName}.jpg")
        : ($trainer?->avatar_url ?? null);
@endphp

<x-layouts.mobile-app title="Ubah Jadwal Sesi PT - FitCore Athletic" active-tab="pt-sessions">
    <div x-data="ptRescheduleMobile({
        sessionId: {{ $session->id }},
        trainerId: {{ $trainer?->id ?? 'null' }},
        initialDate: '{{ $session->session_date->toDateString() }}',
        initialDateLabel: '{{ $session->session_date->locale('id')->translatedFormat('l, d F Y') }}',
        currentSlot: '{{ substr($session->start_time, 0, 5) }}',
        durationMinutes: {{ $resolvedDuration }},
        slotsUrl: '{{ route('pt-sessions.slots') }}',
        availabilityUrl: '{{ route('pt-sessions.availability') }}'
    })" class="space-y-4 pb-16">

        <!-- Top Header with Back Button -->
        <div class="flex items-center justify-between border-b border-[#E5E7EB] pb-3">
            <a href="{{ route('mobile.member.pt-sessions.show', $session) }}"
               class="p-1.5 text-[#565A66] hover:text-[#16151A] transition flex items-center gap-1 cursor-pointer"
               aria-label="Kembali">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
                <span class="text-xs font-semibold">Kembali</span>
            </a>
            <h1 class="text-sm font-extrabold font-poppins text-[#16151A] tracking-wide">
                Ubah Jadwal Sesi
            </h1>
            <div class="w-8"></div>
        </div>

        <!-- Error Notification Banner -->
        @if ($errors->any())
            <div class="p-3.5 bg-rose-50 border border-rose-200 rounded-2xl text-xs text-rose-800 shadow-xs space-y-1">
                <div class="font-bold flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <span>Gagal Mengubah Jadwal:</span>
                </div>
                <ul class="list-disc list-inside space-y-0.5 text-[11px] text-rose-700">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Coach & Jadwal Saat Ini -->
        <div class="p-4 rounded-3xl bg-white border border-[#E5E7EB] shadow-[0_4px_12px_rgba(0,0,0,0.04)] space-y-3">
            <div class="flex items-center gap-3">
                @if ($trainerPhoto)
                    <img src="{{ $trainerPhoto }}" alt="{{ $trainer?->name ?? 'Pelatih' }}"
                        class="w-12 h-12 rounded-2xl object-cover border border-[#E5E7EB] shrink-0">
                @else
                    <div class="w-12 h-12 rounded-2xl bg-orange-100 text-[#FF5722] flex items-center justify-center font-bold text-sm border border-orange-200 shrink-0">
                        {{ strtoupper(substr($trainer?->name ?? 'PT', 0, 2)) }}
                    </div>
                @endif
                <div class="min-w-0">
                    <h2 class="text-sm font-bold text-[#16151A] font-poppins truncate">
                        {{ $trainer?->name ?? 'Pelatih' }}
                    </h2>
                    <p class="text-[11px] text-[#565A66] truncate">
                        {{ $trainer?->trainerProfile?->specialization ?? 'Personal Trainer' }}
                    </p>
                </div>
            </div>

            <div class="p-3 rounded-2xl bg-amber-50 border border-amber-200 text-[11px] text-amber-800 leading-relaxed">
                Jadwal saat ini: <strong>{{ $session->session_date->locale('id')->translatedFormat('l, d F Y') }}</strong> pukul <strong>{{ $session->time_range }}</strong>. Perubahan jadwal tidak memotong kuota baru.
            </div>
        </div>

        <!-- Card 1: Pilih Tanggal Pengganti -->
        <div class="bg-white rounded-3xl border border-[#E5E7EB] p-4 sm:p-5 shadow-[0_4px_12px_rgba(0,0,0,0.04)] space-y-3">
            <div class="flex items-center justify-between pb-2 border-b border-[#E5E7EB]">
                <div>
                    <h2 class="text-xs font-bold uppercase tracking-wider text-[#16151A] font-poppins">
                        Pilih Tanggal Baru
                    </h2>
                    <p class="text-[10px] text-[#565A66]">Minimal 24 jam sebelum sesi dimulai</p>
                </div>
                <button type="button"
                        @click="goToToday()"
                        class="px-3 py-1 text-[11px] font-semibold text-[#16151A] bg-white border border-[#E5E7EB] rounded-full hover:border-[#FF5722] hover:text-[#FF5722] active:bg-gray-100 transition shadow-2xs cursor-pointer">
                    Hari Ini
                </button>
            </div>

            <!-- Navigasi Bulan -->
            <div class="flex items-center justify-between px-1">
                <button type="button"
                        @click="prevMonth()"
                        class="w-7 h-7 flex items-center justify-center rounded-full text-[#565A66] hover:text-[#16151A] hover:bg-gray-100 active:bg-gray-200 transition cursor-pointer"
                        aria-label="Bulan sebelumnya">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
                    </svg>
                </button>

                <span class="text-xs font-bold font-poppins text-[#16151A] min-w-[120px] text-center" x-text="currentMonthYear">
                    Bulan Tahun
                </span>

                <button type="button"
                        @click="nextMonth()"
                        class="w-7 h-7 flex items-center justify-center rounded-full text-[#565A66] hover:text-[#16151A] hover:bg-gray-100 active:bg-gray-200 transition cursor-pointer"
                        aria-label="Bulan berikutnya">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                    </svg>
                </button>
            </div>

            <!-- Grid Kalender 7 Kolom -->
            <div class="rounded-2xl border border-[#E5E7EB] overflow-hidden bg-white">
                <div class="grid grid-cols-7 border-b border-[#E5E7EB] bg-gray-50/70 text-center">
                    <template x-for="header in ['MIN', 'SEN', 'SEL', 'RAB', 'KAM', 'JUM', 'SAB']" :key="header">
                        <div class="text-[9px] font-bold text-[#565A66] py-2" x-text="header"></div>
                    </template>
                </div>

                <div class="grid grid-cols-7 divide-x divide-[#E5E7EB]">
                    <template x-for="day in monthDays" :key="day.date">
                        <div @click="!day.isPast && selectDate(day.date)"
                             :class="{
                                 'bg-[#FF5722]/10 ring-2 ring-inset ring-[#FF5722] font-bold': selectedDate === day.date,
                                 'bg-white hover:bg-gray-50/80 cursor-pointer': selectedDate !== day.date && !day.isPast && day.isCurrentMonth,
                                 'bg-gray-50/50 hover:bg-gray-100/70 cursor-pointer': selectedDate !== day.date && !day.isPast && !day.isCurrentMonth,
                                 'bg-gray-50/70 opacity-40 cursor-not-allowed': day.isPast
                             }"
                             class="min-h-[58px] p-1 border-b border-[#E5E7EB] flex flex-col items-center justify-between transition select-none">

                            <div class="flex items-center justify-center mt-0.5">
                                <template x-if="selectedDate === day.date">
                                    <div class="w-6 h-6 rounded-full bg-[#FF5722] text-white font-bold text-[11px] flex items-center justify-center shadow-xs" x-text="day.dayNum"></div>
                                </template>
                                <template x-if="selectedDate !== day.date && day.isToday">
                                    <div class="w-6 h-6 rounded-full bg-white border border-[#FF5722] text-[#FF5722] font-bold text-[11px] flex items-center justify-center shadow-2xs" x-text="day.dayNum"></div>
                                </template>
                                <template x-if="selectedDate !== day.date && !day.isToday">
                                    <span class="text-[11px] font-medium" :class="day.isCurrentMonth ? 'text-[#16151A]' : 'text-gray-400'" x-text="day.dayNum"></span>
                                </template>
                            </div>

                            <div class="mt-0.5 flex items-center justify-center min-h-[14px]">
                                <template x-if="!day.isPast && isLoadingAvailability">
                                    <span class="h-2 w-7 animate-pulse rounded-full bg-[#E5E7EB]/85"></span>
                                </template>
                                <template x-if="!day.isPast && !isLoadingAvailability && availabilityMap[day.date] === true">
                                    <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded-full text-[8px] font-bold"
                                          :class="selectedDate === day.date ? 'bg-[#FF5722] text-white' : 'bg-emerald-50 text-emerald-700 border border-emerald-200'">
                                        <span class="w-1.5 h-1.5 rounded-full"
                                              :class="selectedDate === day.date ? 'bg-white' : 'bg-emerald-500'"></span>
                                        <span class="hidden sm:inline">Ada slot</span>
                                    </span>
                                </template>
                                <template x-if="!day.isPast && !isLoadingAvailability && availabilityMap[day.date] === false">
                                    <span class="text-[8px] text-zinc-400 font-medium">Penuh</span>
                                </template>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <!-- Card 2: Pilih Jam Sesi Pengganti -->
        <div class="bg-white rounded-3xl border border-[#E5E7EB] p-4 sm:p-5 shadow-[0_4px_12px_rgba(0,0,0,0.04)] space-y-4">
            <div class="flex items-center justify-between pb-2 border-b border-[#E5E7EB]">
                <div>
                    <h2 class="text-xs font-bold uppercase tracking-wider text-[#16151A] font-poppins">
                        Pilih Jam Sesi Pengganti
                    </h2>
                    <p class="text-[10px] text-[#565A66] mt-0.5">
                        Jadwal untuk: <span class="font-bold text-[#FF5722]" x-text="formattedSelectedDate || selectedDate"></span> (Durasi <span x-text="durationMinutes"></span> Menit)
                    </p>
                </div>
            </div>

            <div x-show="isLoadingSlots" x-cloak>
                <x-skeleton.slots :mobile="true" />
            </div>

            <div x-show="!isLoadingSlots" class="space-y-4">
                @foreach ([
                    'morning' => 'Sesi Pagi (06:00 – 11:00)',
                    'afternoon' => 'Sesi Siang & Sore (12:00 – 16:00)',
                    'evening' => 'Sesi Malam (17:00 – 21:00)',
                ] as $groupKey => $groupLabel)
                    <div class="space-y-2">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#565A66] block">{{ $groupLabel }}</span>
                        <div class="grid grid-cols-2 gap-2 text-xs font-bold">
                            <template x-for="slot in slots.{{ $groupKey }}" :key="slot.time">
                                <div class="relative">
                                    <div x-show="selectedSlot === slot.time"
                                         class="absolute -top-2 right-2 bg-[#FF5722] text-white text-[8px] font-extrabold uppercase px-1.5 py-0.5 rounded-full shadow-xs z-10">
                                        JADWAL BARU
                                    </div>
                                    <button type="button"
                                            @click="slot.status === 'available' && selectSlot(slot.time)"
                                            :disabled="slot.status !== 'available'"
                                            :class="{
                                                'bg-[#FFE8EC] border-2 border-[#FF5722] text-[#FF5722] shadow-xs font-bold': selectedSlot === slot.time,
                                                'bg-white text-[#16151A] border border-[#E5E7EB] hover:border-orange-300 shadow-xs cursor-pointer': selectedSlot !== slot.time && slot.status === 'available',
                                                'bg-[#F9FAFB] border border-[#E5E7EB] text-zinc-400 cursor-not-allowed opacity-60': slot.status !== 'available'
                                            }"
                                            class="w-full p-2.5 rounded-2xl text-center transition">
                                        <span x-text="slot.time"></span>
                                        <template x-if="slot.status === 'booked'">
                                            <span class="block text-[9px] font-normal text-rose-500 mt-0.5">Penuh</span>
                                        </template>
                                        <template x-if="slot.status === 'passed'">
                                            <span class="block text-[9px] font-normal text-gray-400 mt-0.5">Lewat</span>
                                        </template>
                                        <template x-if="slot.status === 'off'">
                                            <span class="block text-[9px] font-normal text-gray-400 mt-0.5">Di Luar Shift</span>
                                        </template>
                                    </button>
                                </div>
                            </template>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Card 3: Ringkasan Perubahan & Simpan -->
        <div class="bg-white rounded-3xl border border-[#E5E7EB] p-4 sm:p-5 shadow-[0_4px_12px_rgba(0,0,0,0.04)] text-[#16151A] space-y-4">
            <h2 class="text-xs font-bold uppercase tracking-wider text-[#16151A] font-poppins pb-2 border-b border-[#E5E7EB]">
                Ringkasan Perubahan
            </h2>

            <div class="space-y-3 text-xs font-sans">
                <div class="flex items-start justify-between gap-2">
                    <span class="text-[#565A66]">Jadwal Sebelumnya:</span>
                    <span class="font-medium text-[#565A66]/70 line-through text-right">
                        {{ $session->session_date->locale('id')->translatedFormat('d M Y') }} ({{ substr($session->start_time, 0, 5) }})
                    </span>
                </div>
                <div class="flex items-start justify-between gap-2">
                    <span class="text-[#565A66]">Tanggal Baru:</span>
                    <span class="font-bold text-[#16151A] text-right" x-text="formattedSelectedDate || selectedDate"></span>
                </div>
                <div class="flex items-start justify-between gap-2">
                    <span class="text-[#565A66]">Jam Sesi Baru:</span>
                    <span class="font-bold text-[#FF5722] text-right" x-text="selectedSlot ? (selectedSlot + ' - ' + endSlotTime + ' WIB (' + durationMinutes + ' Menit)') : 'Pilih slot jam'"></span>
                </div>
            </div>

            <form method="POST" action="{{ route('pt-sessions.update', $session) }}" class="pt-1">
                @csrf
                @method('PUT')
                <input type="hidden" name="session_date" :value="selectedDate">
                <input type="hidden" name="start_time" :value="selectedSlot">
                <input type="hidden" name="redirect_to" value="mobile">
                <input type="hidden" name="from_mobile" value="1">

                <button type="submit"
                        :disabled="!selectedDate || !selectedSlot"
                        :class="(selectedDate && selectedSlot)
                            ? 'bg-[#FF5722] hover:bg-[#E64A19] text-white shadow-lg shadow-orange-500/25 active:scale-[0.98] cursor-pointer'
                            : 'bg-gray-100 text-[#565A66]/50 border border-[#E5E7EB] cursor-not-allowed opacity-60'"
                        class="w-full py-3.5 rounded-full font-bold text-xs uppercase tracking-wider flex items-center justify-center gap-2 transition-all duration-200">
                    <span>Simpan Jadwal Baru</span>
                </button>
            </form>
        </div>

    </div>

    <script>
        function formatLocalDate(dateObj) {
            const y = dateObj.getFullYear();
            const m = String(dateObj.getMonth() + 1).padStart(2, '0');
            const d = String(dateObj.getDate()).padStart(2, '0');
            return `${y}-${m}-${d}`;
        }

        function parseLocalDate(dateStr) {
            if (!dateStr) return new Date();
            const parts = dateStr.split('-');
            if (parts.length === 3) {
                return new Date(Number(parts[0]), Number(parts[1]) - 1, Number(parts[2]));
            }
            return new Date(dateStr);
        }

        function ptRescheduleMobile(config) {
            return {
                sessionId: config.sessionId,
                trainerId: config.trainerId,
                selectedDate: config.initialDate,
                formattedSelectedDate: config.initialDateLabel || config.initialDate,
                selectedSlot: config.currentSlot,
                endSlotTime: '',
                durationMinutes: Number(config.durationMinutes || 60),
                isLoadingSlots: false,
                isLoadingAvailability: true,
                currentViewDate: parseLocalDate(config.initialDate),
                monthDays: [],
                availabilityMap: {},
                slots: { morning: [], afternoon: [], evening: [] },
                currentMonthYear: '',

                async init() {
                    this.computeEndTime(this.selectedSlot);
                    this.generateMonthGrid();
                    await this.fetchMonthAvailability();
                    if (this.selectedDate) {
                        await this.fetchSlots(this.selectedDate);
                    }
                },

                generateMonthGrid() {
                    const year = this.currentViewDate.getFullYear();
                    const month = this.currentViewDate.getMonth();
                    const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                    this.currentMonthYear = `${months[month]} ${year}`;

                    const startOfMonth = new Date(year, month, 1);
                    const startDayOfWeek = startOfMonth.getDay();
                    const endOfMonth = new Date(year, month + 1, 0);
                    const totalCells = (startDayOfWeek + endOfMonth.getDate() <= 35) ? 35 : 42;
                    const days = [];
                    const todayStr = formatLocalDate(new Date());

                    for (let i = 0; i < totalCells; i++) {
                        const d = new Date(year, month, (1 - startDayOfWeek) + i);
                        const dateStr = formatLocalDate(d);
                        days.push({
                            date: dateStr,
                            dayNum: d.getDate(),
                            isCurrentMonth: d.getMonth() === month,
                            isToday: dateStr === todayStr,
                            isPast: dateStr < todayStr,
                        });
                    }
                    this.monthDays = days;
                },

                async fetchMonthAvailability() {
                    if (!this.monthDays.length || !this.trainerId) {
                        this.isLoadingAvailability = false;
                        return;
                    }
                    this.isLoadingAvailability = true;
                    const startDateStr = this.monthDays[0].date;
                    try {
                        const url = `${config.availabilityUrl}?trainer_id=${this.trainerId}&start_date=${startDateStr}&days=42`;
                        const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
                        if (res.ok) {
                            const data = await res.json();
                            const map = {};
                            (data.days || []).forEach(d => {
                                map[d.date] = d.has_slots;
                            });
                            this.availabilityMap = map;
                        }
                    } catch (e) {
                        console.error('Gagal mengambil ketersediaan bulan', e);
                    } finally {
                        this.isLoadingAvailability = false;
                    }
                },

                async prevMonth() {
                    this.currentViewDate = new Date(this.currentViewDate.getFullYear(), this.currentViewDate.getMonth() - 1, 1);
                    this.generateMonthGrid();
                    await this.fetchMonthAvailability();
                },

                async nextMonth() {
                    this.currentViewDate = new Date(this.currentViewDate.getFullYear(), this.currentViewDate.getMonth() + 1, 1);
                    this.generateMonthGrid();
                    await this.fetchMonthAvailability();
                },

                async goToToday() {
                    this.currentViewDate = new Date();
                    this.generateMonthGrid();
                    await this.fetchMonthAvailability();
                    this.selectDate(formatLocalDate(new Date()));
                },

                async fetchSlots(date) {
                    if (!date || !this.trainerId) return;
                    this.isLoadingSlots = true;
                    try {
                        const url = `${config.slotsUrl}?trainer_id=${this.trainerId}&date=${date}&ignore_session_id=${this.sessionId}`;
                        const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
                        if (res.ok) {
                            const data = await res.json();
                            this.formattedSelectedDate = data.formatted_date || date;
                            this.slots = data.groups || { morning: [], afternoon: [], evening: [] };

                            const allSlots = [...(this.slots.morning || []), ...(this.slots.afternoon || []), ...(this.slots.evening || [])];
                            const activeStillValid = allSlots.some(s => s.time === this.selectedSlot && s.status === 'available');
                            if (!activeStillValid) {
                                this.selectedSlot = '';
                                this.endSlotTime = '';
                            }
                        }
                    } catch (e) {
                        console.error('Gagal mengambil data slot jam', e);
                    } finally {
                        this.isLoadingSlots = false;
                    }
                },

                selectDate(date) {
                    this.selectedDate = date;
                    this.selectedSlot = '';
                    this.endSlotTime = '';
                    this.fetchSlots(date);
                },

                selectSlot(time) {
                    this.selectedSlot = time;
                    this.computeEndTime(time);
                },

                computeEndTime(time) {
                    if (!time) return;
                    const [h, m] = time.split(':').map(Number);
                    const totalMinutes = (h * 60 + m + this.durationMinutes) % (24 * 60);
                    const endH = String(Math.floor(totalMinutes / 60)).padStart(2, '0');
                    const endM = String(totalMinutes % 60).padStart(2, '0');
                    this.endSlotTime = `${endH}:${endM}`;
                }
            };
        }
    </script>
</x-layouts.mobile-app>

