@php
    $studioName = (string) \App\Models\Setting::get('gym_name', 'FitCore Athletic Gym');
    $studioAddress = (string) \App\Models\Setting::get('gym_address', 'Sudirman Central Business District (SCBD) Lot 8, Jakarta Selatan 12190');
    $studioPhone = (string) \App\Models\Setting::get('gym_phone', '+62 811-9988-771');
    $studioEmail = (string) \App\Models\Setting::get('gym_email', 'support@fitcore.test');
    $waDigits = preg_replace('/[^0-9]/', '', $studioPhone) ?: '628119988771';
    if (str_starts_with($waDigits, '0')) {
        $waDigits = '62'.substr($waDigits, 1);
    }
@endphp

<footer class="bg-white border-t border-[#E5E7EB] text-[#565A66] pt-14 pb-8 px-4 sm:px-6 lg:px-8 mt-auto" x-data="{ legalModal: null }">
    <div class="max-w-7xl mx-auto space-y-10">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-8">
            <!-- Brand & Jam Operasional (5 Cols) -->
            <div class="md:col-span-5 space-y-4">
                <a href="{{ route('landing.index') }}" class="inline-flex items-center gap-3">
                    <img src="{{ asset('images/logo/logo.png') }}" alt="{{ $studioName }}" class="h-9 w-auto object-contain">
                </a>

                <p class="text-xs text-[#565A66] leading-relaxed max-w-sm">
                    Pusat latihan kekuatan dan performa berstandar tinggi dengan peralatan terkalibrasi, pelatih bersertifikasi CSCS/NASM, serta layanan digital 24/7.
                </p>

                <!-- Box Jam Operasional Gym -->
                <div class="bg-[#F6F6F7] border border-[#E5E7EB] rounded-2xl p-4 text-xs space-y-2 max-w-sm">
                    <div class="flex items-center gap-2 text-[#16151A] font-bold uppercase tracking-wider text-[11px]">
                        <svg class="w-4 h-4 text-[#FF5722] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>JAM OPERASIONAL STUDIO</span>
                    </div>
                    <div class="flex justify-between border-b border-[#E5E7EB] pb-1.5">
                        <span>Akses Member</span>
                        <span class="font-bold text-emerald-600">24 Jam Nonstop (24/7)</span>
                    </div>
                    <div class="flex justify-between border-b border-[#E5E7EB] pb-1.5">
                        <span>Sesi Personal Trainer</span>
                        <span class="font-bold text-[#16151A]">06:00 – 22:00 WIB</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Hari Libur Nasional</span>
                        <span class="font-bold text-emerald-600">Tetap Buka 24 Jam</span>
                    </div>
                </div>
            </div>

            <!-- Navigasi & Lokasi (3 Cols) -->
            <div class="md:col-span-3 space-y-5">
                <div class="space-y-3">
                    <h4 class="font-poppins font-bold text-xs text-[#16151A] uppercase tracking-wider">Navigasi</h4>
                    <ul class="space-y-2 text-xs text-[#565A66]">
                        <li><a href="{{ route('landing.packages') }}" class="hover:text-[#FF5722] transition">Katalog Paket Membership</a></li>
                        <li><a href="{{ route('landing.pt-pricing') }}" class="hover:text-[#FF5722] transition">Harga Sesi Personal Trainer</a></li>
                        <li><a href="{{ route('landing.trainers') }}" class="hover:text-[#FF5722] transition">Daftar Personal Trainer</a></li>
                        <li><a href="{{ route('landing.about') }}" class="hover:text-[#FF5722] transition">Tentang &amp; Fasilitas Studio</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-[#FF5722] transition">Portal Masuk Member</a></li>
                    </ul>
                </div>

                <div class="bg-[#F6F6F7] border border-[#E5E7EB] rounded-2xl p-4 text-xs space-y-1">
                    <h5 class="font-bold text-[#16151A]">Studio SCBD Jakarta</h5>
                    <p class="text-[#565A66] leading-relaxed">{{ $studioAddress }}</p>
                </div>
            </div>

            <!-- Kontak & Dukungan (4 Cols) -->
            <div class="md:col-span-4 space-y-3">
                <h4 class="font-poppins font-bold text-xs text-[#16151A] uppercase tracking-wider">Kontak &amp; Dukungan</h4>

                <div class="space-y-2.5">
                    <a href="https://wa.me/{{ $waDigits }}" target="_blank" rel="noopener noreferrer"
                       class="flex items-center gap-3 bg-[#F6F6F7] hover:bg-orange-50/50 border border-[#E5E7EB] hover:border-orange-200 rounded-2xl p-3.5 text-xs transition-colors group">
                        <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 border border-emerald-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="text-[11px] text-[#565A66]">WhatsApp Concierge 24 Jam</div>
                            <div class="font-bold text-[#16151A] group-hover:text-emerald-600 transition-colors">{{ $studioPhone }}</div>
                        </div>
                    </a>

                    <a href="mailto:{{ $studioEmail }}"
                       class="flex items-center gap-3 bg-[#F6F6F7] hover:bg-orange-50/50 border border-[#E5E7EB] hover:border-orange-200 rounded-2xl p-3.5 text-xs transition-colors group">
                        <div class="w-8 h-8 rounded-xl bg-orange-50 text-[#FF5722] flex items-center justify-center shrink-0 border border-orange-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="text-[11px] text-[#565A66]">Email Resmi Member &amp; Support</div>
                            <div class="font-bold text-[#16151A] group-hover:text-[#FF5722] transition-colors">{{ $studioEmail }}</div>
                        </div>
                    </a>
                </div>
            </div>
        </div>

        <!-- Bottom Copyright & Legal Info Buttons -->
        <div class="pt-6 border-t border-[#E5E7EB] flex flex-col sm:flex-row sm:items-center justify-between gap-4 text-xs text-[#565A66]">
            <div>
                &copy; {{ date('Y') }} {{ $studioName }}. Seluruh Hak Cipta Dilindungi.
            </div>
            <div class="flex flex-wrap items-center gap-5 font-medium">
                <button type="button" @click="legalModal = 'terms'" class="hover:text-[#FF5722] transition-colors cursor-pointer">
                    Syarat &amp; Ketentuan
                </button>
                <button type="button" @click="legalModal = 'privacy'" class="hover:text-[#FF5722] transition-colors cursor-pointer">
                    Kebijakan Privasi
                </button>
            </div>
        </div>
    </div>

    <!-- Modal Info Syarat & Kebijakan Privasi -->
    <div
        x-cloak
        x-show="legalModal !== null"
        x-transition.opacity
        @click.self="legalModal = null"
        @keydown.escape.window="legalModal = null"
        class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 p-4 backdrop-blur-xs"
        role="dialog"
        aria-modal="true"
    >
        <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl border border-[#E5E7EB] space-y-4">
            <div class="flex items-center justify-between border-b border-[#E5E7EB] pb-3">
                <h3 class="font-poppins font-bold text-base text-[#16151A]" x-text="legalModal === 'privacy' ? 'Kebijakan Privasi FitCore' : 'Syarat & Ketentuan FitCore'"></h3>
                <button type="button" @click="legalModal = null" class="rounded-full p-1 text-[#565A66] hover:bg-gray-100" aria-label="Tutup">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>
            <div class="text-xs text-[#565A66] leading-relaxed space-y-2">
                <template x-if="legalModal === 'privacy'">
                    <p>Data identitas, nomor telepon, dan bukti pembayaran member hanya digunakan untuk verifikasi keanggotaan, presensi QR Pass, dan penjadwalan sesi Personal Trainer di {{ $studioName }}.</p>
                </template>
                <template x-if="legalModal === 'terms'">
                    <p>Keanggotaan aktif memberikan akses studio 24/7 sesuai durasi paket. Pembelian paket sesi PT memerlukan membership aktif dengan sisa masa aktif minimal setara masa berlaku paket PT.</p>
                </template>
            </div>
            <div class="flex justify-end pt-1">
                <button type="button" @click="legalModal = null" class="px-4 py-2 rounded-full bg-[#FF5722] text-white text-xs font-bold hover:bg-[#E64A19] transition">
                    Mengerti
                </button>
            </div>
        </div>
    </div>
</footer>
