<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\MemberProfile;
use App\Models\User;
use App\Support\PhoneNumberHelper;
use App\Support\RedirectUrlHelper;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(Request $request): View
    {
        RedirectUrlHelper::storeIntendedFromRequest($request);

        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => PhoneNumberHelper::normalize($request->phone),
            'role' => 'member',
            'status' => 'active',
            'password' => Hash::make($request->password),
        ]);

        MemberProfile::create([
            'user_id' => $user->id,
            'member_code' => 'MEM'.rand(100000, 999999),
        ]);

        try {
            event(new Registered($user));
        } catch (\Throwable $e) {
            Log::error('Gagal mengirim email verifikasi pendaftaran: '.$e->getMessage());
            session()->flash('warning', 'Pendaftaran berhasil! Namun email verifikasi belum terkirim karena kendala koneksi server SMTP. Anda dapat mencoba klik "Kirim Ulang Email Verifikasi".');
        }

        // Pengguna baru tidak langsung login secara otomatis sebelum verifikasi email
        return redirect()->route('login')->with('status', 'Registrasi berhasil! Harap verifikasi email Anda terlebih dahulu sebelum login.');
    }
}
