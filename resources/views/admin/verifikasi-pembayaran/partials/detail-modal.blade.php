<div
    x-cloak
    x-show="showDetailModal"
    x-transition.opacity
    x-on:click.self="closeModals()"
    class="fixed inset-0 z-[60] flex items-center justify-center bg-slate-900/60 p-3 backdrop-blur-sm sm:p-6"
    role="dialog"
    aria-modal="true"
    aria-labelledby="payment-detail-title"
>
    <section x-transition class="max-h-[94vh] w-full max-w-6xl overflow-y-auto rounded-[20px] bg-white shadow-2xl">
        <header class="sticky top-0 z-10 flex items-start justify-between border-b border-[#E5E7EB] bg-white px-5 py-4 sm:px-7">
            <div>
                <h2 id="payment-detail-title" class="font-poppins text-xl font-extrabold text-[#16151A]">Detail Pembayaran</h2>
                <p class="mt-0.5 font-inter text-xs text-[#565A66] tabular-nums" x-text="selectedPayment?.invoice_id || ''"></p>
            </div>
            <x-button type="button" variant="ghost" size="xs" x-on:click="closeModals()" aria-label="Tutup detail" class="!rounded-full !p-2">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" /></svg>
            </x-button>
        </header>

        <div x-show="isLoadingDetail" class="p-12 text-center font-inter text-sm font-semibold text-[#565A66]">Memuat detail pembayaran...</div>

        <template x-if="selectedPayment">
            <div class="grid gap-7 p-5 sm:p-7 lg:grid-cols-[1.05fr_0.95fr]">
                <div class="space-y-5">
                    <div class="flex items-center justify-between">
                        <h3 class="font-poppins text-sm font-bold text-[#16151A]">Bukti Transfer</h3>
                        <span class="font-inter text-xs text-[#565A66]" x-text="formatDate(selectedPayment.transfer_date)"></span>
                    </div>

                    @include('admin.verifikasi-pembayaran.partials.receipt-viewer')

                    <div class="grid grid-cols-3 divide-x divide-[#E5E7EB] rounded-2xl border border-[#E5E7EB] bg-[#FAFAFA] overflow-hidden">
                        <div class="p-3.5">
                            <p class="font-inter text-[10px] font-bold uppercase tracking-wide text-[#565A66]">Bank Pengirim</p>
                            <p class="mt-1 font-inter text-xs font-bold text-[#16151A]" x-text="selectedPayment.bank_sender"></p>
                        </div>
                        <div class="p-3.5">
                            <p class="font-inter text-[10px] font-bold uppercase tracking-wide text-[#565A66]">Waktu Transfer</p>
                            <p class="mt-1 font-inter text-xs font-bold text-[#16151A] tabular-nums" x-text="formatDate(selectedPayment.transfer_date)"></p>
                        </div>
                        <div class="p-3.5">
                            <p class="font-inter text-[10px] font-bold uppercase tracking-wide text-[#565A66]">Nominal</p>
                            <p class="mt-1 font-poppins text-xs font-bold text-[#FF5722] tabular-nums" x-text="formatCurrency(selectedPayment.amount)"></p>
                        </div>
                    </div>
                </div>

                <div class="space-y-5">
                    <section class="rounded-2xl border border-[#E5E7EB] p-5">
                        <h3 class="font-poppins text-sm font-bold text-[#16151A]">Profil Pemesan</h3>
                        <div class="mt-4 flex items-center gap-3">
                            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-orange-50 border border-orange-200 font-poppins text-lg font-bold text-[#FF5722]" x-text="(selectedPayment.member?.name || 'M').charAt(0).toUpperCase()"></span>
                            <div class="min-w-0">
                                <p class="truncate font-inter text-sm font-bold text-[#16151A]" x-text="selectedPayment.member?.name || 'Member tidak tersedia'"></p>
                                <p class="truncate font-inter text-xs text-[#565A66]" x-text="selectedPayment.member?.email || '-'"></p>
                                <p class="mt-1 font-inter text-[10px] text-[#565A66]">ID Member: <span x-text="selectedPayment.member?.id || '-'"></span></p>
                            </div>
                        </div>
                    </section>

                    <section class="rounded-2xl border border-[#E5E7EB] p-5">
                        <h3 class="font-poppins text-sm font-bold text-[#16151A]">Rincian Paket</h3>
                        <dl class="mt-4 space-y-3 font-inter text-xs">
                            <div class="flex justify-between gap-4">
                                <dt class="text-[#565A66]">Nama paket</dt>
                                <dd class="text-right font-semibold text-[#16151A]" x-text="selectedPayment.package?.name || 'Paket tidak tersedia'"></dd>
                            </div>
                            <div class="flex justify-between gap-4">
                                <dt class="text-[#565A66]">Jenis paket</dt>
                                <dd class="font-semibold text-[#16151A]" x-text="selectedPayment.package?.type === 'membership' ? 'Membership' : 'Sesi PT'"></dd>
                            </div>
                            <div class="flex justify-between gap-4">
                                <dt class="text-[#565A66]">Harga dibayar</dt>
                                <dd class="font-poppins font-bold text-[#16151A]" x-text="formatCurrency(selectedPayment.amount)"></dd>
                            </div>
                            <div class="flex items-center justify-between gap-4">
                                <dt class="text-[#565A66]">Status</dt>
                                <dd>
                                    <x-badge
                                        x-bind:class="{
                                            'bg-yellow-100 text-yellow-800 ring-yellow-200': selectedPayment.status === 'pending',
                                            'bg-green-100 text-green-800 ring-green-200': selectedPayment.status === 'verified',
                                            'bg-red-100 text-red-800 ring-red-200': selectedPayment.status === 'rejected'
                                        }"
                                    >
                                        <span x-text="{pending: 'Menunggu verifikasi', verified: 'Terverifikasi', rejected: 'Ditolak'}[selectedPayment.status]"></span>
                                    </x-badge>
                                </dd>
                            </div>
                        </dl>
                        <p x-show="selectedPayment.rejection_reason" x-cloak class="mt-4 rounded-xl bg-rose-50 p-3 font-inter text-xs leading-5 text-rose-700" x-text="selectedPayment.rejection_reason"></p>
                    </section>
                </div>
            </div>
        </template>

        <footer class="sticky bottom-0 flex flex-col-reverse gap-3 border-t border-[#E5E7EB] bg-white px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-7">
            <p x-show="actionError" x-cloak role="alert" class="font-inter text-xs font-medium text-rose-700" x-text="actionError"></p>
            <div class="flex flex-col-reverse gap-3 sm:ml-auto sm:flex-row">
                <x-button
                    type="button"
                    variant="danger-outline"
                    x-show="selectedPayment?.status === 'pending'"
                    @click="openRejectModal(selectedPayment?.id)"
                    x-bind:disabled="isSubmitting"
                    class="!rounded-full !px-5 !py-2.5 !text-sm font-inter font-semibold"
                >
                    Tolak Pembayaran
                </x-button>

                <form
                    x-bind:action="(approveUrlTemplate || '').replace('__PAYMENT_ID__', selectedPayment?.id || '')"
                    method="POST"
                    @submit.prevent="approve(selectedPayment?.id, $event)"
                    class="inline"
                    x-show="selectedPayment?.status === 'pending'"
                >
                    @csrf
                    <x-button
                        type="submit"
                        variant="primary"
                        class="rounded-full bg-emerald-600 hover:bg-emerald-700 text-white !px-6 !py-2.5 !text-sm font-inter font-semibold disabled:cursor-wait transition shadow-sm"
                        x-bind:disabled="isSubmitting"
                    >
                        <span x-show="isSubmitting" class="h-4 w-4 animate-spin rounded-full border-2 border-white/40 border-t-white"></span>
                        <span x-text="isSubmitting ? 'Memproses...' : 'Setujui & Aktifkan'">Setujui & Aktifkan</span>
                    </x-button>
                </form>

                <x-button
                    type="button"
                    variant="secondary"
                    x-show="selectedPayment?.status !== 'pending'"
                    @click="closeModals()"
                    class="!rounded-full !px-5 !py-2.5 !text-sm font-inter font-semibold"
                >
                    Tutup
                </x-button>
            </div>
        </footer>
    </section>
</div>
