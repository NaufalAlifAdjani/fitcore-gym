@php
    try {
        $footerSettings = \App\Models\Setting::query()
            ->whereIn('key', ['gym_name', 'gym_address', 'gym_phone', 'gym_email'])
            ->pluck('value', 'key');
    } catch (\Throwable) {
        $footerSettings = collect();
    }

    $studioName = (string) ($footerSettings->get('gym_name') ?? 'FitCore Athletic Gym');
    $studioAddress = (string) ($footerSettings->get('gym_address') ?? 'Sudirman Central Business District (SCBD) Lot 8, Jakarta Selatan 12190');
    $studioPhone = (string) ($footerSettings->get('gym_phone') ?? '+62 811-9988-771');
    $studioEmail = (string) ($footerSettings->get('gym_email') ?? 'support@fitcore.test');
    $waDigits = preg_replace('/[^0-9]/', '', $studioPhone) ?: '628119988771';
    if (str_starts_with($waDigits, '0')) {
        $waDigits = '62'.substr($waDigits, 1);
    }
@endphp

<footer class="mt-auto border-t border-[#E5E7EB] bg-white py-5 px-4 sm:px-6 lg:px-8" x-data="{ memberFooterModal: null }">
    <div class="mx-auto max-w-7xl flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-[#565A66]">
        <p>&copy; {{ date('Y') }} {{ $studioName }}. Seluruh Hak Cipta Dilindungi.</p>

        <div class="flex flex-wrap items-center justify-center gap-5 font-medium">
            <button type="button" @click="memberFooterModal = 'terms'" class="hover:text-[#FF5722] transition cursor-pointer">
                Syarat &amp; Ketentuan
            </button>
            <button type="button" @click="memberFooterModal = 'privacy'" class="hover:text-[#FF5722] transition cursor-pointer">
                Kebijakan Privasi
            </button>
            <button type="button" @click="memberFooterModal = 'help'" class="hover:text-[#FF5722] transition cursor-pointer">
                Bantuan Studio
            </button>
        </div>
    </div>

    <!-- Modal Info Syarat, Privasi & Bantuan Studio -->
    <div
        x-cloak
        x-show="memberFooterModal !== null"
        x-transition.opacity
        @click.self="memberFooterModal = null"
        @keydown.escape.window="memberFooterModal = null"
        class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 p-4 backdrop-blur-xs"
        role="dialog"
        aria-modal="true"
    >
        <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl border border-[#E5E7EB] space-y-4">
            <div class="flex items-center justify-between border-b border-[#E5E7EB] pb-3">
                <h3
                    class="font-poppins font-bold text-base text-[#16151A]"
                    x-text="memberFooterModal === 'privacy' ? 'Kebijakan Privasi Member' : (memberFooterModal === 'help' ? 'Bantuan & Kontak Studio' : 'Syarat & Ketentuan Member')"
                ></h3>
                <button type="button" @click="memberFooterModal = null" class="rounded-full p-1 text-[#565A66] hover:bg-gray-100 cursor-pointer" aria-label="Tutup">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>

            <div class="text-xs text-[#565A66] leading-relaxed space-y-2.5">
                <template x-if="memberFooterModal === 'privacy'">
                    <p>Data akun, kontak WhatsApp, dan bukti pembayaran Anda digunakan khusus untuk verifikasi keanggotaan, presensi QR Pass, dan penjadwalan sesi Personal Trainer di {{ $studioName }}.</p>
                </template>
                <template x-if="memberFooterModal === 'terms'">
                    <p>Keanggotaan aktif memberi akses studio 24/7 sesuai durasi paket. Pembelian paket sesi PT memerlukan membership aktif dengan masa berlaku minimal setara durasi paket PT.</p>
                </template>
                <template x-if="memberFooterModal === 'help'">
                    <div class="space-y-2">
                        <p><strong>Lokasi Studio:</strong> {{ $studioAddress }}</p>
                        <p><strong>WhatsApp Studio:</strong> <a href="https://wa.me/{{ $waDigits }}" target="_blank" rel="noopener noreferrer" class="font-bold text-emerald-600 hover:underline">{{ $studioPhone }}</a></p>
                        <p><strong>Email Support:</strong> <a href="mailto:{{ $studioEmail }}" class="font-bold text-[#FF5722] hover:underline">{{ $studioEmail }}</a></p>
                    </div>
                </template>
            </div>

            <div class="flex justify-end pt-1">
                <button type="button" @click="memberFooterModal = null" class="px-4 py-2 rounded-full bg-[#FF5722] text-white text-xs font-bold hover:bg-[#E64A19] transition cursor-pointer">
                    Mengerti
                </button>
            </div>
        </div>
    </div>
</footer>
