<?php

use App\Http\Middleware\AutoRedirectMobile;
use App\Http\Middleware\EnsureProfileIsComplete;
use App\Http\Middleware\EnsureTrainerIsActive;
use App\Http\Middleware\EnsureUserHasRole;
use App\Services\ImageUploadService;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Exceptions\PostTooLargeException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: '*');

        $middleware->web(append: [
            EnsureTrainerIsActive::class,
            AutoRedirectMobile::class,
        ]);

        $middleware->alias([
            'role' => EnsureUserHasRole::class,
            'profile.complete' => EnsureProfileIsComplete::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        $exceptions->render(function (PostTooLargeException $e, Request $request) {
            $limits = ImageUploadService::getUploadLimits();
            $message = "Ukuran berkas yang diunggah melebihi batas maksimal server ({$limits['effective_max_label']}). Silakan pilih gambar dengan ukuran lebih kecil.";
            $isPaymentUpload = $request->routeIs('*.payment*', '*.upload-proof*', '*.submit-proof*', '*.checkout*')
                || str_contains($request->path(), 'payment')
                || str_contains($request->path(), 'upload')
                || str_contains($request->path(), 'checkout');
            $errorField = $isPaymentUpload ? 'proof_image' : 'avatar';

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => $message,
                    'errors' => [$errorField => [$message]],
                ], 413);
            }

            $fallbackUrl = url()->previous() ?: route('profile.edit');

            return redirect($fallbackUrl)
                ->withErrors([$errorField => $message])
                ->with('error', $message);
        });

        $exceptions->render(function (Throwable $e, Request $request) {
            if ($e instanceof ValidationException || $e instanceof AuthenticationException || $e instanceof HttpResponseException) {
                return null;
            }

            $isJson = $request->is('api/*') || $request->expectsJson() || $request->hasHeader('X-Livewire');

            if ($e instanceof HttpExceptionInterface) {
                $status = $e->getStatusCode();

                if ($isJson) {
                    $neutralMessage = match ($status) {
                        401 => 'Autentikasi diperlukan.',
                        403, 419 => 'Ditolak.',
                        404 => 'Not Found.',
                        429 => 'Terlalu banyak permintaan.',
                        default => $status >= 500 ? 'Terjadi gangguan pada layanan.' : 'Permintaan tidak dapat diproses.',
                    };

                    return response()->json(['message' => $neutralMessage], $status, $e->getHeaders());
                }

                if (view()->exists("errors.{$status}")) {
                    return response()->view("errors.{$status}", [], $status, $e->getHeaders());
                }

                return response()->view('errors.generic', [
                    'code' => (string) $status,
                    'label' => $status >= 500 ? 'Gangguan Layanan' : ($status === 404 ? 'Not Found' : 'Ditolak'),
                    'heading' => $status >= 500 ? 'Terjadi Gangguan' : ($status === 404 ? 'Not Found' : 'Ditolak'),
                    'description' => $status >= 500
                        ? 'Permintaan belum dapat diselesaikan saat ini. Silakan coba kembali beberapa saat lagi.'
                        : 'Permintaan tidak dapat diproses.',
                ], $status, $e->getHeaders());
            }

            if ($isJson) {
                return response()->json(['message' => 'Terjadi gangguan pada layanan.'], 500);
            }

            return response()->view('errors.500', [], 500);
        });
    })->create();
