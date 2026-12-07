{{--
|--------------------------------------------------------------------------
| FitCore Athletic - Web Desktop UI
|--------------------------------------------------------------------------
| ROLE         : GUEST / PUBLIK (Non-Authenticated)
| MODUL        : Profil Pelatih Personal Trainer Publik
| FILE         : resources/views/landing/trainers.blade.php
| LAYOUT       : layouts/public.blade.php
| AKSES ROUTE  : /trainers
| TEMA         : Light Theme (Canvas #F6F6F7, Surface #FFFFFF, Accent #FF5722)
|--------------------------------------------------------------------------
--}}

@php
    $studioPhone = \App\Models\Setting::get('gym_phone', '+62 811-9988-771');
    $waDigits = preg_replace('/[^0-9]/', '', $studioPhone) ?: '628119988771';
    if (str_starts_with($waDigits, '0')) {
        $waDigits = '62'.substr($waDigits, 1);
    }
@endphp

<x-layouts.public title="Pelatih Personal Trainer - FitCore Athletic" active-tab="trainers">

    <div class="py-16 bg-[#F6F6F7]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- 1. HEADER SECTION -->
            <div class="text-center max-w-3xl mx-auto mb-14">
                <h1 class="font-poppins font-extrabold text-3xl sm:text-4xl lg:text-[42px] text-[#16151A] tracking-tight leading-[1.15]">
                    Pendampingan Latihan dari Tim Pelatih FitCore
                </h1>
                <p class="text-[#565A66] text-sm sm:text-base mt-4 leading-relaxed font-normal">
                    Pilih pelatih FitCore sesuai spesialisasi dan jadwal latihan Anda untuk pendampingan teknik yang aman dan terukur.
                </p>
                <div class="mt-6 flex justify-center">
                    <a href="{{ route('landing.pt-pricing') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-white hover:bg-orange-50/60 border border-[#E5E7EB] hover:border-[#FF5722] text-xs font-bold text-[#16151A] hover:text-[#FF5722] shadow-xs transition group">
                        <svg class="w-4 h-4 text-[#FF5722]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                        </svg>
                        <span>Lihat Daftar Harga Paket Sesi PT</span>
                    </a>
                </div>
            </div>

            <!-- 2. GRID PELATIH -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8 mb-12">
                @forelse ($trainers as $trainer)
                    @php
                        $cFirstName = strtolower(explode(' ', trim(str_replace('Coach ', '', $trainer->name)))[0]);
                        $cPhoto = file_exists(public_path("images/trainers/coach-{$cFirstName}.jpg"))
                            ? asset("images/trainers/coach-{$cFirstName}.jpg")
                            : $trainer->avatar_url;
                        $experienceYears = (int) ($trainer->trainerProfile?->experience ?? 0);
                        $scheduleSummary = $trainer->getWorkingScheduleSummary();
                    @endphp
                    <div class="rounded-2xl overflow-hidden border border-[#E5E7EB] bg-white shadow-[0_4px_12px_rgba(0,0,0,0.05)] hover:shadow-xl transition-all duration-300 flex flex-col group">
                        <!-- 1. Foto PT -->
                        <div class="w-full aspect-[4/3] bg-[#F6F6F7] relative overflow-hidden flex items-center justify-center">
                            @if ($cPhoto)
                                <img src="{{ $cPhoto }}"
                                     alt="{{ $trainer->name }}"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                                     loading="lazy">
                            @else
                                <div class="w-full h-full bg-gradient-to-b from-[#F6F6F7] to-[#EDEFF2] flex flex-col items-center justify-center text-[#565A66] p-4">
                                    <svg class="w-10 h-10 text-[#9CA3AF] mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                    <span class="text-xs font-semibold tracking-wider uppercase text-[#565A66]">Foto PT</span>
                                </div>
                            @endif
                        </div>

                        <!-- 2. Data Pelatih -->
                        <div class="p-5 sm:p-6 bg-white flex-1 flex flex-col justify-between space-y-3 border-t border-[#E5E7EB]/60">
                            <div class="space-y-1.5">
                                <!-- Nama -->
                                <h3 class="font-poppins font-extrabold text-lg sm:text-xl text-[#16151A] leading-snug">
                                    {{ $trainer->name }}
                                </h3>

                                <!-- Specialization -->
                                <div class="text-xs font-bold text-[#FF5722] tracking-wide">
                                    {{ $trainer->trainerProfile?->specialization ?? 'Strength & Conditioning' }}
                                </div>

                                <!-- Experience & Schedule -->
                                <div class="flex flex-wrap items-center gap-2 pt-1">
                                    @if ($experienceYears > 0)
                                        <span class="inline-flex items-center gap-1 rounded-lg bg-[#F6F6F7] border border-[#E5E7EB]/80 px-2.5 py-1 text-[11px] font-semibold text-[#565A66]">
                                            <svg class="w-3.5 h-3.5 text-[#FF5722] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            <span>{{ $experienceYears }}+ Tahun Pengalaman</span>
                                        </span>
                                    @endif
                                    <span class="inline-flex items-center rounded-lg bg-orange-50 border border-orange-200/70 px-2.5 py-1 text-[11px] font-semibold text-[#FF5722]">
                                        {{ $scheduleSummary['periods_label'] }}
                                    </span>
                                </div>

                                <!-- Bio -->
                                <p class="text-xs text-[#565A66] leading-relaxed line-clamp-3 pt-1">
                                    {{ $trainer->trainerProfile?->bio ?? 'Mendampingi program kekuatan, hipertrofi, dan koreksi teknik latihan sesuai kebutuhan member.' }}
                                </p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-12 bg-white rounded-2xl border border-[#E5E7EB] p-8">
                        <p class="text-sm font-semibold text-[#565A66]">Belum ada pelatih aktif yang terdaftar saat ini.</p>
                    </div>
                @endforelse
            </div>

            <!-- 3. BANNER NAVIGASI LANJUTAN KE SESI PT & WHATSAPP -->
            <div class="bg-white rounded-2xl p-6 sm:p-8 border border-[#E5E7EB] shadow-[0_4px_12px_rgba(0,0,0,0.04)] flex flex-col md:flex-row md:items-center justify-between gap-5">
                <div class="space-y-1">
                    <h3 class="font-poppins font-extrabold text-lg sm:text-xl text-[#16151A]">Siap Memulai Sesi Bersama Pelatih Pilihan Anda?</h3>
                    <p class="text-xs sm:text-sm text-[#565A66]">
                        Cek pilihan kuota sesi PT atau hubungi admin FitCore via WhatsApp untuk informasi ketersediaan jadwal pelatih.
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-3 shrink-0">
                    <a href="{{ route('landing.pt-pricing') }}" class="px-5 py-2.5 rounded-full bg-[#FF5722] hover:bg-[#E64A19] text-white text-xs font-bold transition shadow-xs">
                        Lihat Harga Sesi PT
                    </a>
                    <a href="https://wa.me/{{ $waDigits }}" target="_blank" class="px-5 py-2.5 rounded-full bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition shadow-xs">
                        Hubungi via WhatsApp
                    </a>
                </div>
            </div>

        </div>
    </div>

</x-layouts.public>
