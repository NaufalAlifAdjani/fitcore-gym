<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /**
     * Menandai satu notifikasi sebagai sudah dibaca dan mengarahkan ke URL terkait.
     */
    public function markAsRead(Request $request, string $id): JsonResponse|RedirectResponse
    {
        $notification = $request->user()->notifications()->findOrFail($id);
        $notification->markAsRead();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Notifikasi berhasil ditandai sudah dibaca.',
            ]);
        }

        $url = $notification->data['url'] ?? null;
        if ($url && filter_var($url, FILTER_VALIDATE_URL)) {
            $url = $this->resolveMobileRedirectUrl($request, $url);

            return redirect($url);
        }

        return back();
    }

    /**
     * Memetakan URL tujuan notifikasi ke rute mobile (/m/*) apabila aksi dilakukan dari halaman mobile.
     */
    protected function resolveMobileRedirectUrl(Request $request, string $url): string
    {
        $referer = (string) $request->headers->get('referer', '');
        $refererPath = (string) parse_url($referer, PHP_URL_PATH);

        if (! str_starts_with($refererPath, '/m/')) {
            return $url;
        }

        $targetPath = '/'.ltrim((string) parse_url($url, PHP_URL_PATH), '/');
        $query = (string) parse_url($url, PHP_URL_QUERY);
        $queryParams = [];
        if ($query !== '') {
            parse_str($query, $queryParams);
        }

        $mappedUrl = match ($targetPath) {
            '/pt-sessions/create' => route('mobile.member.pt-sessions.create', $queryParams),
            '/pt-sessions' => route('mobile.member.pt-sessions.index', $queryParams),
            '/member/dashboard' => route('mobile.member.dashboard', $queryParams),
            '/member/card' => route('mobile.member.card', $queryParams),
            '/membership/packages' => route('mobile.member.packages', $queryParams),
            '/member/pt-packages' => route('mobile.member.pt-packages.index', $queryParams),
            '/member/riwayat-transaksi' => route('mobile.member.riwayat-transaksi.index', $queryParams),
            '/trainer/jadwal-sesi' => route('mobile.trainer.sessions.index', $queryParams),
            default => null,
        };

        return $mappedUrl ?? $url;
    }

    /**
     * Menandai semua notifikasi pengguna sebagai sudah dibaca.
     */
    public function markAllAsRead(Request $request): JsonResponse|RedirectResponse
    {
        $request->user()->unreadNotifications->markAsRead();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Semua notifikasi berhasil ditandai sudah dibaca.',
            ]);
        }

        return back()->with('success', 'Semua notifikasi berhasil ditandai sudah dibaca.');
    }
}
