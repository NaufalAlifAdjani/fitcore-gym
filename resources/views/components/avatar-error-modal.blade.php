<div
    x-data="{
        show: {{ (session('error') || $errors->has('avatar') || $errors->has('proof_image')) ? 'true' : 'false' }},
        title: @js($errors->has('proof_image') ? 'Bukti Pembayaran Gagal Diunggah' : ($errors->has('avatar') ? 'Foto Profil Gagal Diunggah' : 'Peringatan')),
        message: @js(session('error') ?? $errors->first('avatar') ?? $errors->first('proof_image') ?? ''),
        openModal(detail = {}) {
            this.title = detail.title || 'Ukuran Gambar Terlalu Besar';
            this.message = detail.message || 'Ukuran gambar melebihi batas maksimal server. Silakan pilih gambar dengan ukuran lebih kecil.';
            this.show = true;
        },
        closeModal() {
            this.show = false;
        }
    }"
    x-cloak
    x-show="show"
    x-on:avatar-error.window="openModal($event.detail)"
    x-on:upload-error.window="openModal($event.detail)"
    x-on:keydown.escape.window="closeModal()"
    class="fixed inset-0 z-[70] flex items-center justify-center p-4 sm:p-6"
    role="alertdialog"
    aria-modal="true"
    aria-labelledby="avatar-error-modal-title"
>
    <!-- Backdrop Overlay -->
    <div
        x-show="show"
        x-transition:enter="ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        x-on:click="closeModal()"
        class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs transition-opacity"
    ></div>

    <!-- Modal Box -->
    <div
        x-show="show"
        x-transition:enter="ease-out duration-200"
        x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
        x-transition:leave="ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
        x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
        class="relative w-full max-w-sm transform overflow-hidden rounded-3xl border border-[#E5E7EB] bg-white p-6 text-center shadow-2xl transition-all"
        x-on:click.stop
    >
        <!-- Close X -->
        <button
            type="button"
            x-on:click="closeModal()"
            class="absolute top-4 right-4 text-[#565A66] hover:text-[#16151A] transition-colors p-1.5 rounded-xl hover:bg-gray-100 focus:outline-none cursor-pointer"
            aria-label="Tutup popup"
        >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>

        <!-- Warning Icon -->
        <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-rose-50 border border-rose-200 text-rose-600">
            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
            </svg>
        </div>

        <h3 id="avatar-error-modal-title" class="text-base sm:text-lg font-extrabold text-[#16151A] font-poppins tracking-tight" x-text="title"></h3>

        <p class="mt-2 text-xs sm:text-sm text-[#565A66] leading-relaxed font-sans" x-text="message"></p>

        <button
            type="button"
            x-on:click="closeModal()"
            class="mt-5 w-full inline-flex justify-center items-center rounded-full bg-[#FF5722] hover:bg-[#E64A19] text-white px-5 py-2.5 text-xs sm:text-sm font-bold shadow-md shadow-[#FF5722]/20 transition cursor-pointer focus:outline-none focus:ring-2 focus:ring-[#FF5722] focus:ring-offset-2"
        >
            Mengerti
        </button>
    </div>
</div>
