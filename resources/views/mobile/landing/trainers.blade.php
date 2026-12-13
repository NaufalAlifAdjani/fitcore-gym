{{--
|--------------------------------------------------------------------------
| FitCore Athletic - Mobile UI
|--------------------------------------------------------------------------
| ROLE         : GUEST / PUBLIK (Non-Authenticated)
| MODUL        : Mobile Profil Pelatih Personal Trainer Publik
| FILE         : resources/views/mobile/landing/trainers.blade.php
| LAYOUT       : layouts/mobile-guest.blade.php
| AKSES ROUTE  : /m/trainers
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

<x-layouts.mobile-guest title="Pelatih Personal Trainer - FitCore Mobile" active-tab="trainers">

    <div class="px-4 py-5 space-y-5">

        <!-- Header Ringkas -->
        <div class="space-y-2">
            <h1 class="font-poppins font-extrabold text-2xl tracking-tight text-[#16151A]">Personal Trainer</h1>
            <p class="text-xs text-[#565A66] leading-relaxed">
                Bimbingan intensif dari tim pelatih FitCore untuk teknik yang tepat, terukur, dan aman.
            </p>
            <div class="pt-1">
                <a href="{{ route('mobile.landing.pt-pricing') }}" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-white border border-[#E5E7EB] text-xs font-bold text-[#FF5722] hover:bg-orange-50 shadow-2xs transition">
                    <span>Lihat Daftar Harga Sesi PT</span>
                </a>
            </div>
        </div>

        <!-- Grid 2x2 Daftar Pelatih -->
        <div class="grid grid-cols-2 gap-3 w-full">
            @forelse ($trainers as $trainer)
                @php
                    $cFirstName = strtolower(explode(' ', trim(str_replace('Coach ', '', $trainer->name)))[0]);
                    $cPhoto = file_exists(public_path("images/trainers/coach-{$cFirstName}.jpg"))
                        ? asset("images/trainers/coach-{$cFirstName}.jpg")
                        : $trainer->avatar_url;
                    $experienceYears = (int) ($trainer->trainerProfile?->experience ?? 0);
                    $scheduleSummary = $trainer->getWorkingScheduleSummary();
                @endphp
                <div class="rounded-2xl overflow-hidden border border-[#E5E7EB] bg-white shadow-[0_4px_12px_rgba(0,0,0,0.06)] flex flex-col group">
                    <!-- 1. Foto PT -->
                    <div class="w-full aspect-[4/3] bg-[#F6F6F7] relative overflow-hidden flex items-center justify-center">
                        @if ($cPhoto)
                            <img src="{{ $cPhoto }}"
                                 alt="{{ $trainer->name }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                                 loading="lazy">
                        @else
                            <div class="w-full h-full bg-gradient-to-b from-[#F6F6F7] to-[#EDEFF2] flex flex-col items-center justify-center text-[#565A66] p-3">
                                <svg class="w-8 h-8 text-[#9CA3AF] mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                <span class="text-[10px] font-semibold tracking-wider uppercase text-[#565A66]">Foto PT</span>
                            </div>
                        @endif
                    </div>

                    <!-- 2. Data Pelatih -->
                    <div class="p-3 bg-white flex-1 flex flex-col justify-between space-y-2 border-t border-[#E5E7EB]/60">
                        <div class="space-y-1">
                            <!-- Nama -->
                            <h2 class="font-poppins font-extrabold text-xs text-[#16151A] leading-snug line-clamp-1">
                                {{ $trainer->name }}
                            </h2>

                            <!-- Specialization -->
                            <div class="text-[10px] font-bold text-[#FF5722] leading-tight line-clamp-1">
                                {{ $trainer->trainerProfile?->specialization ?? 'Strength & Conditioning' }}
                            </div>

                            <!-- Experience & Shift -->
                            <div class="space-y-1 pt-0.5">
                                @if ($experienceYears > 0)
                                    <div class="text-[10px] font-semibold text-[#565A66] flex items-center gap-1">
                                        <svg class="w-3 h-3 text-[#FF5722] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <span class="truncate">{{ $experienceYears }}+ Thn</span>
                                    </div>
                                @endif
                                <div class="text-[9px] font-semibold text-[#565A66] truncate">
                                    {{ $scheduleSummary['periods_label'] }}
                                </div>
                            </div>

                            <!-- Bio -->
                            <p class="text-[10px] text-[#565A66] leading-relaxed line-clamp-2 pt-0.5">
                                {{ $trainer->trainerProfile?->bio ?? 'Mendampingi program kekuatan, hipertrofi, dan koreksi teknik latihan sesuai kebutuhan member.' }}
                            </p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-2 bg-white rounded-2xl p-6 text-center border border-[#E5E7EB]">
                    <p class="text-xs text-[#565A66]">Belum ada pelatih aktif terdaftar saat ini.</p>
                </div>
            @endforelse
        </div>

        <!-- Banner Lanjutan ke Harga Sesi PT & WhatsApp -->
        <div class="bg-white rounded-2xl p-4 border border-[#E5E7EB] space-y-3">
            <div class="space-y-1">
                <span class="text-xs font-bold text-[#16151A] block">Tertarik Mulai Sesi Privat?</span>
                <p class="text-[11px] text-[#565A66] leading-relaxed">
                    Cek paket sesi PT yang tersedia atau hubungi admin studio melalui WhatsApp.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-3 pt-1">
                <a href="{{ route('mobile.landing.pt-pricing') }}" class="text-xs font-bold text-[#FF5722]">
                    Lihat Harga Sesi PT &rarr;
                </a>
                <a href="https://wa.me/{{ $waDigits }}" target="_blank" class="px-3.5 py-1.5 rounded-full bg-emerald-600 text-white text-[11px] font-bold">
                    WhatsApp Studio
                </a>
            </div>
        </div>

    </div>

</x-layouts.mobile-guest>
