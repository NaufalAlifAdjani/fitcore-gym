<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Http\Request;

class RedirectUrlHelper
{
    /**
     * Store a validated internal redirect target into session intended URL when ?redirect= is present.
     */
    public static function storeIntendedFromRequest(Request $request): void
    {
        if (! $request->has('redirect')) {
            return;
        }

        $redirect = $request->query('redirect');
        $safeRedirect = is_string($redirect)
            ? self::sanitizeIntended($redirect, $request)
            : null;

        if ($safeRedirect !== null) {
            session()->put('url.intended', $safeRedirect);
        } else {
            session()->forget('url.intended');
        }
    }

    /**
     * Allow only internal relative paths (starting with '/' but not '//') or same-host HTTP(S) URLs.
     */
    public static function sanitizeIntended(string $redirect, Request $request): ?string
    {
        $candidate = trim($redirect);

        if ($candidate === '' || preg_match('/[\x00-\x1F\x7F]/', $candidate) === 1) {
            return null;
        }

        // Reject backslashes that browsers may normalize into protocol-relative redirects (e.g. \/evil.com).
        if (str_contains($candidate, '\\')) {
            return null;
        }

        if (str_starts_with($candidate, '/')) {
            if (str_starts_with($candidate, '//')) {
                return null;
            }

            $parts = parse_url($candidate);
            if ($parts === false || isset($parts['scheme']) || isset($parts['host']) || isset($parts['user']) || isset($parts['pass'])) {
                return null;
            }

            return $candidate;
        }

        $parts = parse_url($candidate);
        if ($parts === false || isset($parts['user']) || isset($parts['pass'])) {
            return null;
        }

        $scheme = strtolower((string) ($parts['scheme'] ?? ''));
        $host = strtolower((string) ($parts['host'] ?? ''));

        if (! in_array($scheme, ['http', 'https'], true) || $host === '') {
            return null;
        }

        $requestHost = strtolower($request->getHost());
        $appUrlParts = parse_url((string) config('app.url')) ?: [];
        $appHost = strtolower((string) ($appUrlParts['host'] ?? ''));

        $allowedHosts = array_values(array_unique(array_filter([$requestHost, $appHost])));
        if (! in_array($host, $allowedHosts, true)) {
            return null;
        }

        if (isset($parts['port'])) {
            $port = (int) $parts['port'];
            $allowedPorts = array_values(array_unique(array_filter([
                $request->getPort(),
                isset($appUrlParts['port']) ? (int) $appUrlParts['port'] : null,
            ])));

            if (! empty($allowedPorts) && ! in_array($port, $allowedPorts, true)) {
                return null;
            }
        }

        return $candidate;
    }

    /**
     * Resolve a safe home URL according to the authenticated user's role and desktop/mobile context.
     */
    public static function resolveRoleFallbackUrl(?User $user, Request $request): string
    {
        $userAgent = (string) ($request->userAgent() ?? '');
        $isPhone = (bool) preg_match('/(iphone|ipod|android.*mobile|mobile|blackberry|bb10|iemobile|opera mini)/i', $userAgent);
        $isTablet = (bool) preg_match('/(ipad|tablet|(android(?!.*mobile))|silk|playbook)/i', $userAgent);
        $isMobile = $request->is('m') || $request->is('m/*') || ($isPhone && ! $isTablet);

        try {
            if ($user !== null) {
                return match ($user->role) {
                    'owner' => route('admin.dashboard'),
                    'admin' => route('admin.checkin.index'),
                    'trainer' => $isMobile ? route('mobile.trainer.dashboard') : route('trainer.sessions.index'),
                    'member' => $isMobile ? route('mobile.member.dashboard') : route('member.dashboard'),
                    default => $isMobile ? route('mobile.landing.index') : route('landing.index'),
                };
            }

            return $isMobile ? route('mobile.landing.index') : route('landing.index');
        } catch (\Throwable) {
            return $isMobile ? '/m' : '/';
        }
    }

    /**
     * Resolve a safe internal previous URL that prevents open redirects and redirect loops.
     */
    public static function resolveSafePreviousUrl(Request $request, string $fallbackUrl): string
    {
        $candidates = [];

        $referer = $request->headers->get('referer');
        if (is_string($referer) && trim($referer) !== '') {
            $candidates[] = $referer;
        }

        try {
            $previous = url()->previous();
            if (is_string($previous) && trim($previous) !== '') {
                $candidates[] = $previous;
            }
        } catch (\Throwable) {
            // Ignore URL generator errors during fallback
        }

        $currentPath = '/'.ltrim($request->path(), '/');
        $currentQuery = (string) ($request->getQueryString() ?? '');
        $disallowedPaths = ['/logout', '/admin/logout', '/up'];

        foreach ($candidates as $rawCandidate) {
            $sanitized = self::sanitizeIntended($rawCandidate, $request);
            if ($sanitized === null) {
                continue;
            }

            $parts = parse_url($sanitized);
            if ($parts === false) {
                continue;
            }

            $candidatePath = '/'.ltrim((string) ($parts['path'] ?? '/'), '/');
            $candidateQuery = (string) ($parts['query'] ?? '');

            if (in_array(strtolower($candidatePath), $disallowedPaths, true)) {
                continue;
            }

            if ($candidatePath === $currentPath && $candidateQuery === $currentQuery) {
                continue;
            }

            if ($request->isMethod('GET') && $candidatePath === $currentPath) {
                continue;
            }

            return $sanitized;
        }

        return $fallbackUrl;
    }
}
