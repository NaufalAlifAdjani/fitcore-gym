{{--
ROLE: PERSONAL TRAINER (PT)
MODUL: Profil Pelatih Mobile
VIEW: mobile.trainer.profile.index
LAYOUT: layouts.mobile-trainer
TEMA: LIGHT THEME (#F6F6F7, Surface #FFFFFF, Primary #FF5722, Text #16151A / #565A66)
--}}

@php
    $isPasswordTab = request('tab') === 'password';
    $limits = $uploadLimits ?? \App\Services\ProfilePhotoService::getUploadLimits();
@endphp

<x-layouts.mobile-trainer :title="($isPasswordTab ? 'Ganti Kata Sandi' : 'Profil Pelatih') . ' - FitCore Coach'" active="profile">
    <div class="space-y-4">

        <!-- 1. Header Navigasi Atas -->
        <div class="flex items-center gap-3 pb-1 border-b border-[#E5E7EB]">
            <a href="{{ $isPasswordTab ? route('mobile.trainer.profile.index') : route('mobile.trainer.dashboard') }}"
               class="w-9 h-9 rounded-full bg-white border border-[#E5E7EB] flex items-center justify-center text-[#16151A] hover:bg-gray-50 transition shadow-sm shrink-0">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
            </a>
            <div class="pb-2">
                <h1 class="text-xl font-extrabold font-poppins text-[#16151A] tracking-tight">{{ $isPasswordTab ? 'Ganti Kata Sandi' : 'Profil Pelatih' }}</h1>
                <p class="text-[11px] font-medium text-[#565A66]">{{ $isPasswordTab ? 'Amankan akun Anda dengan kata sandi baru' : 'Kelola informasi akun &amp; performa kepelatihan' }}</p>
            </div>
        </div>

        <!-- Flash Status Notifications -->
        @if (session('status') === 'profile-updated')
            <div class="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-2.5 shadow-sm">
                <div class="w-6 h-6 rounded-full bg-emerald-100 flex items-center justify-center shrink-0 text-emerald-600">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                <span>Informasi profil pelatih berhasil diperbarui!</span>
            </div>
        @endif

        @if (session('status') === 'password-updated')
            <div class="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-2.5 shadow-sm">
                <div class="w-6 h-6 rounded-full bg-emerald-100 flex items-center justify-center shrink-0 text-emerald-600">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                <span>Kata sandi akun berhasil diperbarui!</span>
            </div>
        @endif

        @if ($errors->any() || $errors->updatePassword->any())
            <div class="p-3.5 rounded-2xl bg-red-50 border border-red-200 text-red-700 text-xs font-semibold space-y-1 shadow-sm">
                <div class="flex items-center gap-2 font-bold text-red-800">
                    <svg class="w-4 h-4 text-red-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <span>Terjadi kesalahan input:</span>
                </div>
                <ul class="list-disc list-inside pl-1 text-[11px] text-red-600 space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                    @foreach ($errors->updatePassword->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (!$isPasswordTab)
        <!-- 2. Kartu Identitas Trainer + Statistik Hairline -->
        <div class="bg-white border border-[#E5E7EB] rounded-2xl shadow-sm overflow-hidden">
            <div class="p-5 space-y-4">
                <div class="flex items-center gap-4">
                    @if ($trainer->avatar_url)
                        <img src="{{ $trainer->avatar_url }}" alt="{{ $trainer->name }}" class="w-16 h-16 rounded-full object-cover border border-[#E5E7EB] shrink-0">
                    @else
                        <div class="w-16 h-16 rounded-full bg-orange-50 border border-orange-200 text-[#FF5722] flex items-center justify-center font-poppins font-extrabold text-xl shrink-0">
                            {{ strtoupper(substr($trainer->name, 0, 2)) }}
                        </div>
                    @endif

                    <div class="flex-1 min-w-0">
                        <h2 class="text-base font-extrabold font-poppins text-[#16151A] truncate tracking-tight">
                            {{ str_starts_with($trainer->name, 'Coach') ? $trainer->name : 'Coach ' . $trainer->name }}
                        </h2>
                        <p class="text-xs text-[#565A66] truncate mt-0.5">{{ $trainer->email }}</p>
                        <p class="text-[11px] font-semibold text-[#16151A] mt-1">
                            Shift {{ $trainer->shift_label }} &middot; {{ $profile->experience ?? 1 }} Tahun Pengalaman
                        </p>
                    </div>
                </div>

                <!-- Detail Spesialisasi & Bio -->
                <div class="pt-3 border-t border-[#E5E7EB] space-y-2">
                    <div>
                        <span class="text-[10px] uppercase font-bold tracking-wider text-[#565A66] block">Spesialisasi</span>
                        <span class="text-xs font-bold text-[#16151A] font-poppins block mt-0.5">
                            {{ $profile->specialization ?? 'Strength Training & Hypertrophy' }}
                        </span>
                    </div>

                    @if ($profile && $profile->bio)
                        <div>
                            <span class="text-[10px] uppercase font-bold tracking-wider text-[#565A66] block">Bio Singkat</span>
                            <p class="text-xs text-[#565A66] mt-0.5 leading-relaxed">
                                {{ $profile->bio }}
                            </p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Statistik Kepelatihan Hairline 3-Kolom -->
            <div class="grid grid-cols-3 border-t border-[#E5E7EB] divide-x divide-[#E5E7EB] text-center bg-[#FAFAFA]">
                <div class="p-3.5">
                    <span class="text-[9px] uppercase font-bold tracking-wider text-[#565A66] block">Sesi Selesai</span>
                    <span class="text-lg font-extrabold font-poppins text-[#16151A] block mt-0.5 tabular-nums">{{ $completedSessions }}</span>
                </div>

                <div class="p-3.5">
                    <span class="text-[9px] uppercase font-bold tracking-wider text-[#565A66] block">Total Klien</span>
                    <span class="text-lg font-extrabold font-poppins text-[#16151A] block mt-0.5 tabular-nums">{{ $activeMembersCount }}</span>
                </div>

                <div class="p-3.5">
                    <span class="text-[9px] uppercase font-bold tracking-wider text-[#565A66] block">Estimasi Komisi</span>
                    <span class="text-sm font-extrabold font-poppins text-[#FF5722] block mt-1 truncate tabular-nums">Rp {{ number_format($estimatedCommission, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <!-- 4. Form Pengaturan Profil Pelatih -->
        <div id="edit-profile" class="bg-white border border-[#E5E7EB] rounded-2xl p-5 shadow-[0_4px_12px_rgba(0,0,0,0.04)] space-y-4">
            <div class="border-b border-[#E5E7EB] pb-3">
                <h3 class="font-poppins font-extrabold text-sm text-[#16151A]">Pengaturan Profil</h3>
                <p class="text-[11px] text-[#565A66]">Perbarui foto, kontak, spesialisasi, dan bio kepelatihan Anda.</p>
            </div>

            <form method="POST"
                  action="{{ route('profile.update') }}"
                  enctype="multipart/form-data"
                  class="space-y-4"
                  x-data="avatarUploader({ maxBytes: {{ $limits['effective_max_bytes'] }}, maxLabel: @js($limits['effective_max_label']), existingAvatarUrl: @js($trainer->avatar_url) })"
                  x-on:submit="submitForm($event, $refs.trainerPhoto)">
                @csrf
                @method('patch')
                <input type="hidden" name="from_mobile" value="1">

                <!-- Foto Profil -->
                <div class="space-y-1.5 pb-2 border-b border-[#E5E7EB]">
                    <label class="block text-xs font-bold text-[#16151A]">Foto Profil</label>

                    <div class="flex items-center gap-3.5 pt-1">
                        <div x-show="!photoPreview" class="shrink-0">
                            @if ($trainer->avatar_url)
                                <button type="button"
                                        x-on:click="openPreviewModal()"
                                        title="Lihat preview foto profil"
                                        class="block rounded-full focus:outline-none focus:ring-2 focus:ring-[#FF5722]/40 cursor-pointer">
                                    <img src="{{ $trainer->avatar_url }}" alt="{{ $trainer->name }}" class="w-14 h-14 rounded-full object-cover border border-[#E5E7EB] shadow-sm">
                                </button>
                            @else
                                <div class="w-14 h-14 rounded-full bg-orange-50 border border-orange-200 text-[#FF5722] flex items-center justify-center font-poppins font-bold text-sm">
                                    {{ strtoupper(substr($trainer->name, 0, 2)) }}
                                </div>
                            @endif
                        </div>

                        <template x-if="photoPreview">
                            <button type="button"
                                    x-on:click="openPreviewModal()"
                                    title="Perbesar preview foto"
                                    class="relative shrink-0 rounded-full focus:outline-none focus:ring-2 focus:ring-[#FF5722]/40 cursor-pointer">
                                <img :src="photoPreview"
                                     alt="Preview Foto Profil"
                                     class="w-14 h-14 rounded-full object-cover border-2 border-[#FF5722] shadow-sm">
                                <span class="absolute -bottom-1 left-1/2 -translate-x-1/2 px-1.5 py-0.5 rounded-full bg-[#FF5722] text-white text-[9px] font-bold leading-none shadow-sm">
                                    Baru
                                </span>
                            </button>
                        </template>

                        <div class="flex-1 min-w-0">
                            <input id="trainer_mobile_avatar" name="avatar" type="file" accept="image/jpeg,image/png,image/webp" class="hidden"
                                   x-ref="trainerPhoto"
                                   x-on:change="handleFileChange($event)" />

                            <div class="flex flex-wrap items-center gap-2">
                                <button type="button" x-on:click="$refs.trainerPhoto.click()" x-bind:disabled="isCompressing || isSubmitting"
                                        class="px-3.5 py-1.5 rounded-full border border-[#E5E7EB] bg-[#F6F6F7] hover:bg-white text-xs font-semibold text-[#16151A] transition shadow-sm flex items-center gap-1.5 cursor-pointer disabled:opacity-60">
                                    <svg class="w-3.5 h-3.5 text-[#565A66]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <span x-text="isCompressing ? 'Mengompres...' : @js($trainer->avatar_url ? 'Ganti Foto' : 'Unggah Foto')">{{ $trainer->avatar_url ? 'Ganti Foto' : 'Unggah Foto' }}</span>
                                </button>

                                <button type="button"
                                        x-show="previewModalSrc"
                                        x-cloak
                                        x-on:click="openPreviewModal()"
                                        class="px-2.5 py-1.5 rounded-full border border-[#E5E7EB] bg-white text-[11px] font-semibold text-[#16151A] hover:bg-gray-50 cursor-pointer transition">
                                    Preview
                                </button>

                                <button type="button"
                                        x-show="photoPreview && !isCompressing && !isSubmitting"
                                        x-cloak
                                        x-on:click="clearFile($refs.trainerPhoto)"
                                        class="px-2.5 py-1.5 rounded-xl border border-rose-200 bg-rose-50/70 text-[11px] font-semibold text-rose-600 hover:bg-rose-100 cursor-pointer transition">
                                    Batal
                                </button>
                            </div>
                            <p class="text-[10px] text-[#565A66] mt-1">Format JPG, PNG, WEBP (Maks {{ $limits['effective_max_label'] }}, dikompres otomatis).</p>
                            <p x-show="statusMessage" x-text="statusMessage" style="display: none;" class="text-[10px] font-medium text-emerald-600 mt-1"></p>
                            <p x-show="errorMessage" x-text="errorMessage" style="display: none;" class="text-[10px] font-semibold text-red-600 mt-1"></p>
                        </div>
                    </div>

                    <!-- Preview Foto Baru Mobile Trainer -->
                    <div x-show="photoPreview" x-cloak class="mt-2.5 rounded-xl border border-[#E5E7EB] bg-[#F8F9FA] p-2.5 flex items-center gap-3">
                        <button type="button" x-on:click="openPreviewModal()" class="shrink-0 rounded-xl overflow-hidden border border-orange-200 bg-white cursor-pointer">
                            <img :src="photoPreview" alt="Preview Foto Baru" class="w-16 h-16 object-cover">
                        </button>
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-1.5">
                                <span class="text-[11px] font-bold text-[#16151A]">Preview Foto Baru</span>
                                <span class="px-1.5 py-0.5 rounded-full text-[9px] font-semibold bg-orange-50 text-[#FF5722] border border-orange-200">Siap Disimpan</span>
                            </div>
                            <p x-text="photoName || 'Foto terpilih'" class="text-[11px] text-[#565A66] truncate mt-0.5"></p>
                            <button type="button" x-on:click="openPreviewModal()" class="text-[11px] font-semibold text-[#FF5722] mt-1 cursor-pointer">
                                Perbesar Foto
                            </button>
                        </div>
                    </div>

                    <!-- Modal Preview Foto Mobile Trainer -->
                    <div x-show="previewModalOpen"
                         x-cloak
                         x-on:keydown.escape.window="closePreviewModal()"
                         class="fixed inset-0 z-50 flex items-center justify-center bg-black/75 p-4"
                         role="dialog"
                         aria-modal="true"
                         aria-label="Preview Foto Profil">
                        <div x-on:click.outside="closePreviewModal()" class="relative w-full max-w-sm rounded-2xl bg-white p-3.5 shadow-xl border border-[#E5E7EB]">
                            <div class="flex items-center justify-between gap-2 pb-2.5 border-b border-[#E5E7EB]">
                                <div>
                                    <h3 class="text-xs font-bold text-[#16151A]">Preview Foto Profil</h3>
                                    <p class="text-[10px] text-[#565A66]" x-text="photoPreview ? 'Foto baru yang akan diunggah' : 'Foto profil saat ini'"></p>
                                </div>
                                <button type="button" x-on:click="closePreviewModal()" class="p-1 rounded-lg text-[#565A66] hover:text-[#16151A] hover:bg-gray-100 cursor-pointer" aria-label="Tutup preview">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>
                            <div class="mt-3 flex items-center justify-center rounded-xl bg-[#F6F6F7] p-2.5">
                                <img :src="previewModalSrc" alt="Preview Ukuran Penuh Foto Profil" class="max-h-[65vh] w-auto rounded-xl object-contain">
                            </div>
                        </div>
                    </div>

                    @error('avatar')
                        <p class="text-[11px] font-semibold text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Nama Lengkap -->
                <div class="space-y-1">
                    <label for="trainer_name" class="block text-xs font-bold text-[#16151A]">Nama Lengkap</label>
                    <input id="trainer_name" name="name" type="text" required value="{{ old('name', $trainer->name) }}"
                           class="w-full px-3.5 py-2.5 text-xs font-medium rounded-xl border border-[#E5E7EB] bg-[#F6F6F7] text-[#16151A] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#FF5722]/20 focus:border-[#FF5722] transition">
                    @error('name')
                        <p class="text-[11px] font-semibold text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email (Readonly) -->
                <div class="space-y-1">
                    <label for="trainer_email" class="block text-xs font-bold text-[#16151A]">Alamat Email</label>
                    <input id="trainer_email" name="email" type="email" readonly value="{{ old('email', $trainer->email) }}"
                           class="w-full px-3.5 py-2.5 text-xs font-medium rounded-xl border border-[#E5E7EB] bg-gray-100 text-[#565A66] cursor-not-allowed">
                    @error('email')
                        <p class="text-[11px] font-semibold text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Nomor Telepon -->
                <div class="space-y-1">
                    <label for="trainer_phone" class="block text-xs font-bold text-[#16151A]">Nomor Telepon / WhatsApp</label>
                    <input id="trainer_phone" name="phone" type="text" value="{{ old('phone', $trainer->phone) }}" placeholder="Contoh: 081234567890 atau 6281234567890"
                           class="w-full px-3.5 py-2.5 text-xs font-medium rounded-xl border border-[#E5E7EB] bg-[#F6F6F7] text-[#16151A] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#FF5722]/20 focus:border-[#FF5722] transition">
                    <p class="text-[10px] text-[#565A66] mt-0.5">Nomor dengan awalan 0 atau 8 otomatis disimpan dalam format 628...</p>
                    @error('phone')
                        <p class="text-[11px] font-semibold text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Spesialisasi -->
                <div class="space-y-1">
                    <label for="trainer_specialization" class="block text-xs font-bold text-[#16151A]">Spesialisasi Kepelatihan</label>
                    <input id="trainer_specialization" name="specialization" type="text" value="{{ old('specialization', $profile->specialization ?? '') }}" placeholder="Contoh: Strength & Hypertrophy"
                           class="w-full px-3.5 py-2.5 text-xs font-medium rounded-xl border border-[#E5E7EB] bg-[#F6F6F7] text-[#16151A] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#FF5722]/20 focus:border-[#FF5722] transition">
                    @error('specialization')
                        <p class="text-[11px] font-semibold text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Pengalaman -->
                <div class="space-y-1">
                    <label for="trainer_experience" class="block text-xs font-bold text-[#16151A]">Pengalaman Melatih (Tahun)</label>
                    <input id="trainer_experience" name="experience" type="number" min="0" max="50" value="{{ old('experience', $profile->experience ?? 0) }}"
                           class="w-full px-3.5 py-2.5 text-xs font-medium rounded-xl border border-[#E5E7EB] bg-[#F6F6F7] text-[#16151A] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#FF5722]/20 focus:border-[#FF5722] transition">
                    @error('experience')
                        <p class="text-[11px] font-semibold text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Bio Singkat -->
                <div class="space-y-1">
                    <label for="trainer_bio" class="block text-xs font-bold text-[#16151A]">Bio Singkat</label>
                    <textarea id="trainer_bio" name="bio" rows="3" placeholder="Ceritakan fokus kepelatihan Anda"
                              class="w-full px-3.5 py-2.5 text-xs font-medium rounded-xl border border-[#E5E7EB] bg-[#F6F6F7] text-[#16151A] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#FF5722]/20 focus:border-[#FF5722] transition">{{ old('bio', $profile->bio ?? '') }}</textarea>
                    @error('bio')
                        <p class="text-[11px] font-semibold text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-2">
                    <button type="submit" x-bind:disabled="isCompressing || isSubmitting"
                            class="w-full py-3 rounded-full bg-[#FF5722] hover:bg-[#E64A19] active:scale-[0.99] text-white font-poppins font-bold text-xs uppercase tracking-wider transition shadow-sm flex items-center justify-center gap-2 cursor-pointer disabled:opacity-60">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                        <span x-text="isSubmitting ? 'Menyimpan...' : 'Simpan Perubahan'"></span>
                    </button>
                </div>
            </form>
        </div>

        <!-- 5. Opsi Pengaturan Keamanan -->
        <div class="bg-white border border-[#E5E7EB] rounded-2xl px-5 py-4 shadow-sm">
            <a href="{{ route('mobile.trainer.profile.index', ['tab' => 'password']) }}" class="flex items-center justify-between group">
                <div>
                    <span class="block text-xs font-bold text-[#16151A] group-hover:text-[#FF5722] transition">Ganti Kata Sandi</span>
                    <span class="text-[11px] text-[#565A66]">Amankan akun Anda dengan kata sandi baru</span>
                </div>
                <svg class="w-4 h-4 text-[#565A66] group-hover:translate-x-1 group-hover:text-[#FF5722] transition-transform shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                </svg>
            </a>
        </div>

        <!-- 6. Tombol Logout -->
        <form method="POST" action="{{ route('logout') }}" class="pt-1 pb-6">
            @csrf
            <button type="submit" class="w-full py-3 px-4 rounded-full border border-[#E5E7EB] bg-white hover:bg-rose-50 hover:border-rose-200 hover:text-rose-600 text-[#565A66] font-bold text-xs font-inter flex items-center justify-center gap-2 transition shadow-sm cursor-pointer">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                Keluar dari Akun
            </button>
        </form>

        @else
        <!-- Tab Ganti Kata Sandi -->
        <div class="bg-white border border-[#E5E7EB] rounded-2xl p-5 shadow-[0_4px_12px_rgba(0,0,0,0.04)] space-y-4">
            <div class="border-b border-[#E5E7EB] pb-3">
                <h3 class="font-poppins font-extrabold text-sm text-[#16151A]">Perbarui Kata Sandi</h3>
                <p class="text-[11px] text-[#565A66]">Gunakan kata sandi yang kuat dengan minimal 8 karakter.</p>
            </div>

            <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
                @csrf
                @method('put')

                <div class="space-y-1">
                    <label for="current_password" class="block text-xs font-bold text-[#16151A]">Kata Sandi Saat Ini</label>
                    <input id="current_password" name="current_password" type="password" required autocomplete="current-password"
                           class="w-full px-3.5 py-2.5 text-xs font-medium rounded-xl border border-[#E5E7EB] bg-[#F6F6F7] text-[#16151A] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#FF5722]/20 focus:border-[#FF5722] transition">
                    @error('current_password', 'updatePassword')
                        <p class="text-[11px] font-semibold text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1">
                    <label for="password" class="block text-xs font-bold text-[#16151A]">Kata Sandi Baru</label>
                    <input id="password" name="password" type="password" required autocomplete="new-password"
                           class="w-full px-3.5 py-2.5 text-xs font-medium rounded-xl border border-[#E5E7EB] bg-[#F6F6F7] text-[#16151A] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#FF5722]/20 focus:border-[#FF5722] transition">
                    @error('password', 'updatePassword')
                        <p class="text-[11px] font-semibold text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1">
                    <label for="password_confirmation" class="block text-xs font-bold text-[#16151A]">Ulangi Kata Sandi Baru</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                           class="w-full px-3.5 py-2.5 text-xs font-medium rounded-xl border border-[#E5E7EB] bg-[#F6F6F7] text-[#16151A] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#FF5722]/20 focus:border-[#FF5722] transition">
                    @error('password_confirmation', 'updatePassword')
                        <p class="text-[11px] font-semibold text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-2">
                    <button type="submit"
                            class="w-full py-3 rounded-full bg-[#FF5722] hover:bg-[#E64A19] active:scale-[0.99] text-white font-poppins font-bold text-xs uppercase tracking-wider transition shadow-sm flex items-center justify-center gap-2 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                        <span>Perbarui Kata Sandi</span>
                    </button>
                </div>
            </form>
        </div>
        @endif

    </div>
</x-layouts.mobile-trainer>
