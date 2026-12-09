<x-guest-layout>
    <!-- Judul & Subjudul Form -->
    <div class="mb-6">
        <h2 class="font-poppins text-2xl sm:text-3xl font-extrabold text-[#16151A] tracking-tight leading-tight">
            Daftar Membership FITCORE ATHLETIC
        </h2>
        <p class="text-gray-500 text-xs sm:text-sm mt-1.5">
            Buat akun member untuk memilih paket membership, check-in QR Pass, dan menjadwalkan sesi PT.
        </p>
    </div>

    <!-- Form Registrasi -->
    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <!-- 1. Nama Lengkap -->
        <div class="space-y-1">
            <label for="name" class="block text-xs font-bold text-gray-900">
                <span class="text-[#FF5722]">*</span> Nama
            </label>
            <input 
                id="name" 
                type="text" 
                name="name" 
                value="{{ old('name') }}" 
                placeholder="Isi nama sesuai KTP" 
                required 
                autofocus 
                class="w-full px-4 py-3 bg-white border border-gray-300 rounded-xl text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#FF5722] focus:border-transparent transition" 
            />
            <x-input-error :messages="$errors->get('name')" class="mt-1" />
        </div>

        <!-- 2. Nomor Handphone (+62 Prefix) -->
        <div class="space-y-1">
            <label for="phone" class="block text-xs font-bold text-gray-900">
                <span class="text-[#FF5722]">*</span> Nomor Handphone
            </label>
            <div class="flex rounded-xl overflow-hidden border border-gray-300 focus-within:ring-2 focus-within:ring-[#FF5722] focus-within:border-transparent transition">
                <span class="inline-flex items-center px-4 bg-gray-50 text-gray-600 text-sm font-semibold border-r border-gray-300 select-none">
                    +62
                </span>
                <input 
                    id="phone" 
                    type="tel" 
                    name="phone" 
                    value="{{ old('phone') }}" 
                    placeholder="82134567890" 
                    required 
                    class="w-full px-4 py-3 bg-white text-sm text-gray-900 placeholder-gray-400 focus:outline-none border-none" 
                />
            </div>
            <x-input-error :messages="$errors->get('phone')" class="mt-1" />
        </div>

        <!-- 3. Email -->
        <div class="space-y-1">
            <label for="email" class="block text-xs font-bold text-gray-900">
                <span class="text-[#FF5722]">*</span> Email
            </label>
            <input 
                id="email" 
                type="email" 
                name="email" 
                value="{{ old('email') }}" 
                placeholder="user@mail.com" 
                required 
                class="w-full px-4 py-3 bg-white border border-gray-300 rounded-xl text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#FF5722] focus:border-transparent transition" 
            />
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <!-- 4. Kata Sandi -->
        <div class="space-y-1" x-data="{ showPassword: false }">
            <label for="password" class="block text-xs font-bold text-gray-900">
                <span class="text-[#FF5722]">*</span> Kata Sandi
            </label>
            <div class="relative flex items-center">
                <input 
                    id="password" 
                    :type="showPassword ? 'text' : 'password'" 
                    name="password" 
                    placeholder="Masukkan kata sandi (min. 8 karakter)" 
                    required 
                    class="w-full pl-4 pr-11 py-3 bg-white border border-gray-300 rounded-xl text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#FF5722] focus:border-transparent transition" 
                />
                <button type="button" @click="showPassword = !showPassword"
                    class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-gray-600 focus:outline-none cursor-pointer"
                    title="Tampilkan / Sembunyikan Kata Sandi">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" x-show="!showPassword">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" x-show="showPassword" x-cloak>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                    </svg>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <!-- 4b. Konfirmasi Kata Sandi -->
        <div class="space-y-1" x-data="{ showPasswordConfirm: false }">
            <label for="password_confirmation" class="block text-xs font-bold text-gray-900">
                <span class="text-[#FF5722]">*</span> Konfirmasi Kata Sandi
            </label>
            <div class="relative flex items-center">
                <input 
                    id="password_confirmation" 
                    :type="showPasswordConfirm ? 'text' : 'password'" 
                    name="password_confirmation" 
                    placeholder="Ulangi kata sandi Anda" 
                    required 
                    class="w-full pl-4 pr-11 py-3 bg-white border border-gray-300 rounded-xl text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#FF5722] focus:border-transparent transition" 
                />
                <button type="button" @click="showPasswordConfirm = !showPasswordConfirm"
                    class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-gray-600 focus:outline-none cursor-pointer"
                    title="Tampilkan / Sembunyikan Konfirmasi Kata Sandi">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" x-show="!showPasswordConfirm">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" x-show="showPasswordConfirm" x-cloak>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                    </svg>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
        </div>

        <!-- 5. Checkbox Kebijakan Privasi -->
        <div class="pt-2" x-data="{ showPrivacy: false }">
            <label class="flex items-start gap-2.5 cursor-pointer text-xs text-gray-700">
                <input
                    type="checkbox"
                    name="terms"
                    required
                    class="w-4 h-4 mt-0.5 rounded border-gray-300 text-[#FF5722] focus:ring-[#FF5722]"
                />
                <span>
                    <span class="text-[#FF5722] font-bold">*</span> Saya sudah baca dan setuju dengan
                    <button type="button" @click.prevent="showPrivacy = true" class="text-[#FF5722] font-semibold hover:underline cursor-pointer">kebijakan data privasi</button>.
                </span>
            </label>
            <x-input-error :messages="$errors->get('terms')" class="mt-1" />

            <div x-cloak x-show="showPrivacy" x-transition.opacity @click.self="showPrivacy = false" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 p-4" role="dialog" aria-modal="true">
                <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl border border-[#E5E7EB] space-y-3">
                    <div class="flex items-center justify-between border-b border-[#E5E7EB] pb-2.5">
                        <h3 class="font-poppins font-bold text-sm text-[#16151A]">Kebijakan Data Privasi FitCore</h3>
                        <button type="button" @click="showPrivacy = false" class="text-[#565A66] hover:text-[#16151A]" aria-label="Tutup">&times;</button>
                    </div>
                    <p class="text-xs text-[#565A66] leading-relaxed">
                        Data nama, nomor WhatsApp, dan email digunakan khusus untuk verifikasi akun member, akses QR check-in studio, serta notifikasi pembayaran dan jadwal Personal Trainer.
                    </p>
                    <div class="flex justify-end">
                        <button type="button" @click="showPrivacy = false" class="px-4 py-1.5 rounded-full bg-[#FF5722] text-white text-xs font-bold">Mengerti</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- 6. Tombol Submit (Daftar sekarang) -->
        <div class="pt-2">
            <button 
                type="submit" 
                class="w-full bg-[#FF5722] hover:bg-[#E64A19] text-white font-bold py-3.5 px-6 rounded-full flex items-center justify-center text-sm shadow-md hover:shadow-lg transition duration-150 focus:outline-none focus:ring-2 focus:ring-[#FF5722] focus:ring-offset-2">
                Daftar sekarang
            </button>
        </div>

        <!-- Divider Atau -->
        <div class="relative flex items-center justify-center pt-1">
            <div class="border-t border-gray-200 w-full"></div>
            <span class="bg-white px-3 text-xs text-gray-400 font-medium uppercase tracking-wider">atau</span>
            <div class="border-t border-gray-200 w-full"></div>
        </div>

        <!-- Tombol Daftar dengan Google -->
        <div>
            <a href="{{ route('auth.google') }}" 
               class="w-full flex items-center justify-center gap-3 px-4 py-3 border border-gray-300 rounded-full text-sm font-bold text-gray-700 bg-white hover:bg-gray-50 hover:border-gray-400 transition shadow-sm focus:outline-none focus:ring-2 focus:ring-[#FF5722] focus:ring-offset-2">
                <svg class="w-4 h-4" viewBox="0 0 24 24">
                    <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                    <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                    <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"/>
                    <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"/>
                </svg>
                <span>Daftar dengan Google</span>
            </a>

            @error('google')
                <p class="text-xs text-[#FF5722] text-center font-medium mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- 7. Link Balik ke Halaman Login -->
        <div class="text-center text-xs text-gray-600 pt-2">
            Sudah memiliki akun? 
            <a href="{{ route('login') }}" class="text-[#FF5722] font-bold hover:underline">
                Masuk di sini
            </a>
        </div>
    </form>
</x-guest-layout>