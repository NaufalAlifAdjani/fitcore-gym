{{--
|--------------------------------------------------------------------------
| FitCore Athletic - Mobile UI
|--------------------------------------------------------------------------
| ROLE         : MEMBER
| MODUL        : Riwayat Transaksi & Pembayaran
| FILE         : resources/views/mobile/member/riwayat-transaksi/index.blade.php
| LAYOUT       : layouts/mobile-app.blade.php
| AKSES ROUTE  : /m/riwayat-transaksi (name: mobile.member.riwayat-transaksi.index)
| TEMA         : Light Theme (Canvas #F6F6F7, Surface #FFFFFF, Accent #FF5722)
|--------------------------------------------------------------------------
--}}

@php
    $hasActiveFilter = (bool) ($currentSearch || ($currentStatus && $currentStatus !== 'all') || ($currentYear && $currentYear !== 'all') || !empty($currentDate));
@endphp

<x-layouts.mobile-app title="Riwayat Transaksi - FitCore Athletic" active-tab="history">
    <div
        x-data="{
            showDetailModal: false,
            selectedDetail: null,
            showReceiptModal: false,
            selectedReceipt: null,

            openDetailModal(detail) {
                this.selectedDetail = detail;
                this.showDetailModal = true;
            },
            closeDetailModal() {
                this.showDetailModal = false;
                this.selectedDetail = null;
            },
            openReceiptModal(receipt) {
                this.selectedReceipt = receipt;
                this.showReceiptModal = true;
            },
            closeReceiptModal() {
                this.showReceiptModal = false;
                this.selectedReceipt = null;
            }
        }"
        x-on:keydown.escape.window="closeDetailModal(); closeReceiptModal();"
        class="space-y-5"
    >
        <!-- 1. Header Halaman Riwayat Transaksi -->
        <header class="space-y-1.5">
            <h1 class="font-poppins font-extrabold text-2xl sm:text-3xl text-[#16151A] tracking-tight leading-tight">
                RIWAYAT TRANSAKSI
            </h1>
            <p class="font-inter text-xs text-[#565A66] leading-relaxed">
                Pantau seluruh catatan pembayaran membership gym dan sesi personal trainer Anda. Total {{ $totalCount }} transaksi tercatat.
            </p>
        </header>

        <!-- 2. Filter Pencarian, Tahun & Status -->
        <form method="GET" action="{{ route('mobile.member.riwayat-transaksi.index') }}" class="bg-white rounded-2xl p-3.5 border border-[#E5E7EB] shadow-[0_4px_12px_rgba(0,0,0,0.04)] space-y-3">
            @if ($currentStatus && $currentStatus !== 'all')
                <input type="hidden" name="status" value="{{ $currentStatus }}">
            @endif

            <div class="flex items-center gap-2">
                <div class="flex flex-1 min-w-0 items-center gap-2.5 rounded-full border border-[#E5E7EB] bg-[#F9FAFB] px-3.5 py-2 focus-within:border-[#FF5722] focus-within:bg-white focus-within:ring-1 focus-within:ring-[#FF5722] transition">
                    <label for="mobile-search-input" class="sr-only">Cari invoice atau nama paket</label>
                    <svg class="h-4 w-4 text-[#565A66] shrink-0" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="1.8" />
                        <path d="m16 16 4 4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                    </svg>
                    <input
                        id="mobile-search-input"
                        type="search"
                        name="search"
                        value="{{ $currentSearch }}"
                        placeholder="Cari invoice / nama paket..."
                        class="w-full min-w-0 border-0 bg-transparent p-0 text-xs font-inter text-[#16151A] placeholder-[#565A66] focus:outline-none focus:ring-0"
                    />
                </div>
                <button
                    type="submit"
                    class="px-3.5 py-2 rounded-full bg-[#FF5722] hover:bg-[#E64A19] text-white text-xs font-bold shrink-0 transition cursor-pointer"
                >
                    Cari
                </button>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-2">
                <div class="flex-1 min-w-[130px]">
                    <label for="mobile-date-input" class="sr-only">Pilih Tanggal</label>
                    <input
                        id="mobile-date-input"
                        type="date"
                        name="date"
                        value="{{ $currentDate ?? '' }}"
                        onchange="this.form.submit()"
                        class="w-full rounded-full border border-[#E5E7EB] bg-white px-3.5 py-1.5 text-xs font-semibold text-[#16151A] focus:border-[#FF5722] focus:outline-none cursor-pointer"
                    />
                </div>

                <div class="relative flex-1 min-w-[120px]">
                    <label for="mobile-year-select" class="sr-only">Pilih Tahun</label>
                    <select
                        id="mobile-year-select"
                        name="year"
                        onchange="this.form.submit()"
                        class="w-full appearance-none rounded-full border border-[#E5E7EB] bg-white pl-3.5 pr-8 py-1.5 text-xs font-semibold text-[#16151A] focus:border-[#FF5722] focus:outline-none cursor-pointer"
                    >
                        <option value="all" @selected($currentYear === 'all')>Semua Tahun</option>
                        @foreach ($availableYears as $year)
                            <option value="{{ $year }}" @selected($currentYear == $year)>Tahun {{ $year }}</option>
                        @endforeach
                    </select>
                    <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2.5 text-[#565A66]">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                        </svg>
                    </span>
                </div>

                @if ($hasActiveFilter)
                    <a
                        href="{{ route('mobile.member.riwayat-transaksi.index') }}"
                        class="px-3.5 py-1.5 rounded-full border border-[#E5E7EB] bg-[#F6F6F7] hover:bg-[#E5E7EB] text-[#565A66] text-xs font-semibold shrink-0 transition"
                    >
                        Reset
                    </a>
                @endif
            </div>
        </form>

        <!-- Filter Status Cepat (Pill Buttons) -->
        <div class="flex items-center gap-1.5 overflow-x-auto pb-1 text-xs font-bold no-scrollbar">
            @foreach ([
                'all' => 'Semua',
                'pending' => 'Menunggu Verifikasi',
                'verified' => 'Berhasil',
                'rejected' => 'Ditolak',
            ] as $statusKey => $statusLabel)
                <a href="{{ route('mobile.member.riwayat-transaksi.index', array_filter([
                    'status' => $statusKey,
                    'search' => $currentSearch ?: null,
                    'year' => ($currentYear && $currentYear !== 'all') ? $currentYear : null,
                    'date' => !empty($currentDate) ? $currentDate : null,
                ])) }}"
                   class="px-3.5 py-1.5 rounded-full transition shrink-0 whitespace-nowrap {{ $currentStatus === $statusKey ? 'bg-[#FF5722] text-white shadow-xs' : 'bg-white text-[#565A66] border border-[#E5E7EB] hover:text-[#16151A]' }}">
                    {{ $statusLabel }}
                </a>
            @endforeach
        </div>

        <!-- 3. Daftar Transaksi Dikelompokkan Per Bulan -->
        <x-skeleton.results-zone type="mobile-list" :rows="3">
        <div class="space-y-6">
            @forelse ($groupedPayments as $period => $payments)
                <div class="space-y-3">
                    <!-- Header Grup Tanggal -->
                    <div class="flex items-center justify-between border-b border-[#E5E7EB] pb-2.5">
                        <div class="border-l-4 border-[#FF5722] pl-3">
                            <h2 class="font-poppins text-sm sm:text-base font-bold uppercase tracking-wider text-[#16151A]">
                                {{ $period }}
                            </h2>
                        </div>
                        <span class="rounded-full bg-slate-200/80 text-[#16151A] text-[11px] font-inter font-semibold px-2.5 py-0.5 shadow-2xs">
                            {{ $payments->count() }} Transaksi
                        </span>
                    </div>

                    <!-- Kartu Transaksi di Periode Ini -->
                    <div class="space-y-3">
                        @foreach ($payments as $payment)
                            @php
                                $isVerified = $payment->status === 'verified';
                                $isPending = $payment->status === 'pending';
                                $hasProofImage = ! empty($payment->proof_image_url) || ! empty($payment->proof_image_path);
                                $proofUrl = $payment->proof_image_url ?: ($payment->proof_image_path ? asset('storage/'.$payment->proof_image_path) : null);

                                $packageName = $payment->resolvedPackageName();
                                $packageCategory = $payment->resolvedPackageCategory();
                                $activePeriodText = $payment->resolvedActivePeriodText('d M Y');
                                $resumeUrl = $payment->resolvedResumePaymentUrl(true);
                                $repurchaseUrl = $payment->resolvedRepurchaseUrl(true);

                                $invoiceNumber = $payment->invoice_id ?? 'INV-'.str_pad((string) $payment->id, 5, '0', STR_PAD_LEFT);
                                $dateObj = ($payment->transfer_date ?? $payment->created_at ?? now('Asia/Jakarta'))
                                    ->copy()
                                    ->timezone('Asia/Jakarta');
                                $dateFormatted = $dateObj->locale('id')->translatedFormat('d M Y, H:i').' WIB';

                                $bankDestination = $payment->bank_destination
                                    ?? ($payment->bank?->name
                                        ? $payment->bank->name.' ('.$payment->bank->account_number.' a.n. '.($payment->bank->account_holder ?? 'FitCore Gym').')'
                                        : '-');
                            @endphp

                            <div class="p-4 rounded-2xl bg-white border border-[#E5E7EB] space-y-3 shadow-[0_4px_12px_rgba(0,0,0,0.04)]">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-[10px] font-mono font-bold text-[#16151A] bg-[#F6F6F7] px-2 py-0.5 rounded">
                                        #{{ $invoiceNumber }}
                                    </span>

                                    @if ($isVerified)
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            Berhasil
                                        </span>
                                    @elseif ($isPending)
                                        @if (! $hasProofImage)
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-800 border border-amber-300">
                                                Menunggu Pembayaran
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200">
                                                Menunggu Verifikasi
                                            </span>
                                        @endif
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                            Ditolak
                                        </span>
                                    @endif
                                </div>

                                <div class="flex items-start justify-between gap-3">
                                    <div class="min-w-0 space-y-1">
                                        <div class="flex flex-wrap items-center gap-1.5">
                                            <span class="text-[10px] font-bold uppercase tracking-wider text-[#565A66] bg-[#F6F6F7] px-2 py-0.5 rounded-full">
                                                {{ $packageCategory }}
                                            </span>
                                            @if ($payment->bank_sender)
                                                <span class="text-[10px] font-semibold text-[#565A66]">
                                                    &bull; {{ $payment->bank_sender }}
                                                </span>
                                            @endif
                                        </div>

                                        <h4 class="text-xs sm:text-sm font-bold text-[#16151A] font-poppins truncate">
                                            {{ $packageName }}
                                        </h4>
                                        <p class="text-[11px] text-[#565A66] font-sans">
                                            {{ $payment->bank->name ?? 'Transfer Bank' }} &bull; {{ $dateFormatted }}
                                        </p>

                                        @if ($isVerified && $activePeriodText)
                                            <span class="inline-flex items-center gap-1 text-[10px] font-semibold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full border border-emerald-200/60">
                                                Masa Aktif: {{ $activePeriodText }}
                                            </span>
                                        @elseif (! $isVerified && ! $isPending)
                                            <p class="text-[10px] text-rose-600 bg-rose-50 px-2 py-1 rounded-lg border border-rose-200/60">
                                                {{ $payment->rejection_reason ?? 'Bukti transfer tidak terbaca atau nominal tidak sesuai.' }}
                                            </p>
                                        @endif
                                    </div>

                                    <div class="text-right shrink-0">
                                        <span class="font-poppins font-extrabold text-sm sm:text-base text-[#16151A]">
                                            Rp {{ number_format((float) $payment->amount, 0, ',', '.') }}
                                        </span>
                                    </div>
                                </div>

                                <!-- Aksi Cepat -->
                                <div class="pt-2.5 border-t border-[#E5E7EB] flex items-center justify-between gap-2">
                                    @if ($isPending)
                                        @if (! $hasProofImage)
                                            <button
                                                type="button"
                                                @click="openDetailModal({{ \Illuminate\Support\Js::from([
                                                    'invoice' => $invoiceNumber,
                                                    'packageName' => $packageName,
                                                    'packageCategory' => $packageCategory,
                                                    'activePeriod' => '-',
                                                    'bankSender' => $payment->bank_sender ?? '-',
                                                    'bankDestination' => $bankDestination,
                                                    'amount' => 'Rp '.number_format((float) $payment->amount, 0, ',', '.'),
                                                    'date' => $dateFormatted,
                                                    'status' => 'pending',
                                                    'rejectionReason' => '',
                                                    'downloadUrl' => '',
                                                ]) }})"
                                                class="px-3 py-1.5 rounded-full text-[11px] font-bold border border-[#E5E7EB] text-[#16151A] hover:bg-gray-50 transition cursor-pointer"
                                            >
                                                Rincian
                                            </button>

                                            <a href="{{ $resumeUrl }}"
                                               class="inline-flex items-center gap-1 px-3.5 py-1.5 rounded-full bg-[#FF5722] hover:bg-[#E64A19] text-white text-[11px] font-bold transition shadow-xs">
                                                <span>Lanjutkan Pembayaran</span>
                                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                                </svg>
                                            </a>
                                        @else
                                            <!-- Hanya 1 button: Bukti Transfer -->
                                            <button
                                                type="button"
                                                @click="openReceiptModal({{ \Illuminate\Support\Js::from([
                                                    'invoice_id' => $invoiceNumber,
                                                    'amount' => 'Rp '.number_format((float) $payment->amount, 0, ',', '.'),
                                                    'bank_sender' => $payment->bank_sender ?? '-',
                                                    'transfer_date' => $dateFormatted,
                                                    'image_url' => $proofUrl,
                                                ]) }})"
                                                class="w-full py-2 rounded-full text-[11px] font-bold border border-[#FF5722]/40 bg-orange-50/70 text-[#FF5722] hover:bg-[#FF5722] hover:text-white transition text-center cursor-pointer shadow-xs"
                                            >
                                                Bukti Transfer
                                            </button>
                                        @endif
                                    @elseif ($isVerified)
                                        <button
                                            type="button"
                                            @click="openDetailModal({{ \Illuminate\Support\Js::from([
                                                'invoice' => $invoiceNumber,
                                                'packageName' => $packageName,
                                                'packageCategory' => $packageCategory,
                                                'activePeriod' => $activePeriodText ?? '-',
                                                'bankSender' => $payment->bank_sender ?? '-',
                                                'bankDestination' => $bankDestination,
                                                'amount' => 'Rp '.number_format((float) $payment->amount, 0, ',', '.'),
                                                'date' => $dateFormatted,
                                                'status' => $payment->status,
                                                'rejectionReason' => '',
                                                'downloadUrl' => route('mobile.member.riwayat-transaksi.invoice', $payment),
                                            ]) }})"
                                            class="px-3 py-1.5 rounded-full text-[11px] font-bold border border-[#E5E7EB] text-[#16151A] hover:bg-gray-50 transition cursor-pointer"
                                        >
                                            Rincian Detail
                                        </button>

                                        <a href="{{ route('mobile.member.riwayat-transaksi.invoice', $payment) }}"
                                           class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-[#FF5722] hover:bg-[#E64A19] text-white text-[11px] font-bold transition shadow-xs group">
                                            <svg class="w-3.5 h-3.5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                            </svg>
                                            <span>Invoice PDF</span>
                                        </a>
                                    @else
                                        <button
                                            type="button"
                                            @click="openDetailModal({{ \Illuminate\Support\Js::from([
                                                'invoice' => $invoiceNumber,
                                                'packageName' => $packageName,
                                                'packageCategory' => $packageCategory,
                                                'activePeriod' => '-',
                                                'bankSender' => $payment->bank_sender ?? '-',
                                                'bankDestination' => $bankDestination,
                                                'amount' => 'Rp '.number_format((float) $payment->amount, 0, ',', '.'),
                                                'date' => $dateFormatted,
                                                'status' => $payment->status,
                                                'rejectionReason' => $payment->rejection_reason ?? '',
                                                'downloadUrl' => '',
                                            ]) }})"
                                            class="px-3 py-1.5 rounded-full text-[11px] font-bold border border-[#E5E7EB] text-[#16151A] hover:bg-gray-50 transition cursor-pointer"
                                        >
                                            Rincian
                                        </button>

                                        <a href="{{ $repurchaseUrl }}"
                                           class="inline-flex items-center gap-1 px-3.5 py-1.5 rounded-full bg-[#FF5722] hover:bg-[#E64A19] text-white text-[11px] font-bold transition shadow-xs">
                                            Beli Ulang
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="p-8 rounded-2xl bg-white/70 border border-dashed border-[#E5E7EB] text-center space-y-2">
                    <p class="text-xs font-bold text-[#16151A]">
                        {{ $hasActiveFilter ? 'Riwayat tidak ditemukan' : 'Belum ada riwayat transaksi' }}
                    </p>
                    <p class="text-[11px] text-[#565A66] leading-relaxed">
                        @if ($hasActiveFilter)
                            Tidak ada transaksi pembayaran yang cocok dengan filter atau pencarian Anda.
                        @else
                            Riwayat pembayaran paket membership atau sesi PT akan tampil di sini.
                        @endif
                    </p>
                    <div class="pt-2">
                        @if ($hasActiveFilter)
                            <a href="{{ route('mobile.member.riwayat-transaksi.index') }}" class="inline-flex items-center gap-1 px-4 py-2 rounded-full bg-[#FF5722] hover:bg-[#E64A19] text-white text-xs font-bold shadow-md shadow-orange-500/25 transition">
                                Reset Filter
                            </a>
                        @else
                            <a href="{{ route('mobile.member.packages') }}" class="inline-flex items-center gap-1 px-4 py-2 rounded-full bg-[#FF5722] hover:bg-[#E64A19] text-white text-xs font-bold shadow-md shadow-orange-500/25 transition">
                                Lihat Paket Membership
                            </a>
                        @endif
                    </div>
                </div>
            @endforelse
        </div>
        </x-skeleton.results-zone>

        <!-- 4. Modal Rincian Detail Transaksi (Alpine.js) -->
        <div
            x-cloak
            x-show="showDetailModal"
            x-transition.opacity
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 p-4 backdrop-blur-xs"
            role="dialog"
            aria-modal="true"
        >
            <div
                x-show="showDetailModal"
                x-transition
                @click.outside="closeDetailModal()"
                class="w-full max-w-sm overflow-hidden rounded-2xl bg-white shadow-2xl border border-[#E5E7EB] space-y-4 p-5"
            >
                <div class="flex items-center justify-between border-b border-[#E5E7EB] pb-3">
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#FF5722]">Rincian Transaksi</span>
                        <h3 class="font-poppins text-base font-bold text-[#16151A]" x-text="selectedDetail?.packageName || 'Detail Pembayaran'"></h3>
                    </div>
                    <button
                        type="button"
                        @click="closeDetailModal()"
                        class="rounded-full p-1.5 text-[#565A66] hover:bg-[#F6F6F7] hover:text-[#16151A] transition cursor-pointer"
                        aria-label="Tutup"
                    >
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none"><path d="M18 6 6 18M6 6l12 12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                    </button>
                </div>

                <div class="space-y-2.5 text-xs">
                    <div class="flex justify-between py-1 border-b border-[#E5E7EB]">
                        <span class="text-[#565A66]">No. Invoice</span>
                        <span class="font-mono font-bold text-[#16151A]" x-text="'#' + (selectedDetail?.invoice || '-')"></span>
                    </div>

                    <div class="flex justify-between py-1 border-b border-[#E5E7EB]">
                        <span class="text-[#565A66]">Waktu Pembayaran</span>
                        <span class="font-medium text-[#16151A]" x-text="selectedDetail?.date || '-'"></span>
                    </div>

                    <div class="flex justify-between py-1 border-b border-[#E5E7EB]">
                        <span class="text-[#565A66]">Kategori</span>
                        <span class="font-medium text-[#16151A]" x-text="selectedDetail?.packageCategory || '-'"></span>
                    </div>

                    <div class="flex justify-between py-1 border-b border-[#E5E7EB]" x-show="selectedDetail?.activePeriod && selectedDetail?.activePeriod !== '-'">
                        <span class="text-[#565A66]">Masa Berlaku</span>
                        <span class="font-semibold text-emerald-600" x-text="selectedDetail?.activePeriod"></span>
                    </div>

                    <div class="flex justify-between py-1 border-b border-[#E5E7EB]">
                        <span class="text-[#565A66]">Bank Pengirim</span>
                        <span class="font-medium text-[#16151A]" x-text="selectedDetail?.bankSender || '-'"></span>
                    </div>

                    <div class="flex justify-between gap-3 py-1 border-b border-[#E5E7EB]">
                        <span class="text-[#565A66] shrink-0">Rekening Tujuan</span>
                        <span class="font-medium text-[#16151A] text-right" x-text="selectedDetail?.bankDestination || '-'"></span>
                    </div>

                    <div class="flex justify-between py-1 border-b border-[#E5E7EB]">
                        <span class="text-[#565A66]">Total Pembayaran</span>
                        <span class="font-bold text-sm text-[#FF5722] font-poppins" x-text="selectedDetail?.amount || '-'"></span>
                    </div>

                    <template x-if="selectedDetail?.rejectionReason">
                        <div class="p-2.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-[11px]">
                            <span class="font-bold block">Alasan Penolakan:</span>
                            <span x-text="selectedDetail.rejectionReason"></span>
                        </div>
                    </template>
                </div>

                <div class="pt-2 flex items-center gap-2">
                    <button
                        type="button"
                        @click="closeDetailModal()"
                        class="flex-1 py-2 rounded-full border border-[#E5E7EB] text-xs font-bold text-[#565A66] hover:bg-gray-50 transition cursor-pointer"
                    >
                        Tutup
                    </button>

                    <template x-if="selectedDetail?.downloadUrl">
                        <a
                            :href="selectedDetail.downloadUrl"
                            class="flex-1 py-2 rounded-full bg-[#FF5722] hover:bg-[#E64A19] text-white text-xs font-bold text-center transition shadow-xs"
                        >
                            Unduh Invoice PDF
                        </a>
                    </template>
                </div>
            </div>
        </div>

        <!-- MODAL BUKTI TRANSFER MOBILE -->
        <div
            x-cloak
            x-show="showReceiptModal"
            x-transition.opacity
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 p-4 backdrop-blur-xs"
            role="dialog"
            aria-modal="true"
        >
            <div
                x-show="showReceiptModal"
                x-transition
                @click.outside="closeReceiptModal()"
                class="w-full max-w-sm overflow-hidden rounded-2xl bg-white shadow-2xl border border-[#E5E7EB] space-y-4 p-5"
            >
                <div class="flex items-center justify-between border-b border-[#E5E7EB] pb-3">
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#FF5722]">Bukti Pembayaran</span>
                        <h3 class="font-poppins text-base font-bold text-[#16151A]" x-text="'Invoice #' + (selectedReceipt?.invoice_id || '')"></h3>
                    </div>
                    <button
                        type="button"
                        @click="closeReceiptModal()"
                        class="rounded-full p-1.5 text-[#565A66] hover:bg-[#F6F6F7] hover:text-[#16151A] transition cursor-pointer"
                        aria-label="Tutup"
                    >
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none"><path d="M18 6 6 18M6 6l12 12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                    </button>
                </div>

                <div class="space-y-3">
                    <template x-if="selectedReceipt?.image_url">
                        <div class="overflow-hidden rounded-xl border border-[#E5E7EB] bg-slate-100 flex items-center justify-center max-h-72">
                            <img
                                :src="selectedReceipt.image_url"
                                alt="Bukti Transfer"
                                class="max-h-72 w-full object-contain"
                            />
                        </div>
                    </template>
                    <template x-if="!selectedReceipt?.image_url">
                        <div class="p-6 text-center text-xs text-[#565A66] bg-gray-50 rounded-xl border border-[#E5E7EB]">
                            Berkas bukti pembayaran tidak tersedia atau berupa dokumen PDF.
                        </div>
                    </template>

                    <div class="grid grid-cols-2 gap-3 rounded-xl bg-[#F6F6F7] p-3 text-xs">
                        <div>
                            <span class="text-[#565A66] text-[10px] uppercase font-bold">Total Transfer</span>
                            <p class="font-bold text-[#FF5722]" x-text="selectedReceipt?.amount || '-'"></p>
                        </div>
                        <div>
                            <span class="text-[#565A66] text-[10px] uppercase font-bold">Bank Pengirim</span>
                            <p class="font-semibold text-[#16151A]" x-text="selectedReceipt?.bank_sender || '-'"></p>
                        </div>
                    </div>
                </div>

                <div class="pt-2">
                    <button
                        type="button"
                        @click="closeReceiptModal()"
                        class="w-full py-2 rounded-full border border-[#E5E7EB] text-xs font-bold text-[#565A66] hover:bg-gray-50 transition cursor-pointer"
                    >
                        Tutup
                    </button>
                </div>
            </div>
        </div>

    </div>
</x-layouts.mobile-app>
