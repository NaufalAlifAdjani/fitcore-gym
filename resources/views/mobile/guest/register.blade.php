{{--
|--------------------------------------------------------------------------
| FitCore Athletic - Mobile UI
|--------------------------------------------------------------------------
| ROLE         : GUEST / PUBLIK (Non-Authenticated)
| MODUL        : Pendaftaran Akun Member (Register Mobile)
| FILE         : resources/views/mobile/guest/register.blade.php
| LAYOUT       : layouts/mobile-guest.blade.php (:isAuth="true")
| AKSES ROUTE  : /m/register (auto-redirect dari /register pada perangkat mobile)
|--------------------------------------------------------------------------
--}}

<x-layouts.mobile-guest title="Daftar Membership - FitCore Athletic" :isAuth="true">
    <div class="w-full flex flex-col justify-center">

        <!-- Tautan Kembali ke Beranda Mobile -->
        <div class="mb-4">
            <a href="{{ route('mobile.landing.index') }}"
               class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#565A66] hover:text-[#FF5722] transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                </svg>
                <span>Kembali ke Beranda</span>
            </a>
        </div>

        <!-- 1. Header & Brand Identity -->
        <div class="flex flex-col items-center text-center mb-6">
            <a href="{{ route('mobile.landing.index') }}" class="inline-flex items-center justify-center mb-4">
                <img src="{{ asset('images/logo/logo.png') }}" alt="FitCore Athletic" class="h-8 w-auto object-contain">
            </a>

            <h1 class="text-2xl sm:text-3xl font-black font-poppins text-gray-950 leading-tight tracking-tight">
                Daftar Membership<br>
                FITCORE GYM
            </h1>
            <p class="mt-1.5 text-xs text-[#565A66] font-medium font-sans max-w-xs">
                Mulai gaya hidup sehatmu sekarang dengan penawaran membership eksklusif.
            </p>
        </div>

        <!-- 2. Form Card Container (Light Mode & Blaze Orange) -->
        <div class="bg-white rounded-2xl p-5 sm:p-6 shadow-[0_4px_12px_rgba(0,0,0,0.06)] border border-[#E5E7EB]">
            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                <!-- Nama Lengkap -->
                <x-auth-input
                    label="Nama Lengkap"
                    icon="user"
                    type="text"
                    name="name"
                    :value="old('name')"
                    placeholder="Isi nama sesuai KTP"
                    required
                    autofocus />

                <!-- Nomor WhatsApp (+62 Prefix) -->
                <div class="space-y-1.5">
                    <label for="phone" class="block text-xs font-semibold text-gray-900">
                        Nomor WhatsApp
                    </label>
                    <div class="flex rounded-xl overflow-hidden bg-gray-50 border border-gray-200 focus-within:ring-2 focus-within:ring-[#FF5722] focus-within:border-transparent transition">
                        <span class="inline-flex items-center px-3.5 bg-gray-100 text-gray-700 text-sm font-semibold border-r border-gray-200 select-none">
                            +62
                        </span>
                        <input
                            id="phone"
                            type="tel"
                            name="phone"
                            value="{{ old('phone') }}"
                            placeholder="81234567890"
                            required
                            class="w-full px-3.5 py-3 bg-gray-50 text-sm text-gray-900 placeholder-gray-400 focus:outline-none border-none"
                        />
                    </div>
                    <x-input-error :messages="$errors->get('phone')" class="mt-1" />
                </div>

                <!-- Alamat Email -->
                <x-auth-input
                    label="Alamat Email"
                    icon="at"
                    type="email"
                    name="email"
                    :value="old('email')"
                    placeholder="nama@email.com"
                    required />

                <!-- Kata Sandi -->
                <x-auth-input
                    label="Kata Sandi"
                    badge="Min. 8 karakter"
                    icon="lock"
                    type="password"
                    name="password"
                    placeholder="Masukkan kata sandi (min. 8 karakter)"
                    required />

                <!-- Konfirmasi Kata Sandi -->
                <x-auth-input
                    label="Konfirmasi Kata Sandi"
                    icon="lock"
                    type="password"
                    name="password_confirmation"
                    placeholder="Ulangi kata sandi Anda"
                    required />

                <!-- Checkbox Kebijakan Privasi -->
                <div class="pt-1" x-data="{ showPrivacy: false }">
                    <label for="terms" class="flex items-start gap-2.5 cursor-pointer text-xs text-gray-700">
                        <input
                            id="terms"
                            type="checkbox"
                            name="terms"
                            required
                            class="w-4 h-4 mt-0.5 rounded border-gray-300 text-[#FF5722] focus:ring-[#FF5722] shrink-0"
                        />
                        <span class="leading-snug">
                            Saya sudah membaca dan menyetujui
                            <button type="button" @click.prevent="showPrivacy = true" class="text-[#FF5722] font-semibold hover:underline cursor-pointer">Syarat &amp; Ketentuan</button>
                            serta
                            <button type="button" @click.prevent="showPrivacy = true" class="text-[#FF5722] font-semibold hover:underline cursor-pointer">Kebijakan Data Privasi</button> FitCore.
                        </span>
                    </label>
                    <x-input-error :messages="$errors->get('terms')" class="mt-1" />

                    <div x-cloak x-show="showPrivacy" x-transition.opacity @click.self="showPrivacy = false" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 p-4" role="dialog" aria-modal="true">
                        <div class="w-full max-w-sm rounded-2xl bg-white p-5 shadow-xl border border-[#E5E7EB] space-y-3">
                            <div class="flex items-center justify-between border-b border-[#E5E7EB] pb-2.5">
                                <h3 class="font-poppins font-bold text-sm text-[#16151A]">Ketentuan &amp; Privasi FitCore</h3>
                                <button type="button" @click="showPrivacy = false" class="text-[#565A66] hover:text-[#16151A]" aria-label="Tutup">&times;</button>
                            </div>
                            <p class="text-xs text-[#565A66] leading-relaxed">
                                Data akun Anda digunakan untuk aktivasi membership, presensi QR Pass, dan pemesanan sesi Personal Trainer secara aman di sistem FitCore.
                            </p>
                            <div class="flex justify-end">
                                <button type="button" @click="showPrivacy = false" class="px-4 py-1.5 rounded-full bg-[#FF5722] text-white text-xs font-bold">Mengerti</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Submit Button (Daftar Sekarang) -->
                <div class="pt-1">
                    <x-primary-button>
                        Daftar Sekarang
                    </x-primary-button>
                </div>

                <!-- Google Register -->
                <div class="space-y-3 pt-1">
                    <div class="relative flex items-center justify-center">
                        <div class="border-t border-gray-200 w-full"></div>
                        <span class="bg-white px-3 text-xs text-gray-400 font-medium uppercase tracking-wider">atau</span>
                        <div class="border-t border-gray-200 w-full"></div>
                    </div>

                    <a href="{{ route('auth.google') }}"
                       class="w-full flex items-center justify-center gap-3 px-4 py-3 border border-gray-300 rounded-full text-sm font-bold text-gray-700 bg-white hover:bg-gray-50 hover:border-gray-400 transition shadow-sm focus:outline-none focus:ring-2 focus:ring-[#FF5722] focus:ring-offset-2">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24">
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

                <!-- Link Login Mobile -->
                <div class="text-center text-xs text-gray-600 pt-2">
                    <span>Sudah memiliki akun? <a href="{{ route('mobile.login') }}" class="text-[#FF5722] font-bold hover:underline">Masuk di sini</a></span>
                </div>
            </form>
        </div>

    </div>
</x-layouts.mobile-guest>
