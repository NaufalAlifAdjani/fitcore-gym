{{--
|--------------------------------------------------------------------------
| FitCore Athletic - Mobile UI
|--------------------------------------------------------------------------
| ROLE         : GUEST / PUBLIK (Non-Authenticated)
| MODUL        : Mobile Daftar Harga Sesi Personal Trainer Publik
| FILE         : resources/views/mobile/landing/pt-pricing.blade.php
| LAYOUT       : layouts/mobile-guest.blade.php
| AKSES ROUTE  : /m/pt-pricing
| TEMA         : Light Theme (Canvas #F6F6F7, Surface #FFFFFF, Accent #FF5722)
|--------------------------------------------------------------------------
--}}

@php
    $studioPhone = \App\Models\Setting::get('gym_phone', '+62 811-9988-771');
    $waDigits = preg_replace('/[^0-9]/', '', $studioPhone) ?: '628119988771';
    if (str_starts_with($waDigits, '0')) {
        $waDigits = '62'.substr($waDigits, 1);
    }
    $sessionDuration = (int) \App\Models\Setting::get('pt_session_duration', 60);
@endphp

<x-layouts.mobile-guest title="Harga Sesi PT - FitCore Mobile" active-tab="pt-pricing">

    <div class="px-4 py-5 space-y-5">

        <!-- 1. Header Ringkas -->
        <div class="space-y-1.5">
            <span class="text-[10px] font-bold text-[#FF5722] uppercase tracking-wider">PAKET SESI PRIVAT</span>
            <h1 class="font-poppins font-black text-2xl text-[#16151A]">Harga Sesi PT</h1>
            <p class="text-xs text-[#565A66] leading-relaxed">
                Pilih kuota paket sesi personal trainer untuk pendampingan 1-on-1 bersama pelatih FitCore.
            </p>
        </div>

        <!-- 2. Grid Kartu Paket Sesi PT -->
        <div class="grid grid-cols-2 gap-3 gap-y-5 pt-2 w-full">
            @forelse ($ptPackages as $pkg)
                @php
                    $isPopular = ((int) $pkg->pt_session_count === 16);
                    $perSession = $pkg->pt_session_count > 0 ? round($pkg->price / $pkg->pt_session_count) : $pkg->price;
                @endphp
                <div class="relative bg-white rounded-2xl p-3.5 pt-4 border {{ $isPopular ? 'border-2 border-[#FF5722] shadow-[0_8px_24px_rgba(255,87,34,0.14)]' : 'border-[#E5E7EB] shadow-[0_4px_12px_rgba(0,0,0,0.06)]' }} flex flex-col justify-between">
                    @if ($isPopular)
                        <div class="absolute -top-2.5 right-2.5 bg-[#FF5722] text-white text-[9px] font-black uppercase tracking-wider px-2.5 py-0.5 rounded-full shadow-xs whitespace-nowrap">
                            Populer
                        </div>
                    @endif

                    <div>
                        <!-- Header Sesi -->
                        <div class="flex items-baseline mt-0.5">
                            <span class="text-2xl font-black font-poppins tracking-tight text-[#FF5722]">
                                {{ $pkg->pt_session_count }}
                            </span>
                            <span class="text-xs font-bold ml-1 text-[#FF5722]">
                                Sesi
                            </span>
                        </div>

                        <!-- Nama Paket & Masa Aktif -->
                        <div class="mt-1 space-y-1.5">
                            <span class="text-[11px] font-bold text-[#16151A] uppercase tracking-wide block leading-snug break-words">
                                {{ $pkg->name }}
                            </span>
                            <span class="inline-block px-2 py-0.5 rounded-full bg-[#F6F6F7] border border-[#E5E7EB] text-[#565A66] text-[9px] font-bold">
                                {{ $pkg->validity_days }} Hari
                            </span>
                        </div>

                        <!-- Total Harga Resmi -->
                        <div class="mt-2.5 pt-2 border-t border-[#E5E7EB]">
                            <span class="text-[9px] font-semibold text-[#565A66] block">Total Paket</span>
                            <div class="text-xs font-black text-[#16151A] mt-0.5">
                                Rp {{ number_format($pkg->price, 0, ',', '.') }}
                            </div>
                        </div>

                        <!-- Harga Per Sesi -->
                        <div class="mt-2 p-2 bg-[#F6F6F7] rounded-xl border border-[#E5E7EB]/80 text-center">
                            <div class="text-xs font-black text-[#16151A] tracking-tight">
                                Rp {{ number_format($perSession, 0, ',', '.') }}
                            </div>
                            <div class="text-[9px] text-[#565A66] font-medium">
                                / Sesi
                            </div>
                        </div>

                        <!-- Accordion Interaktif Layanan Termasuk -->
                        <div class="mt-2.5" x-data="{ openBenefits: false }">
                            <button type="button" @click="openBenefits = !openBenefits" class="w-full flex items-center justify-between py-1.5 px-2 rounded-lg bg-[#F6F6F7] hover:bg-gray-100 border border-[#E5E7EB] text-[10px] font-bold text-[#565A66] hover:text-[#16151A] transition">
                                <span class="truncate">Layanan</span>
                                <svg class="w-3 h-3 shrink-0 transition-transform duration-200" :class="{ 'rotate-180': openBenefits }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            <div x-show="openBenefits" x-collapse x-cloak class="mt-1.5 space-y-1 text-[10px] text-[#565A66] bg-[#F6F6F7]/80 p-2 rounded-xl border border-[#E5E7EB] leading-snug">
                                <div class="flex items-start gap-1">
                                    <span class="text-[#FF5722] font-black shrink-0">✓</span>
                                    <span>1-on-1 ({{ $sessionDuration }} Menit / Sesi)</span>
                                </div>
                                <div class="flex items-start gap-1">
                                    <span class="text-[#FF5722] font-black shrink-0">✓</span>
                                    <span>Pilih Pelatih FitCore</span>
                                </div>
                                <div class="flex items-start gap-1">
                                    <span class="text-[#FF5722] font-black shrink-0">✓</span>
                                    <span>Booking Jadwal Online</span>
                                </div>
                                <div class="flex items-start gap-1">
                                    <span class="text-[#FF5722] font-black shrink-0">✓</span>
                                    <span>Pantau Riwayat Latihan</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- CTA Button -->
                    <div class="mt-3 pt-2.5 border-t border-[#E5E7EB]/60">
                        @auth
                            @if (auth()->user()->role === 'member')
                                <a href="{{ route('mobile.member.pt-packages.select-trainer', ['package_id' => $pkg->id]) }}"
                                   class="block w-full py-2 px-2 rounded-xl text-center text-[11px] font-bold {{ $isPopular ? 'bg-[#FF5722] hover:bg-[#E64A19] text-white shadow-sm shadow-orange-500/25' : 'bg-[#F6F6F7] hover:bg-[#FF5722] text-[#16151A] hover:text-white border border-[#E5E7EB] hover:border-[#FF5722]' }} active:scale-98 transition">
                                    Pilih Paket
                                </a>
                            @else
                                <span class="block w-full py-2 px-2 rounded-xl text-center text-[11px] font-bold bg-[#F6F6F7] text-[#565A66] border border-[#E5E7EB]">
                                    Khusus Member
                                </span>
                            @endif
                        @else
                            <a href="{{ route('mobile.login', ['redirect' => route('mobile.member.pt-packages.select-trainer', ['package_id' => $pkg->id])]) }}"
                               class="block w-full py-2 px-2 rounded-xl text-center text-[11px] font-bold {{ $isPopular ? 'bg-[#FF5722] hover:bg-[#E64A19] text-white shadow-sm shadow-orange-500/25' : 'bg-[#F6F6F7] hover:bg-[#FF5722] text-[#16151A] hover:text-white border border-[#E5E7EB] hover:border-[#FF5722]' }} active:scale-98 transition">
                                Pilih Paket
                            </a>
                        @endauth
                    </div>
                </div>
            @empty
                <div class="col-span-2 bg-white rounded-2xl p-6 text-center border border-[#E5E7EB]">
                    <p class="text-xs text-[#565A66]">Saat ini belum ada paket sesi PT yang aktif.</p>
                </div>
            @endforelse
        </div>

        <!-- Catatan Ketentuan Pembelian -->
        <div class="bg-white rounded-2xl p-4 border border-[#E5E7EB] text-[11px] text-[#565A66] leading-relaxed">
            <span class="font-bold text-[#16151A] block mb-0.5">Ketentuan Pembelian Paket PT</span>
            Pembelian paket sesi PT memerlukan membership gym aktif dengan sisa masa berlaku minimal sesuai durasi paket yang dipilih.
        </div>

        <!-- Banner Info Pelatih & WhatsApp -->
        <div class="bg-white rounded-2xl p-4 border border-[#E5E7EB] space-y-3">
            <div class="space-y-1">
                <span class="text-xs font-bold text-[#16151A] block">Ingin Memilih Pelatih Terlebih Dahulu?</span>
                <p class="text-[11px] text-[#565A66] leading-relaxed">
                    Anda juga dapat melihat profil, sertifikasi, dan spesialisasi pelatih kami di katalog pelatih, atau tanya admin via WhatsApp.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-3 pt-1">
                <a href="{{ route('mobile.landing.trainers') }}" class="text-xs font-bold text-[#FF5722]">
                    Lihat Profil Pelatih &rarr;
                </a>
                <a href="https://wa.me/{{ $waDigits }}" target="_blank" class="px-3.5 py-1.5 rounded-full bg-emerald-600 text-white text-[11px] font-bold">
                    WhatsApp Studio
                </a>
            </div>
        </div>

    </div>

</x-layouts.mobile-guest>
