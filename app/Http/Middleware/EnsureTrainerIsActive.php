<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureTrainerIsActive
{
    /**
     * Memastikan akun trainer yang sedang login tetap berstatus aktif.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->isTrainer()) {
            $freshUser = $user->fresh(['trainerProfile']);

            if (! $freshUser || $freshUser->isTrainerInactive()) {
                Auth::guard('web')->logout();

                if ($request->hasSession()) {
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();
                }

                if ($request->expectsJson()) {
                    return response()->json([
                        'message' => 'Akun trainer Anda sedang dinonaktifkan oleh admin. Silakan hubungi administrator.',
                    ], Response::HTTP_FORBIDDEN);
                }

                return redirect()->route('login')->withErrors([
                    'email' => 'Akun trainer Anda sedang dinonaktifkan oleh admin. Silakan hubungi administrator.',
                ]);
            }
        }

        return $next($request);
    }
}
