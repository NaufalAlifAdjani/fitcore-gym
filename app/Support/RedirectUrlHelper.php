<?php

namespace App\Support;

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
}
