{{--
|--------------------------------------------------------------------------
| FitCore Athletic - Web Desktop UI
|--------------------------------------------------------------------------
| ROLE         : GUEST / PUBLIK (Non-Authenticated)
| MODUL        : Daftar Harga Sesi Personal Trainer Publik
| FILE         : resources/views/landing/pt-pricing.blade.php
| LAYOUT       : layouts/public.blade.php
| AKSES ROUTE  : /pt-pricing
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

<x-layouts.public title="Daftar Harga Sesi Personal Trainer - FitCore Athletic" active-tab="pt-pricing">

    <div class="py-16 bg-[#F6F6F7]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- 1. HEADER SECTION -->
            <div class="text-center max-w-3xl mx-auto mb-14">
                <h1 class="font-poppins font-extrabold text-3xl sm:text-4xl lg:text-[42px] text-[#16151A] tracking-tight leading-[1.15]">
                    Paket &amp; Harga Sesi Personal Trainer
                </h1>
                <p class="text-[#565A66] text-sm sm:text-base mt-4 leading-relaxed font-normal">
                    Pilih kuota sesi latihan privat 1-on-1 bersama pelatih FitCore untuk koreksi teknik, program latihan terstruktur, dan pantauan progres.
                </p>

                <!-- Tombol Navigasi Cepat ke Profil Pelatih & Membership -->
                <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
                    <a href="{{ route('landing.trainers') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-white hover:bg-gray-50 border border-[#E5E7EB] text-xs font-bold text-[#16151A] hover:text-[#FF5722] shadow-2xs transition">
                        <svg class="w-4 h-4 text-[#FF5722]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        <span>Lihat Profil Pelatih Kami</span>
                    </a>
                    <a href="{{ route('landing.packages') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-white hover:bg-gray-50 border border-[#E5E7EB] text-xs font-bold text-[#565A66] hover:text-[#16151A] shadow-2xs transition">
                        <span>Paket Membership Gym</span>
                    </a>
                </div>
            </div>

            <!-- 2. GRID PAKET SESI PT -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8 items-stretch mb-10">
                @forelse ($ptPackages as $pkg)
                    @php
                        $isPopular = ((int) $pkg->pt_session_count === 16);
                        $perSession = $pkg->pt_session_count > 0 ? round($pkg->price / $pkg->pt_session_count) : $pkg->price;
                    @endphp
                    <div class="bg-white rounded-3xl p-6 sm:p-7 flex flex-col justify-between relative transition-all duration-300 {{ $isPopular ? 'border-2 border-[#FF5722] shadow-[0_12px_36px_rgba(255,87,34,0.14)]' : 'border border-[#E5E7EB] shadow-[0_4px_12px_rgba(0,0,0,0.04)] hover:shadow-lg hover:border-[#FF5722]/40' }}">
                        @if ($isPopular)
                            <div class="absolute -top-3.5 right-6 bg-[#FF5722] text-white text-[11px] font-black tracking-wider uppercase px-3.5 py-1 rounded-full shadow-sm">
                                Populer
                            </div>
                        @endif

                        <div>
                            <!-- Header Baris Sesi & Masa Aktif -->
                            <div class="flex flex-wrap items-baseline justify-between gap-2">
                                <div class="flex items-baseline">
                                    <span class="font-poppins text-4xl sm:text-5xl font-extrabold tracking-tight text-[#FF5722]">
                                        {{ $pkg->pt_session_count }}
                                    </span>
                                    <span class="font-poppins text-base sm:text-xl font-bold ml-1.5 text-[#FF5722]">
                                        Sesi
                                    </span>
                                </div>
                                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-[#F6F6F7] border border-[#E5E7EB] text-[#565A66] text-xs font-bold shrink-0">
                                    Masa Aktif {{ $pkg->validity_days }} Hari
                                </span>
                            </div>

                            <!-- Nama Paket -->
                            <div class="mt-1.5">
                                <span class="text-xs font-bold text-[#565A66] uppercase tracking-wider">
                                    {{ $pkg->name }}
                                </span>
                            </div>

                            <!-- Total Harga Resmi -->
                            <div class="mt-4">
                                <span class="text-[11px] font-semibold text-[#565A66] block">Total Paket</span>
                                <div class="font-poppins text-lg font-extrabold text-[#16151A] mt-0.5">
                                    Rp {{ number_format($pkg->price, 0, ',', '.') }}
                                </div>
                            </div>

                            <hr class="my-5 border-[#E5E7EB]">

                            <!-- Harga Per Sesi -->
                            <div>
                                <div class="font-poppins text-2xl font-extrabold text-[#16151A] tracking-tight">
                                    Rp {{ number_format($perSession, 0, ',', '.') }}
                                </div>
                                <div class="text-xs text-[#565A66] font-semibold mt-0.5">
                                    / Sesi
                                </div>
                            </div>

                            <!-- Accordion Interaktif Layanan Termasuk -->
                            <div class="mt-5" x-data="{ openBenefits: false }">
                                <button type="button" @click="openBenefits = !openBenefits" class="w-full flex items-center justify-between py-2 px-3 rounded-xl bg-[#F6F6F7] hover:bg-gray-100 border border-[#E5E7EB] text-xs font-bold text-[#565A66] hover:text-[#16151A] transition">
                                    <span class="flex items-center gap-1.5">
                                        <svg class="w-3.5 h-3.5 text-[#FF5722]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <span>Layanan Termasuk</span>
                                    </span>
                                    <svg class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180': openBenefits }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>

                                <div x-show="openBenefits" x-collapse x-cloak class="mt-2 space-y-2 text-xs text-[#565A66] bg-[#F6F6F7]/80 p-3.5 rounded-xl border border-[#E5E7EB]">
                                    <div class="flex items-start gap-2">
                                        <span class="text-[#FF5722] font-black shrink-0">✓</span>
                                        <span>Pendampingan 1-on-1 ({{ $sessionDuration }} Menit / Sesi)</span>
                                    </div>
                                    <div class="flex items-start gap-2">
                                        <span class="text-[#FF5722] font-black shrink-0">✓</span>
                                        <span>Bebas Memilih Pelatih FitCore yang Tersedia</span>
                                    </div>
                                    <div class="flex items-start gap-2">
                                        <span class="text-[#FF5722] font-black shrink-0">✓</span>
                                        <span>Atur Jadwal Booking Sesi PT Secara Online</span>
                                    </div>
                                    <div class="flex items-start gap-2">
                                        <span class="text-[#FF5722] font-black shrink-0">✓</span>
                                        <span>Riwayat &amp; Evaluasi Latihan di Portal Member</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- CTA Button -->
                        <div class="mt-6">
                            @auth
                                @if (auth()->user()->role === 'member')
                                    <a href="{{ route('member.pt-packages.select-trainer', ['package_id' => $pkg->id]) }}"
                                       class="block w-full py-3.5 rounded-xl text-center text-xs sm:text-sm font-extrabold {{ $isPopular ? 'bg-[#FF5722] hover:bg-[#E64A19] text-white shadow-md shadow-[#FF5722]/25' : 'bg-[#F6F6F7] hover:bg-[#FF5722] text-[#16151A] hover:text-white border border-[#E5E7EB] hover:border-[#FF5722]' }} transition active:scale-[0.99]">
                                        Pilih Paket Sesi Ini
                                    </a>
                                @else
                                    <span class="block w-full py-3.5 rounded-xl text-center text-xs sm:text-sm font-bold bg-[#F6F6F7] text-[#565A66] border border-[#E5E7EB] cursor-default">
                                        Khusus Akun Member
                                    </span>
                                @endif
                            @else
                                <a href="{{ route('login', ['redirect' => route('member.pt-packages.select-trainer', ['package_id' => $pkg->id])]) }}"
                                   class="block w-full py-3.5 rounded-xl text-center text-xs sm:text-sm font-extrabold {{ $isPopular ? 'bg-[#FF5722] hover:bg-[#E64A19] text-white shadow-md shadow-[#FF5722]/25' : 'bg-[#F6F6F7] hover:bg-[#FF5722] text-[#16151A] hover:text-white border border-[#E5E7EB] hover:border-[#FF5722]' }} transition active:scale-[0.99]">
                                    Pilih Paket Sesi Ini
                                </a>
                            @endauth
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-12 bg-white rounded-2xl border border-[#E5E7EB] p-8">
                        <p class="text-sm font-semibold text-[#565A66]">Saat ini belum ada paket sesi PT yang aktif.</p>
                    </div>
                @endforelse
            </div>

            <!-- Catatan Ketentuan Pembelian Paket PT -->
            <div class="mb-8 rounded-2xl bg-white border border-[#E5E7EB] px-6 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs text-[#565A66]">
                <p>
                    <span class="font-bold text-[#16151A]">Ketentuan Pembelian:</span>
                    Pembelian paket sesi PT memerlukan membership gym yang aktif dengan sisa masa berlaku minimal sesuai masa aktif paket PT yang dipilih.
                </p>
                <a href="{{ route('landing.packages') }}" class="font-bold text-[#FF5722] hover:underline shrink-0">
                    Lihat Paket Membership &rarr;
                </a>
            </div>

            <!-- 3. FOOTER INFO BANNER -->
            <div class="bg-white rounded-2xl p-8 sm:p-10 border border-[#E5E7EB] shadow-[0_4px_12px_rgba(0,0,0,0.06)] flex flex-col md:flex-row items-center justify-between gap-6">
                <div class="space-y-1.5 text-center md:text-left">
                    <h3 class="font-poppins font-extrabold text-lg sm:text-xl text-[#16151A]">Butuh Informasi Lebih Lanjut?</h3>
                    <p class="text-xs text-[#565A66]">
                        Konsultasikan pilihan paket sesi PT yang sesuai dengan kebutuhan latihan Anda melalui WhatsApp FitCore.
                    </p>
                </div>
                <div class="flex items-center gap-3 shrink-0">
                    <a href="https://wa.me/{{ $waDigits }}" target="_blank" class="px-6 py-3 rounded-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-md transition flex items-center gap-2">
                        <span>Hubungi via WhatsApp</span>
                    </a>
                </div>
            </div>

        </div>
    </div>

</x-layouts.public>
