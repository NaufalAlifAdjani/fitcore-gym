<section>
    <header>
        <h2 class="text-lg font-bold font-poppins text-[#16151A]">
            Informasi Profil
        </h2>

        <p class="mt-1 text-xs text-[#565A66]">
            Perbarui data akun, nomor kontak, dan informasi profil Anda.
        </p>
    </header>

    @if (session('warning'))
        <div class="mt-4 p-4 rounded-xl bg-amber-50 border border-amber-300 flex items-start gap-3">
            <svg class="w-5 h-5 text-amber-600 mt-0.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
            <div class="text-xs sm:text-sm text-amber-900 leading-relaxed font-medium">
                {{ session('warning') }}
            </div>
        </div>
    @endif

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    @php
        $limits = $uploadLimits ?? \App\Services\ProfilePhotoService::getUploadLimits();
    @endphp

    <form method="post"
          action="{{ route('profile.update') }}"
          enctype="multipart/form-data"
          class="mt-6 space-y-6"
          x-data="avatarUploader({ maxBytes: {{ $limits['effective_max_bytes'] }}, maxLabel: @js($limits['effective_max_label']), existingAvatarUrl: @js($user->avatar_url) })"
          x-on:submit="submitForm($event, $refs.photo)">
        @csrf
        @method('patch')

        <!-- Foto Profil -->
        <div>
            <x-input-label for="avatar" :value="$user->role === 'member' ? __('Foto Profil (Wajib untuk Check-In)') : __('Foto Profil')" />

            <div class="mt-2 flex items-center gap-4">
                <!-- Current Avatar or Initial -->
                <div x-show="!photoPreview" class="relative shrink-0">
                    @if ($user->avatar_url)
                        <button type="button"
                                x-on:click="openPreviewModal()"
                                title="Klik untuk melihat preview foto profil"
                                class="group relative block rounded-full focus:outline-none focus:ring-2 focus:ring-[#FF5722]/40 cursor-pointer">
                            <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="h-16 w-16 rounded-full object-cover border-2 border-orange-200 shadow-sm group-hover:brightness-95 transition">
                        </button>
                    @else
                        <div class="h-16 w-16 rounded-full bg-orange-100 text-[#FF5722] font-poppins font-bold flex items-center justify-center text-lg border-2 border-orange-200">
                            {{ strtoupper(substr($user->name, 0, 2)) }}
                        </div>
                    @endif
                </div>

                <!-- Live Preview Avatar -->
                <template x-if="photoPreview">
                    <button type="button"
                            x-on:click="openPreviewModal()"
                            title="Klik untuk memperbesar preview foto"
                            class="relative shrink-0 rounded-full focus:outline-none focus:ring-2 focus:ring-[#FF5722]/40 cursor-pointer">
                        <img :src="photoPreview"
                             alt="Preview Foto Profil"
                             class="h-16 w-16 rounded-full object-cover border-2 border-[#FF5722] shadow-sm">
                        <span class="absolute -bottom-1 left-1/2 -translate-x-1/2 px-1.5 py-0.5 rounded-full bg-[#FF5722] text-white text-[9px] font-bold leading-none shadow-sm">
                            Baru
                        </span>
                    </button>
                </template>

                <div class="min-w-0 flex-1">
                    <input id="avatar" name="avatar" type="file" accept="image/jpeg,image/png,image/webp" class="hidden"
                           x-ref="photo"
                           x-on:change="handleFileChange($event)" />

                    <div class="flex flex-wrap items-center gap-2">
                        <button type="button" x-on:click="$refs.photo.click()" x-bind:disabled="isCompressing || isSubmitting" class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-[#E5E7EB] rounded-xl text-xs font-semibold text-[#16151A] hover:bg-slate-50 shadow-sm cursor-pointer transition disabled:opacity-60">
                            <svg class="w-4 h-4 text-[#565A66]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span x-text="isCompressing ? 'Mengompres foto...' : @js($user->avatar_url ? __('Ganti Foto') : __('Pilih Foto Profil'))">{{ $user->avatar_url ? __('Ganti Foto') : __('Pilih Foto Profil') }}</span>
                        </button>

                        <button type="button"
                                x-show="previewModalSrc"
                                x-cloak
                                x-on:click="openPreviewModal()"
                                class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl border border-[#E5E7EB] bg-[#F8F9FA] hover:bg-gray-100 text-xs font-semibold text-[#16151A] cursor-pointer transition">
                            <svg class="w-3.5 h-3.5 text-[#565A66]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <span>Lihat Preview</span>
                        </button>

                        <button type="button"
                                x-show="photoPreview && !isCompressing && !isSubmitting"
                                x-cloak
                                x-on:click="clearFile($refs.photo)"
                                class="inline-flex items-center px-3 py-2 rounded-xl border border-rose-200 bg-rose-50/70 text-xs font-semibold text-rose-600 hover:bg-rose-100 cursor-pointer transition">
                            Batal
                        </button>
                    </div>
                    <p class="text-[11px] text-[#565A66] mt-1">
                        Format: JPG, PNG, WEBP (Batas server: {{ $limits['effective_max_label'] }}, otomatis dikompres sebelum unggah).
                        @if ($user->role === 'member')
                            Foto ini akan dicocokkan oleh staf admin saat Anda check-in.
                        @endif
                    </p>
                    <p x-show="statusMessage" x-text="statusMessage" style="display: none;" class="text-[11px] font-medium text-emerald-600 mt-1"></p>
                    <p x-show="errorMessage" x-text="errorMessage" style="display: none;" class="text-[11px] font-semibold text-rose-600 mt-1"></p>
                </div>
            </div>

            <!-- Panel Preview Foto Baru -->
            <div x-show="photoPreview" x-cloak class="mt-3 rounded-xl border border-[#E5E7EB] bg-[#F8F9FA] p-3 flex items-center gap-3.5">
                <button type="button" x-on:click="openPreviewModal()" class="shrink-0 rounded-xl overflow-hidden border border-orange-200 bg-white cursor-pointer hover:opacity-95 transition">
                    <img :src="photoPreview" alt="Preview Foto Baru" class="w-20 h-20 object-cover">
                </button>
                <div class="min-w-0 flex-1">
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-bold text-[#16151A]">Preview Foto Profil Baru</span>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-orange-50 text-[#FF5722] border border-orange-200">Siap Diunggah</span>
                    </div>
                    <p x-text="photoName || 'Foto terpilih'" class="text-xs text-[#565A66] truncate mt-0.5"></p>
                    <p class="text-[11px] text-[#565A66] mt-1">Klik Simpan Perubahan untuk menerapkan foto profil baru ini.</p>
                </div>
            </div>

            <!-- Modal Preview Foto Penuh -->
            <div x-show="previewModalOpen"
                 x-cloak
                 x-on:keydown.escape.window="closePreviewModal()"
                 class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 p-4"
                 role="dialog"
                 aria-modal="true"
                 aria-label="Preview Foto Profil">
                <div x-on:click.outside="closePreviewModal()" class="relative w-full max-w-md rounded-2xl bg-white p-4 shadow-xl border border-[#E5E7EB]">
                    <div class="flex items-center justify-between gap-3 pb-3 border-b border-[#E5E7EB]">
                        <div>
                            <h3 class="text-sm font-bold text-[#16151A]">Preview Foto Profil</h3>
                            <p class="text-[11px] text-[#565A66]" x-text="photoPreview ? 'Foto baru yang akan diunggah' : 'Foto profil saat ini'"></p>
                        </div>
                        <button type="button" x-on:click="closePreviewModal()" class="p-1.5 rounded-lg text-[#565A66] hover:text-[#16151A] hover:bg-gray-100 cursor-pointer transition" aria-label="Tutup preview">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                    <div class="mt-3 flex items-center justify-center rounded-xl bg-[#F6F6F7] p-3">
                        <img :src="previewModalSrc" alt="Preview Ukuran Penuh Foto Profil" class="max-h-[65vh] w-auto rounded-xl object-contain">
                    </div>
                </div>
            </div>

            <x-input-error class="mt-2" :messages="$errors->get('avatar')" />
        </div>

        <div>
            <x-input-label for="name" value="Nama Lengkap" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" value="Alamat Email" />
            <x-text-input
                id="email"
                name="email"
                type="email"
                class="mt-1 block w-full bg-gray-100/90 text-[#565A66] cursor-not-allowed select-none border-gray-200 focus:border-gray-200 focus:ring-0"
                :value="old('email', $user->email)"
                readonly
                autocomplete="username"
            />
            <p class="text-[11px] text-[#565A66] mt-1">Alamat email akun bersifat permanen dan tidak dapat diubah.</p>
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-xs mt-2 text-[#16151A]">
                        Alamat email Anda belum terverifikasi.

                        <button form="send-verification" class="underline text-xs text-[#565A66] hover:text-[#FF5722] rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#FF5722]">
                            Klik di sini untuk mengirim ulang email verifikasi.
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-xs text-emerald-600">
                            Tautan verifikasi baru telah dikirim ke alamat email Anda.
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div>
            <x-input-label for="phone" :value="__('Nomor Telepon / WhatsApp')" />
            <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full" :value="old('phone', $user->phone)" placeholder="Contoh: 081234567890 atau 6281234567890" autocomplete="tel" />
            <p class="text-[11px] text-[#565A66] mt-1">Nomor dengan awalan 0 atau 8 otomatis dinormalisasi menjadi format 628...</p>
            <x-input-error class="mt-2" :messages="$errors->get('phone')" />
        </div>

        @if ($user->role === 'member')
            <div>
                <x-input-label for="address" :value="__('Alamat Domisili')" />
                <textarea id="address" name="address" rows="3" class="mt-1 block w-full rounded-xl border-[#E5E7EB] bg-white text-[#16151A] text-sm focus:border-[#FF5722] focus:ring-[#FF5722] shadow-sm transition" placeholder="Masukkan alamat lengkap Anda">{{ old('address', $user->memberProfile?->address) }}</textarea>
                <x-input-error class="mt-2" :messages="$errors->get('address')" />
            </div>

            <div>
                <x-input-label for="gender" :value="__('Jenis Kelamin')" />
                <select id="gender" name="gender" class="mt-1 block w-full rounded-xl border-[#E5E7EB] bg-white text-[#16151A] text-sm focus:border-[#FF5722] focus:ring-[#FF5722] shadow-sm transition">
                    <option value="">-- Pilih Jenis Kelamin --</option>
                    <option value="male" {{ old('gender', $user->memberProfile?->gender) === 'male' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="female" {{ old('gender', $user->memberProfile?->gender) === 'female' ? 'selected' : '' }}>Perempuan</option>
                </select>
                <x-input-error class="mt-2" :messages="$errors->get('gender')" />
            </div>
        @elseif ($user->role === 'trainer')
            <div class="rounded-xl bg-[#F6F6F7] border border-[#E5E7EB] p-3.5 flex items-center justify-between gap-3">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#565A66] block">Shift Kerja (Diatur Admin)</span>
                    <span class="text-sm font-semibold text-[#16151A]">Shift {{ $user->shift_label }} ({{ $user->shift_hours_text }})</span>
                </div>
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                    {{ ucfirst($user->status ?? 'active') }}
                </span>
            </div>

            <div>
                <x-input-label for="specialization" :value="__('Spesialisasi Kepelatihan')" />
                <x-text-input id="specialization" name="specialization" type="text" class="mt-1 block w-full" :value="old('specialization', $user->trainerProfile?->specialization)" placeholder="Contoh: Strength & Hypertrophy" />
                <x-input-error class="mt-2" :messages="$errors->get('specialization')" />
            </div>

            <div>
                <x-input-label for="experience" :value="__('Pengalaman Melatih (Tahun)')" />
                <x-text-input id="experience" name="experience" type="number" min="0" max="50" class="mt-1 block w-full" :value="old('experience', $user->trainerProfile?->experience ?? 0)" />
                <x-input-error class="mt-2" :messages="$errors->get('experience')" />
            </div>

            <div>
                <x-input-label for="bio" :value="__('Bio Singkat')" />
                <textarea id="bio" name="bio" rows="3" class="mt-1 block w-full rounded-xl border-[#E5E7EB] bg-white text-[#16151A] text-sm focus:border-[#FF5722] focus:ring-[#FF5722] shadow-sm transition" placeholder="Ceritakan latar belakang dan fokus latihan Anda">{{ old('bio', $user->trainerProfile?->bio) }}</textarea>
                <x-input-error class="mt-2" :messages="$errors->get('bio')" />
            </div>
        @endif

        <div class="flex items-center gap-4">
            <x-primary-button x-bind:disabled="isCompressing || isSubmitting">
                <span x-text="isSubmitting ? 'Menyimpan...' : 'Simpan Perubahan'">Simpan Perubahan</span>
            </x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-xs font-medium text-emerald-600"
                >Profil berhasil disimpan.</p>
            @endif
        </div>
    </form>
</section>
