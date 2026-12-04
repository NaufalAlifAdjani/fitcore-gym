<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\InvalidStateException;
use Symfony\Component\HttpFoundation\RedirectResponse as SymfonyRedirectResponse;

class GoogleAuthController extends Controller
{
    /**
     * Mengarahkan pengguna ke halaman OAuth Google menggunakan Laravel Socialite.
     */
    public function redirectToGoogle(): SymfonyRedirectResponse
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Menangani callback autentikasi dari Google.
     */
    public function handleGoogleCallback(Request $request): RedirectResponse
    {
        if ($request->has('error')) {
            return redirect()->route('login')->withErrors([
                'google' => 'Login Google dibatalkan atau terjadi kesalahan: '.$request->get('error'),
            ]);
        }

        try {
            try {
                $googleUser = Socialite::driver('google')->user();
            } catch (InvalidStateException) {
                // Fallback ke stateless jika session state mismatch (misal: localhost vs 127.0.0.1 atau browser tracking protection)
                $googleUser = Socialite::driver('google')->stateless()->user();
            }

            $googleId = $googleUser->getId();
            $email = $googleUser->getEmail();
            $name = $googleUser->getName() ?: ($email ? explode('@', $email)[0] : 'Member');
            $avatar = $googleUser->getAvatar();

            if (! $email) {
                return redirect()->route('login')->withErrors([
                    'google' => 'Akun Google Anda tidak menyediakan alamat email publik.',
                ]);
            }

            // Cari user lama berdasarkan google_id atau email
            $user = User::where('google_id', $googleId)
                ->orWhere('email', $email)
                ->first();

            if ($user) {
                // Update atribut dan pastikan email_verified_at terisi agar bypass verifikasi email
                $user->forceFill([
                    'google_id' => $user->google_id ?: $googleId,
                    'avatar' => $avatar ?: $user->avatar,
                    'email_verified_at' => $user->email_verified_at ?: now(),
                ])->save();

                // Pastikan memberProfile ada jika rolenya member
                if ($user->role === 'member' && ! $user->memberProfile()->exists()) {
                    $user->memberProfile()->create([
                        'member_code' => 'MBR-'.strtoupper(Str::random(6)),
                    ]);
                }
            } else {
                // Buat user baru dengan role member, status active, password hash acak, dan email terverifikasi
                $user = User::forceCreate([
                    'name' => $name,
                    'email' => $email,
                    'google_id' => $googleId,
                    'avatar' => $avatar,
                    'role' => 'member',
                    'status' => 'active',
                    'password' => Hash::make(Str::random(32)),
                    'email_verified_at' => now(),
                ]);

                // Buatkan juga relasi profil membership
                $user->memberProfile()->create([
                    'member_code' => 'MBR-'.strtoupper(Str::random(6)),
                ]);
            }

            // Validasi: Administrator tidak dapat login melalui portal publik /login
            if ($user->isAdmin()) {
                abort(403, 'Akses Ditolak. Administrator tidak dapat login melalui halaman ini. Halaman ini hanya diperuntukkan bagi Member dan Personal Trainer.');
            }

            // Login user ke sesi aplikasi
            Auth::login($user, remember: true);
            $request->session()->regenerate();

            // Redirect user sesuai role spesifik (Trainer ke dashboard trainer, Member ke dashboard member)
            if ($user->isTrainer()) {
                return redirect()->route('trainer.dashboard');
            }

            return redirect()->route('member.dashboard');
        } catch (\Throwable $e) {
            $errorMessage = $e->getMessage() ?: class_basename($e);

            Log::error('Google OAuth Callback Error: '.$errorMessage, [
                'trace' => $e->getTraceAsString(),
            ]);

            return redirect()->route('login')->withErrors([
                'google' => 'Terjadi kendala saat memproses login Google. Silakan coba beberapa saat lagi.',
            ]);
        }
    }
}
