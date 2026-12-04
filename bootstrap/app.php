<?php

use App\Http\Middleware\AutoRedirectMobile;
use App\Http\Middleware\EnsureProfileIsComplete;
use App\Http\Middleware\EnsureTrainerIsActive;
use App\Http\Middleware\EnsureUserHasRole;
use App\Services\ImageUploadService;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\PostTooLargeException;
use Illuminate\Http\Request;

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
    })->create();
