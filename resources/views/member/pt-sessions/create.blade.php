@php
    $resolvedDuration = $sessionDuration ?? (int) \App\Models\Setting::get('pt_session_duration', config('pt_booking.session_duration_minutes', 60));
@endphp

<x-member-layout title="Pilih Jadwal Sesi PT - FitCore Athletic" active-nav="booking">
    <div x-data="ptBooking({
        trainerId: {{ $trainer?->id ?? 'null' }},
        initialDate: '{{ now('Asia/Jakarta')->addDay()->toDateString() }}',
        durationMinutes: {{ $resolvedDuration }},
        slotsUrl: '{{ route('pt-sessions.slots') }}',
        availabilityUrl: '{{ route('pt-sessions.availability') }}'
    })" class="py-8 sm:py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <div class="flex items-center justify-end">
                <a href="{{ route('pt-sessions.index') }}"
                    class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white hover:bg-zinc-100 text-[#16151A] border border-[#E5E7EB] text-xs font-semibold shadow-xs transition-colors">
                    Kembali ke Daftar Sesi
                </a>
            </div>

            <!-- Page Title Card -->
            <div class="bg-white rounded-2xl border border-[#E5E7EB] p-6 sm:p-8 shadow-sm">
                <h1 class="text-2xl sm:text-3xl font-extrabold text-[#16151A] font-poppins tracking-tight">
                    Pilih Jadwal & Jam Sesi Personal Trainer
                </h1>
                <p class="text-sm text-[#565A66] mt-1.5 leading-relaxed">
                    Pilih tanggal dan slot waktu latihan bersama pelatih pribadi Anda sesuai ketersediaan kuota paket
                    aktif.
                </p>
            </div>

            @if ($errors->any())
                <div
                    class="p-4 bg-red-50 border border-red-200 rounded-2xl text-red-700 text-sm flex items-start gap-3 shadow-xs">
                    <svg class="w-5 h-5 text-red-500 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <div class="space-y-1">
                        <div class="font-bold">Gagal mengajukan booking sesi:</div>
                        <ul class="list-disc list-inside text-xs space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <!-- Main 2-Column Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

                <!-- Left Column (8 cols): Date & Slot Picker -->
                <div class="lg:col-span-8 space-y-6">

                    <!-- Card 1: Pilih Tanggal Sesi (Google Calendar UI) -->
                    <div class="bg-white rounded-3xl border border-[#E5E7EB] p-6 shadow-sm space-y-5">
                        <!-- Google Calendar Top Bar -->
                        <div class="flex items-center gap-2 sm:gap-4 pb-2 border-b border-[#E5E7EB]">
                            <!-- Today Button -->
                            <button type="button" @click="goToToday()"
                                class="px-4 py-1.5 text-xs font-semibold text-[#16151A] bg-white border border-[#E5E7EB] rounded-full hover:border-[#FF5722] hover:text-[#FF5722] active:bg-gray-100 transition shadow-2xs cursor-pointer">
                                Hari Ini
                            </button>

                            <!-- Navigation with Month Title between Prev and Next -->
                            <div class="flex items-center gap-1 sm:gap-2">
                                <!-- Prev Arrow -->
                                <button type="button" @click="prevMonth()"
                                    class="w-8 h-8 flex items-center justify-center rounded-full text-[#565A66] hover:text-[#16151A] hover:bg-gray-100 active:bg-gray-200 transition cursor-pointer"
                                    aria-label="Bulan sebelumnya">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 19l-7-7 7-7" />
                                    </svg>
                                </button>

                                <!-- Month Title (di tengah tombol next dan previous) -->
                                <h2 class="text-base sm:text-xl font-bold text-[#16151A] tracking-tight font-poppins px-1.5 text-center min-w-[130px]"
                                    x-text="currentMonthYear">
                                    Bulan Tahun
                                </h2>

                                <!-- Next Arrow -->
                                <button type="button" @click="nextMonth()"
                                    class="w-8 h-8 flex items-center justify-center rounded-full text-[#565A66] hover:text-[#16151A] hover:bg-gray-100 active:bg-gray-200 transition cursor-pointer"
                                    aria-label="Bulan berikutnya">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 5l7 7-7 7" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <!-- Tampilan Kalender Bulan -->
                        <div class="rounded-2xl border border-[#E5E7EB] overflow-hidden bg-white">
                            <!-- Day Names Header Row (MIN, SEN, SEL, RAB, KAM, JUM, SAB) -->
                            <div class="grid grid-cols-7 border-b border-[#E5E7EB] bg-white text-center">
                                <template x-for="header in ['MIN', 'SEN', 'SEL', 'RAB', 'KAM', 'JUM', 'SAB']"
                                    :key="header">
                                    <div class="text-[11px] font-semibold text-[#565A66] uppercase tracking-wider py-2.5"
                                        x-text="header"></div>
                                </template>
                            </div>

                            <!-- 7 Columns Calendar Body Grid -->
                            <div class="grid grid-cols-7 border-t border-[#E5E7EB] divide-x divide-[#E5E7EB]">
                                <template x-for="day in monthDays" :key="day.date">
                                    <div @click="!day.isPast && selectDate(day.date)" :class="{
                                            'bg-[#FF5722]/10 ring-2 ring-inset ring-[#FF5722] font-bold': selectedDate === day.date,
                                            'bg-white hover:bg-gray-50/80 cursor-pointer': selectedDate !== day.date && !day.isPast && day.isCurrentMonth,
                                            'bg-gray-50/50 hover:bg-gray-100/70 cursor-pointer': selectedDate !== day.date && !day.isPast && !day.isCurrentMonth,
                                            'bg-gray-50/70 opacity-40 cursor-not-allowed': day.isPast
                                        }"
                                        class="min-h-[68px] sm:min-h-[80px] p-1.5 border-b border-[#E5E7EB] flex flex-col items-center justify-between transition select-none">
                                        <!-- Day Number Header -->
                                        <div class="flex items-center justify-center mt-0.5">
                                            <template x-if="selectedDate === day.date">
                                                <div class="w-7 h-7 rounded-full bg-[#FF5722] text-white font-bold text-xs sm:text-sm flex items-center justify-center shadow-xs"
                                                    x-text="day.dayNum"></div>
                                            </template>
                                            <template x-if="selectedDate !== day.date && day.isToday">
                                                <div class="w-7 h-7 rounded-full bg-white border-2 border-[#FF5722] text-[#FF5722] font-bold text-xs sm:text-sm flex items-center justify-center shadow-2xs"
                                                    x-text="day.dayNum"></div>
                                            </template>
                                            <template x-if="selectedDate !== day.date && !day.isToday">
                                                <span class="text-xs sm:text-sm font-medium"
                                                    :class="day.isCurrentMonth ? 'text-[#16151A]' : 'text-gray-400'"
                                                    x-text="day.dayNum"></span>
                                            </template>
                                        </div>

                                        <!-- Slot Availability Indicator -->
                                        <div class="mt-1 flex items-center justify-center min-h-[16px]">
                                            <template x-if="!day.isPast && isLoadingAvailability">
                                                <span class="h-3.5 w-11 animate-pulse rounded-full bg-[#E5E7EB]/85"></span>
                                            </template>
                                            <template x-if="!day.isPast && !isLoadingAvailability && availabilityMap[day.date] === true">
                                                <span
                                                    class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded-full text-[9px] font-semibold"
                                                    :class="selectedDate === day.date ? 'bg-[#FF5722] text-white' : 'bg-emerald-50 text-emerald-700 border border-emerald-200'">
                                                    <span class="w-1.5 h-1.5 rounded-full"
                                                        :class="selectedDate === day.date ? 'bg-white' : 'bg-emerald-500'"></span>
                                                    <span class="hidden sm:inline">Ada slot</span>
                                                </span>
                                            </template>
                                            <template x-if="!day.isPast && !isLoadingAvailability && availabilityMap[day.date] === false">
                                                <span class="text-[9px] text-zinc-400 font-medium">Penuh</span>
                                            </template>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>

                    <!-- Card 2: Pilih Jam Sesi -->
                    <div class="bg-white rounded-3xl border border-[#E5E7EB] p-6 shadow-sm space-y-6">
                        <div
                            class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-[#E5E7EB]">
                            <div>
                                <h2 class="text-base font-bold text-[#16151A] font-poppins">
                                    Pilih Jam Sesi
                                </h2>
                                <p class="text-xs text-[#565A66] mt-0.5">
                                    Jadwal untuk: <span class="font-bold text-[#FF5722]"
                                        x-text="formattedSelectedDate || selectedDate"></span>
                                </p>
                            </div>
                        </div>

                        <!-- Notice 24 Jam Notice -->
                        <div
                            class="p-3 bg-blue-50/80 border border-blue-200 rounded-2xl text-xs text-blue-800 flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-blue-600 shrink-0" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>Pemesanan sesi PT minimal dilakukan <strong>1 hari (24 jam)</strong> sebelum jadwal
                                sesi dimulai.</span>
                        </div>

                        <!-- Loading Slots Skeleton -->
                        <div x-show="isLoadingSlots" x-cloak>
                            <x-skeleton.slots :mobile="false" />
                        </div>

                        <!-- Slots Grid -->
                        <div x-show="!isLoadingSlots" class="space-y-6">

                            <!-- Periode 1: Pagi (06:00 - 11:00) -->
                            <div class="space-y-3">
                                <h3 class="text-xs font-bold text-[#16151A]">
                                    Sesi Pagi (06:00 - 11:00)
                                </h3>
                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                                    <template x-for="slot in slots.morning" :key="slot.time">
                                        <div class="relative">
                                            <!-- SLOT DIPILIH Badge -->
                                            <div x-show="selectedSlot === slot.time"
                                                class="absolute -top-2.5 right-2 bg-[#FF5722] text-white text-[9px] font-extrabold uppercase px-2 py-0.5 rounded-full shadow-md z-10">
                                                SLOT DIPILIH
                                            </div>
                                            <button type="button"
                                                @click="slot.status === 'available' && selectSlot(slot.time)"
                                                :disabled="slot.status !== 'available'" :class="{
                                                        'bg-[#FFE8EC] border-2 border-[#FF5722] text-[#FF5722] shadow-sm font-bold': selectedSlot === slot.time,
                                                        'bg-white hover:bg-zinc-50 border border-[#E5E7EB] text-[#16151A] hover:border-red-300': selectedSlot !== slot.time && slot.status === 'available',
                                                        'bg-[#F9FAFB] border border-[#E5E7EB] text-zinc-400 cursor-not-allowed opacity-60': slot.status !== 'available'
                                                    }"
                                                class="w-full flex flex-col items-center justify-center p-3.5 rounded-2xl transition-all duration-150 cursor-pointer">
                                                <span class="text-sm font-bold" x-text="slot.time"></span>
                                                <template x-if="slot.status === 'booked'">
                                                    <span class="text-[10px] font-medium text-rose-500 mt-0.5">Penuh</span>
                                                </template>
                                                <template x-if="slot.status === 'passed'">
                                                    <span class="text-[10px] font-medium text-zinc-400 mt-0.5">Lewat</span>
                                                </template>
                                                <template x-if="slot.status === 'off'">
                                                    <span class="text-[10px] font-medium text-zinc-400 mt-0.5">Di Luar Shift</span>
                                                </template>
                                            </button>
                                        </div>
                                    </template>
                                </div>
                            </div>

                            <!-- Periode 2: Siang & Sore (12:00 - 16:00) -->
                            <div class="space-y-3">
                                <h3 class="text-xs font-bold text-[#16151A]">
                                    Sesi Siang & Sore (12:00 - 16:00)
                                </h3>
                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                                    <template x-for="slot in slots.afternoon" :key="slot.time">
                                        <div class="relative">
                                            <div x-show="selectedSlot === slot.time"
                                                class="absolute -top-2.5 right-2 bg-[#FF5722] text-white text-[9px] font-extrabold uppercase px-2 py-0.5 rounded-full shadow-md z-10">
                                                SLOT DIPILIH
                                            </div>
                                            <button type="button"
                                                @click="slot.status === 'available' && selectSlot(slot.time)"
                                                :disabled="slot.status !== 'available'" :class="{
                                                        'bg-[#FFE8EC] border-2 border-[#FF5722] text-[#FF5722] shadow-sm font-bold': selectedSlot === slot.time,
                                                        'bg-white hover:bg-zinc-50 border border-[#E5E7EB] text-[#16151A] hover:border-red-300': selectedSlot !== slot.time && slot.status === 'available',
                                                        'bg-[#F9FAFB] border border-[#E5E7EB] text-zinc-400 cursor-not-allowed opacity-60': slot.status !== 'available'
                                                    }"
                                                class="w-full flex flex-col items-center justify-center p-3.5 rounded-2xl transition-all duration-150 cursor-pointer">
                                                <span class="text-sm font-bold" x-text="slot.time"></span>
                                                <template x-if="slot.status === 'booked'">
                                                    <span class="text-[10px] font-medium text-rose-500 mt-0.5">Penuh</span>
                                                </template>
                                                <template x-if="slot.status === 'passed'">
                                                    <span class="text-[10px] font-medium text-zinc-400 mt-0.5">Lewat</span>
                                                </template>
                                                <template x-if="slot.status === 'off'">
                                                    <span class="text-[10px] font-medium text-zinc-400 mt-0.5">Di Luar Shift</span>
                                                </template>
                                            </button>
                                        </div>
                                    </template>
                                </div>
                            </div>

                            <!-- Periode 3: Malam (17:00 - 21:00) -->
                            <div class="space-y-3">
                                <h3 class="text-xs font-bold text-[#16151A]">
                                    Sesi Malam (17:00 - 21:00)
                                </h3>
                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                                    <template x-for="slot in slots.evening" :key="slot.time">
                                        <div class="relative">
                                            <div x-show="selectedSlot === slot.time"
                                                class="absolute -top-2.5 right-2 bg-[#FF5722] text-white text-[9px] font-extrabold uppercase px-2 py-0.5 rounded-full shadow-md z-10">
                                                SLOT DIPILIH
                                            </div>
                                            <button type="button"
                                                @click="slot.status === 'available' && selectSlot(slot.time)"
                                                :disabled="slot.status !== 'available'" :class="{
                                                        'bg-[#FFE8EC] border-2 border-[#FF5722] text-[#FF5722] shadow-sm font-bold': selectedSlot === slot.time,
                                                        'bg-white hover:bg-zinc-50 border border-[#E5E7EB] text-[#16151A] hover:border-red-300': selectedSlot !== slot.time && slot.status === 'available',
                                                        'bg-[#F9FAFB] border border-[#E5E7EB] text-zinc-400 cursor-not-allowed opacity-60': slot.status !== 'available'
                                                    }"
                                                class="w-full flex flex-col items-center justify-center p-3.5 rounded-2xl transition-all duration-150 cursor-pointer">
                                                <span class="text-sm font-bold" x-text="slot.time"></span>
                                                <template x-if="slot.status === 'booked'">
                                                    <span class="text-[10px] font-medium text-rose-500 mt-0.5">Penuh</span>
                                                </template>
                                                <template x-if="slot.status === 'passed'">
                                                    <span class="text-[10px] font-medium text-zinc-400 mt-0.5">Lewat</span>
                                                </template>
                                                <template x-if="slot.status === 'off'">
                                                    <span class="text-[10px] font-medium text-zinc-400 mt-0.5">Di Luar Shift</span>
                                                </template>
                                            </button>
                                        </div>
                                    </template>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>

                <!-- Right Column (4 cols): Summary -->
                <div class="lg:col-span-4 space-y-6">

                    <!-- Ringkasan Booking Card (Light Theme) -->
                    <div
                        class="bg-white rounded-3xl p-6 relative overflow-hidden text-[#16151A] border border-[#E5E7EB] shadow-[0_4px_12px_rgba(0,0,0,0.04)] space-y-5">
                        <div
                            class="absolute -top-12 -right-12 w-44 h-44 bg-orange-400/15 rounded-full blur-3xl pointer-events-none">
                        </div>

                        <div class="flex items-center justify-between gap-2">
                            <h3 class="text-base font-extrabold text-[#16151A] font-poppins">
                                Ringkasan Booking
                            </h3>
                        </div>

                        <div class="space-y-4 pt-1 text-xs">
                            <!-- Nama PT / Pelatih -->
                            <div class="flex items-start gap-2.5">
                                <div>
                                    <div class="text-[#565A66] text-[11px]">Personal Trainer</div>
                                    <div class="font-bold text-[#16151A] text-xs mt-0.5">
                                        {{ $trainer?->name ?? 'Belum ada pelatih' }}
                                    </div>
                                </div>
                            </div>

                            <!-- Tanggal Latihan -->
                            <div class="flex items-start gap-2.5">
                                <div>
                                    <div class="text-[#565A66] text-[11px]">Tanggal Latihan</div>
                                    <div class="font-bold text-[#16151A] text-xs mt-0.5"
                                        x-text="formattedSelectedDate || selectedDate || 'Pilih tanggal'"></div>
                                </div>
                            </div>

                            <!-- Jam Sesi -->
                            <div class="flex items-start gap-2.5">
                                <div>
                                    <div class="text-[#565A66] text-[11px]">Jam Sesi</div>
                                    <div class="font-bold text-[#FF5722] text-xs mt-0.5"
                                        x-text="selectedSlot ? (selectedSlot + ' - ' + endSlotTime + ' WIB (' + durationMinutes + ' Menit)') : 'Pilih slot jam'">
                                    </div>
                                </div>
                            </div>

                            <!-- Sisa Kuota Sesi -->
                            <div class="pt-3 border-t border-[#E5E7EB] flex items-center justify-between">
                                <span class="text-[#565A66] text-[11px]">Sisa Kuota Sesi</span>
                                <span class="font-bold text-[#16151A] text-xs">
                                    <span class="text-[#FF5722]">{{ $quota->remaining_sessions ?? 0 }}</span> /
                                    {{ $quota->total_sessions ?? 0 }} Sesi
                                </span>
                            </div>
                        </div>

                        @php
                            $canBookSession = $quota && $quota->status === 'active' && !$quota->isExpired() && $quota->remaining_sessions > 0;
                        @endphp

                        @if (!$canBookSession)
                            <div
                                class="mb-3 p-3 bg-red-50 border border-red-200 rounded-xl text-xs text-red-700 flex items-center gap-2">
                                <svg class="w-4 h-4 shrink-0 text-red-500" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                                <span>Sisa kuota sesi PT Anda kosong. Tidak dapat melakukan booking sesi.</span>
                            </div>
                        @endif

                        <!-- Form Submit -->
                        <form method="POST" action="{{ route('pt-sessions.store') }}" class="pt-2 space-y-4">
                            @csrf
                            <input type="hidden" name="trainer_id" :value="trainerId">
                            <input type="hidden" name="session_date" :value="selectedDate">
                            <input type="hidden" name="start_time" :value="selectedSlot">

                            <div class="space-y-1.5">
                                <label for="notes" class="block text-xs font-bold text-[#16151A]">
                                    Catatan untuk Pelatih <span class="text-[#565A66] font-normal">(Opsional)</span>
                                </label>
                                <textarea id="notes" name="notes" rows="2"
                                    placeholder="Contoh: Fokus latihan teknik dasar dan mobilitas bahu..."
                                    class="w-full p-3 rounded-2xl bg-white border border-[#E5E7EB] text-xs text-[#16151A] placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#FF5722] shadow-xs">{{ old('notes') }}</textarea>
                            </div>

                            <button type="submit"
                                :disabled="!selectedDate || !selectedSlot || {{ $canBookSession ? 'false' : 'true' }}"
                                :class="{
                                        'bg-[#FF5722] hover:bg-[#E64A19] text-white shadow-lg shadow-orange-500/25 cursor-pointer': selectedDate && selectedSlot && {{ $canBookSession ? 'true' : 'false' }},
                                        'bg-gray-100 text-[#565A66]/60 border border-[#E5E7EB] cursor-not-allowed': !selectedDate || !selectedSlot || {{ $canBookSession ? 'false' : 'true' }}
                                    }"
                                class="w-full py-3.5 rounded-full font-bold uppercase tracking-wider text-xs transition-all duration-200 flex items-center justify-center gap-2">
                                <span>Konfirmasi Booking Sesi</span>
                            </button>
                        </form>
                    </div>

                </div>
            </div>

        </div>
    </div>

    <!-- Alpine Script -->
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

        function ptBooking(config) {
            return {
                trainerId: config.trainerId,
                selectedDate: config.initialDate,
                durationMinutes: Number(config.durationMinutes || 60),
                selectedSlot: '',
                isLoadingSlots: false,
                isLoadingAvailability: true,
                calendarView: 'month',
                currentViewDate: parseLocalDate(config.initialDate),
                monthDays: [],
                availabilityMap: {},
                dateStrip: [],
                slots: { morning: [], afternoon: [], evening: [] },
                formattedSelectedDate: '',
                endSlotTime: '',
                currentMonthYear: '',

                async init() {
                    this.generateMonthGrid();
                    await Promise.all([
                        this.fetchMonthAvailability(),
                        this.fetchAvailability(this.selectedDate)
                    ]);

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
                    const startDayOfWeek = startOfMonth.getDay(); // 0 is Sun

                    const endOfMonth = new Date(year, month + 1, 0);

                    const totalCells = (startDayOfWeek + endOfMonth.getDate() <= 35) ? 35 : 42;
                    const days = [];
                    const todayStr = formatLocalDate(new Date());

                    for (let i = 0; i < totalCells; i++) {
                        const d = new Date(year, month, (1 - startDayOfWeek) + i);
                        const dateStr = formatLocalDate(d);
                        const isCurrentMonth = d.getMonth() === month;
                        const isToday = dateStr === todayStr;
                        const isPast = dateStr < todayStr;

                        days.push({
                            date: dateStr,
                            dayNum: d.getDate(),
                            isCurrentMonth,
                            isToday,
                            isPast,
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
                        console.error('Failed fetching month availability', e);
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
                    const todayStr = formatLocalDate(new Date());
                    this.selectDate(todayStr);
                },

                async fetchAvailability(startDate) {
                    if (!this.trainerId) return;
                    const dateToUse = startDate || config.initialDate;
                    try {
                        const url = `${config.availabilityUrl}?trainer_id=${this.trainerId}&start_date=${dateToUse}&days=7`;
                        const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
                        if (res.ok) {
                            const data = await res.json();
                            this.dateStrip = data.days || [];
                        }
                    } catch (e) {
                        console.error('Failed fetching availability', e);
                    }
                },

                async fetchSlots(date) {
                    if (!date || !this.trainerId) return;
                    this.isLoadingSlots = true;
                    try {
                        const url = `${config.slotsUrl}?trainer_id=${this.trainerId}&date=${date}`;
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
                        console.error('Failed fetching slots', e);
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
                    const [h, m] = time.split(':').map(Number);
                    const totalMinutes = (h * 60 + m + this.durationMinutes) % (24 * 60);
                    const endH = String(Math.floor(totalMinutes / 60)).padStart(2, '0');
                    const endM = String(totalMinutes % 60).padStart(2, '0');
                    this.endSlotTime = `${endH}:${endM}`;
                }
            };
        }
    </script>
</x-member-layout>