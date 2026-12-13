@props([
    'action',
    'banks' => [],
    'defaultSenderBank' => '',
])

@php
    $limits = \App\Services\ImageUploadService::getUploadLimits();
@endphp

<x-card :padding="false" {{ $attributes->merge(['class' => '!rounded-3xl border border-[#E5E7EB] p-6 sm:p-8 shadow-[0_4px_12px_rgba(0,0,0,0.04)] bg-white']) }}>
    <h2 class="font-poppins text-lg font-extrabold text-[#16151A] border-b border-[#E5E7EB] pb-4 mb-6">
        Formulir Bukti Transfer
    </h2>

    <form action="{{ $action }}"
          method="POST"
          enctype="multipart/form-data"
          class="space-y-6"
          x-data="imageUploader({
              fieldName: 'proof_image',
              requireFile: true,
              subjectLabel: 'bukti transfer',
              titlePrefix: 'Bukti Pembayaran',
              dimensionSteps: [1440, 1200, 960, 720, 540],
              maxBytes: {{ $limits['effective_max_bytes'] }},
              maxLabel: @js($limits['effective_max_label'])
          })"
          x-on:submit="submitForm($event, $refs.fileInput)">
        @csrf

        {{ $slot }}

        <!-- 1. Nama Pemilik Rekening Pengirim -->
        <div>
            <label for="sender_name" class="block text-xs font-bold text-[#16151A] mb-2">
                Nama Pengirim / Pemilik Rekening <span class="text-[#FF5722]">*</span>
            </label>
            <x-text-input
                id="sender_name"
                name="sender_name"
                type="text"
                required
                placeholder="Contoh: Muhammad Budi Santoso"
                class="w-full !text-xs !p-3.5"
                value="{{ old('sender_name', auth()->user()?->name) }}"
            />
            <p class="mt-1 text-[11px] text-[#565A66]">Nama yang tertera pada akun bank atau mutasi rekening Anda.</p>
        </div>

        <!-- 2. Unggah Berkas Bukti Transfer -->
        <div>
            <label class="block text-xs font-bold text-[#16151A] mb-2">
                Foto / Screenshot Bukti Transfer <span class="text-[#FF5722]">*</span>
            </label>

            <!-- Dropzone Area -->
            <div class="relative flex flex-col items-center justify-center p-6 border-2 border-dashed border-[#E5E7EB] rounded-2xl bg-[#F6F6F7] hover:bg-orange-50/30 transition-colors cursor-pointer group">
                <input
                    type="file"
                    name="proof_image"
                    id="proof_image"
                    required
                    accept="image/jpeg,image/png,image/jpg,image/webp"
                    class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                    x-ref="fileInput"
                    x-on:change="handleFileChange($event)"
                />

                <div class="text-center space-y-2 pointer-events-none" x-show="!photoName">
                    <span class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-orange-50 text-[#FF5722] group-hover:scale-105 transition-transform border border-orange-200">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M17 8l-5-5-5 5M12 3v12"/>
                        </svg>
                    </span>
                    <div>
                        <p class="text-xs font-bold text-[#16151A]" x-text="isCompressing ? 'Mengompres bukti bayar...' : 'Pilih atau seret berkas bukti bayar ke sini'">
                            Pilih atau seret berkas bukti bayar ke sini
                        </p>
                        <p class="text-[11px] text-[#565A66] mt-0.5">
                            Format yang didukung: JPG, JPEG, PNG, WEBP (Batas server: {{ $limits['effective_max_label'] }}, otomatis dikompres)
                        </p>
                    </div>
                </div>

                <!-- Preview Area -->
                <div x-show="photoName" x-cloak class="w-full flex items-center justify-between p-3 rounded-xl bg-white border border-[#E5E7EB] z-20">
                    <div class="flex items-center gap-3 truncate">
                        <template x-if="photoPreview">
                            <img :src="photoPreview" class="h-10 w-10 object-cover rounded-lg border border-[#E5E7EB] shrink-0" alt="Preview Bukti" />
                        </template>
                        <div class="truncate">
                            <p class="text-xs font-bold text-[#16151A] truncate" x-text="photoName"></p>
                            <span class="text-[10px] text-emerald-600 font-semibold" x-text="statusMessage || 'Siap diunggah'">Siap diunggah</span>
                        </div>
                    </div>
                    <button type="button" x-on:click="clearFile($refs.fileInput)" class="p-1.5 text-[#565A66] hover:text-[#FF5722] rounded-lg hover:bg-orange-50 transition cursor-pointer">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M18 6L6 18M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Error Message Client-side -->
            <p x-show="errorMessage" x-text="errorMessage" class="mt-2 text-xs text-rose-600 font-bold" x-cloak></p>
            @error('proof_image')
                <p class="mt-2 text-xs text-rose-600 font-bold">{{ $message }}</p>
            @enderror
            <p class="mt-1.5 text-[11px] text-[#565A66]">
                Gambar struk dikompres otomatis di browser sebelum diunggah untuk mencegah gagal upload dan mempercepat verifikasi.
            </p>
        </div>

        <!-- Info Waktu Verifikasi -->
        <div class="rounded-2xl bg-[#F6F6F7] border border-[#E5E7EB] p-4 flex items-center gap-3 text-xs text-[#565A66]">
            <svg class="h-5 w-5 text-emerald-600 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10"/>
                <polyline points="12 6 12 12 16 14"/>
            </svg>
            <p>Verifikasi dilakukan tim admin maksimal <span class="font-bold text-[#16151A]">1x24 jam</span> setelah bukti pembayaran dikirim.</p>
        </div>

        <!-- Tombol Kirim Bukti Transfer -->
        <x-button
            type="submit"
            variant="primary"
            x-bind:disabled="isCompressing || isSubmitting"
            class="w-full !py-4 !text-sm font-bold tracking-wide shadow-lg shadow-[#FF5722]/20 hover:scale-[1.01] active:scale-[0.99] flex items-center justify-center gap-2 cursor-pointer disabled:opacity-60"
        >
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                <polyline points="22 4 12 14.01 9 11.01"/>
            </svg>
            <span x-text="isSubmitting ? 'MENGIRIM...' : (isCompressing ? 'MENGOMPRES GAMBAR...' : 'KIRIM BUKTI PEMBAYARAN')">KIRIM BUKTI PEMBAYARAN</span>
        </x-button>
    </form>
</x-card>
