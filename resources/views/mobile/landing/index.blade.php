{{--
|--------------------------------------------------------------------------
| FitCore Athletic - Mobile UI
|--------------------------------------------------------------------------
| ROLE         : GUEST / PUBLIK (Non-Authenticated)
| MODUL        : Mobile Landing Page Publik
| FILE         : resources/views/mobile/landing/index.blade.php
| LAYOUT       : layouts/mobile-guest.blade.php
| AKSES ROUTE  : /m
| TEMA         : Light Theme (Canvas #F6F6F7, Surface #FFFFFF, Accent #FF5722)
|--------------------------------------------------------------------------
--}}

<x-layouts.mobile-guest title="FitCore Athletic - Mobile" active-tab="home">

    <div class="px-4 py-5 space-y-6">

        <!-- 1. HERO BANNER MOBILE -->
        <div class="overflow-hidden bg-white rounded-2xl text-[#16151A] shadow-[0_4px_16px_rgba(0,0,0,0.06)] border border-[#E5E7EB]">
            <div class="relative aspect-[16/9] bg-[#F6F6F7]">
                <img
                    src="{{ asset('images/membership-card/background.jpg') }}"
                    alt="Studio FitCore SCBD"
                    class="w-full h-full object-cover opacity-90"
                >
                <div class="absolute inset-0 bg-gradient-to-t from-[#16151A]/80 via-transparent to-transparent"></div>
                <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full bg-emerald-500 text-white text-[10px] font-bold">
                    Buka 24/7
                </span>
                <div class="absolute bottom-3 left-4 text-white">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-orange-300">FITCORE SCBD ARENA</span>
                </div>
            </div>

            <div class="p-5 space-y-3">
                <h1 class="font-poppins font-black text-2xl tracking-tight leading-tight text-[#16151A]">
                    TRANSFORMASI TOTAL <br>
                    <span class="text-[#FF5722]">KEKUATAN ANDA</span>
                </h1>

                <p class="text-xs text-[#565A66] leading-relaxed font-normal">
                    Peralatan terkalibrasi, pelatih bersertifikasi CSCS/NASM, check-in QR, dan booking sesi PT digital 24 jam.
                </p>

                <div class="pt-1 flex flex-col gap-2.5">
                    <a href="{{ route('mobile.landing.packages') }}" class="w-full py-3 rounded-full bg-[#FF5722] hover:bg-[#E64A19] text-white text-xs font-bold text-center shadow-md shadow-orange-500/20 active:scale-98 transition">
                        Pilih Paket Membership
                    </a>
                    <a href="{{ route('mobile.landing.trainers') }}" class="w-full py-2.5 rounded-full bg-white hover:bg-gray-50 text-[#16151A] text-xs font-bold text-center border border-[#E5E7EB] hover:border-[#FF5722] hover:text-[#FF5722] shadow-xs active:scale-98 transition">
                        Lihat Pelatih PT
                    </a>
                </div>
            </div>
        </div>

        <!-- 2. METRICS BANNER 2x2 GRID (DATA FAKTUAL) -->
        <div class="grid grid-cols-2 gap-3">
            <div class="bg-white rounded-2xl p-4 border border-[#E5E7EB] shadow-[0_4px_12px_rgba(0,0,0,0.06)] text-center">
                <span class="font-poppins font-black text-2xl text-[#16151A]">24/7</span>
                <p class="text-[11px] font-bold text-[#565A66] mt-0.5">Akses Studio</p>
            </div>
            <div class="bg-white rounded-2xl p-4 border border-[#E5E7EB] shadow-[0_4px_12px_rgba(0,0,0,0.06)] text-center">
                <span class="font-poppins font-black text-2xl text-[#FF5722]">{{ $totalTrainers ?? $trainers->count() }}</span>
                <p class="text-[11px] font-bold text-[#565A66] mt-0.5">Pelatih Aktif</p>
            </div>
            <div class="bg-white rounded-2xl p-4 border border-[#E5E7EB] shadow-[0_4px_12px_rgba(0,0,0,0.06)] text-center">
                <span class="font-poppins font-black text-2xl text-[#16151A]">QR Pass</span>
                <p class="text-[11px] font-bold text-[#565A66] mt-0.5">Check-in Digital</p>
            </div>
            <div class="bg-white rounded-2xl p-4 border border-[#E5E7EB] shadow-[0_4px_12px_rgba(0,0,0,0.06)] text-center">
                <span class="font-poppins font-black text-2xl text-[#16151A]">{{ ($totalMembershipPackages ?? $packages->count()) + ($totalPtPackages ?? 0) }}</span>
                <p class="text-[11px] font-bold text-[#565A66] mt-0.5">Pilihan Paket</p>
            </div>
        </div>

        <!-- 3. KEUNGGULAN GYM -->
        <div class="space-y-3">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-[10px] font-bold text-[#FF5722] uppercase tracking-wider">KEUNGGULAN</span>
                    <h2 class="font-poppins font-bold text-lg text-[#16151A]">Kenapa FitCore?</h2>
                </div>
            </div>

            <div class="space-y-3">
                <!-- Item 1 -->
                <div class="bg-white rounded-2xl p-4 border border-[#E5E7EB] shadow-[0_4px_12px_rgba(0,0,0,0.06)] flex items-start gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-orange-50 text-[#FF5722] flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
                    </div>
                    <div>
                        <h3 class="font-poppins font-bold text-sm text-[#16151A]">Peralatan Hammer &amp; Eleiko</h3>
                        <p class="text-xs text-[#565A66] mt-0.5 leading-relaxed">Peralatan beban standar kejuaraan dunia dengan kalibrasi presisi.</p>
                    </div>
                </div>

                <!-- Item 2 -->
                <div class="bg-white rounded-2xl p-4 border border-[#E5E7EB] shadow-[0_4px_12px_rgba(0,0,0,0.06)] flex items-start gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-orange-50 text-[#FF5722] flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                    </div>
                    <div>
                        <h3 class="font-poppins font-bold text-sm text-[#16151A]">Trainer Lisensi NASM / CSCS</h3>
                        <p class="text-xs text-[#565A66] mt-0.5 leading-relaxed">Bimbingan intensif dari pelatih berstandar internasional.</p>
                    </div>
                </div>

                <!-- Item 3 -->
                <div class="bg-white rounded-2xl p-4 border border-[#E5E7EB] shadow-[0_4px_12px_rgba(0,0,0,0.06)] flex items-start gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-orange-50 text-[#FF5722] flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                    </div>
                    <div>
                        <h3 class="font-poppins font-bold text-sm text-[#16151A]">Sauna &amp; Ice Bath Plunge</h3>
                        <p class="text-xs text-[#565A66] mt-0.5 leading-relaxed">Fasilitas pemulihan tubuh lengkap untuk hasil maksimal.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- 4. PAKET TERPOPULER PREVIEW -->
        <div class="space-y-3 pt-2">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-[10px] font-bold text-[#FF5722] uppercase tracking-wider">PAKET PILIHAN</span>
                    <h2 class="font-poppins font-bold text-lg text-[#16151A]">Paket Membership</h2>
                </div>
                <a href="{{ route('mobile.landing.packages') }}" class="text-xs font-bold text-[#FF5722]">Lihat Semua</a>
            </div>

            <x-membership.pricing-carousel
                :packages="$packages"
                :is-mobile="true"
                :show-header="false"
                footnote="*Geser kartu ke samping untuk melihat paket lainnya"
            />
        </div>

        <!-- 5. PELATIH PREVIEW -->
        <div class="space-y-3 pt-2">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-[10px] font-bold text-[#FF5722] uppercase tracking-wider">TIM COACH</span>
                    <h2 class="font-poppins font-bold text-lg text-[#16151A]">Personal Trainer</h2>
                </div>
                <div class="flex items-center gap-2.5">
                    <a href="{{ route('mobile.landing.pt-pricing') }}" class="text-xs font-bold text-[#565A66] hover:text-[#FF5722]">Harga Sesi</a>
                    <a href="{{ route('mobile.landing.trainers') }}" class="text-xs font-bold text-[#FF5722]">Lihat Semua</a>
                </div>
            </div>

            <x-trainer.carousel :trainers="$trainers" :is-mobile="true" />
        </div>

        <!-- 6. FAQ ACCORDION -->
        <div class="space-y-3 pt-2" x-data="{ openFaq: null }">
            <div>
                <span class="text-[10px] font-bold text-[#FF5722] uppercase tracking-wider">INFORMASI UMUM</span>
                <h2 class="font-poppins font-bold text-lg text-[#16151A]">Tanya Jawab (FAQ)</h2>
            </div>

            <div class="space-y-2">
                <!-- FAQ 1 -->
                <div class="bg-white rounded-2xl border border-[#E5E7EB] overflow-hidden">
                    <button type="button" @click="openFaq = openFaq === 1 ? null : 1" class="w-full p-4 text-left flex items-center justify-between text-xs font-bold text-[#16151A]">
                        <span>Apakah ada biaya joining fee?</span>
                        <svg class="w-3.5 h-3.5 text-[#FF5722] transition" :class="openFaq === 1 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                    </button>
                    <div x-cloak x-show="openFaq === 1" class="px-4 pb-4 text-xs text-[#565A66] leading-relaxed border-t border-[#E5E7EB]/50 pt-2">
                        Tidak ada biaya tersembunyi. Seluruh harga paket yang tertera sudah termasuk biaya pendaftaran dan akses fasilitas penuh.
                    </div>
                </div>

                <!-- FAQ 2 -->
                <div class="bg-white rounded-2xl border border-[#E5E7EB] overflow-hidden">
                    <button type="button" @click="openFaq = openFaq === 2 ? null : 2" class="w-full p-4 text-left flex items-center justify-between text-xs font-bold text-[#16151A]">
                        <span>Bagaimana cara booking sesi PT?</span>
                        <svg class="w-3.5 h-3.5 text-[#FF5722] transition" :class="openFaq === 2 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                    </button>
                    <div x-cloak x-show="openFaq === 2" class="px-4 pb-4 text-xs text-[#565A66] leading-relaxed border-t border-[#E5E7EB]/50 pt-2">
                        Setelah memiliki akun member dan kuota sesi PT aktif, Anda dapat memilih trainer di menu Sesi PT dan menentukan jam latihan yang tersedia secara digital.
                    </div>
                </div>

                <!-- FAQ 3 -->
                <div class="bg-white rounded-2xl border border-[#E5E7EB] overflow-hidden">
                    <button type="button" @click="openFaq = openFaq === 3 ? null : 3" class="w-full p-4 text-left flex items-center justify-between text-xs font-bold text-[#16151A]">
                        <span>Apakah pemula boleh bergabung?</span>
                        <svg class="w-3.5 h-3.5 text-[#FF5722] transition" :class="openFaq === 3 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                    </button>
                    <div x-cloak x-show="openFaq === 3" class="px-4 pb-4 text-xs text-[#565A66] leading-relaxed border-t border-[#E5E7EB]/50 pt-2">
                        Sangat boleh! Instruktur kami siap membantu pemula mempelajari teknik angkat beban yang benar dan aman sejak hari pertama.
                    </div>
                </div>
            </div>
        </div>

        <!-- 7. BOTTOM CTA CARD -->
        <div class="bg-gradient-to-tr from-orange-50 to-amber-50 rounded-2xl p-6 text-center space-y-3 border border-orange-200/80 shadow-[0_4px_12px_rgba(0,0,0,0.04)]">
            <h3 class="font-poppins font-black text-xl text-[#16151A]">Mulai Latihan Hari Ini</h3>
            <p class="text-xs text-[#565A66] leading-relaxed">Pilih paket dan nikmati fasilitas kelas dunia di FitCore Athletic.</p>
            <div class="pt-2">
                <a href="{{ route('mobile.login') }}" class="block w-full py-3 rounded-full bg-[#FF5722] hover:bg-[#E64A19] text-white text-xs font-bold shadow-md shadow-orange-500/25 active:scale-98 transition">
                    Masuk atau Daftar
                </a>
            </div>
        </div>

    </div>

</x-layouts.mobile-guest>