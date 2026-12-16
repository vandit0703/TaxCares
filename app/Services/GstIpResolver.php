<?php

namespace App\Services;

/**
 * Single source of truth for the `ip_address` / `ip-usr` value sent to the
 * GST provider.
 *
 * WhiteBooks (and GSTN behind it) binds an OTP session to the ip_address
 * presented at /authentication/otprequest. The very same value must be sent
 * again at /authentication/authtoken, otherwise the provider answers
 * AUTH4033 "Invalid Session".
 *
 * Because of that, every caller MUST use this one resolver — never a private
 * copy — and the OTP-time result must be persisted and replayed rather than
 * re-resolved. See GstPartiesController::sendOtp()/verifyOtp().
 */
final class GstIpResolver
{
    /**
     * Resolve the public IP to present to the GST provider.
     *
     * Order: GST_PUBLIC_IP -> CF-Connecting-IP -> X-Forwarded-For[0]
     *        -> Client-IP -> REMOTE_ADDR.
     *
     * Loopback, private and link-local addresses are rejected: the provider
     * will not accept them, and on a developer machine REMOTE_ADDR is always
     * one of those. There is deliberately no hard-coded public fallback — if
     * nothing usable is found the caller gets '' and must surface a
     * configuration error instead of silently sending someone else's IP.
     */
    public static function resolve(): string
    {
        $configured = self::normalize((string) env('GST_PUBLIC_IP', ''));

        if ($configured !== '' && self::isUsable($configured)) {
            return $configured;
        }

        $candidates = [];

        if (! empty($_SERVER['HTTP_CF_CONNECTING_IP'])) {
            $candidates[] = explode(',', (string) $_SERVER['HTTP_CF_CONNECTING_IP'])[0];
        }

        if (! empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            foreach (explode(',', (string) $_SERVER['HTTP_X_FORWARDED_FOR']) as $forwarded) {
                $candidates[] = $forwarded;
            }
        }

        if (! empty($_SERVER['HTTP_CLIENT_IP'])) {
            $candidates[] = (string) $_SERVER['HTTP_CLIENT_IP'];
        }

        $candidates[] = (string) ($_SERVER['REMOTE_ADDR'] ?? '');

        foreach ($candidates as $candidate) {
            $candidate = self::normalize($candidate);

            if ($candidate !== '' && self::isUsable($candidate)) {
                return $candidate;
            }
        }

        return '';
    }

    /**
     * Strip transport decoration from an IP candidate.
     *
     * Proxies emit IPv6 in a `Forwarded`/`X-Forwarded-For` chain as
     * `[2409:40c1:2007:c3ad:4532:31dc:a17e:30ec]:52413` or
     * `[2409:40c1:...:30ec]`, neither of which passes FILTER_VALIDATE_IP. The
     * brackets and any port that follows them are removed so the bare address
     * survives. IPv4 is additionally allowed to carry a `:port` suffix.
     *
     * A bare IPv6 address is returned untouched — its own colons are never
     * mistaken for a port separator, so IPv4 is never forced.
     */
    private static function normalize(string $ip): string
    {
        $ip = trim($ip);

        if ($ip === '') {
            return '';
        }

        // [2409::1]:52413 / [2409::1]
        if ($ip[0] === '[') {
            $closing = strpos($ip, ']');

            if ($closing !== false) {
                return trim(substr($ip, 1, $closing - 1));
            }

            return trim(ltrim($ip, '['));
        }

        // 203.0.113.5:52413 — a single colon can only be an IPv4 port.
        if (substr_count($ip, ':') === 1) {
            return trim(explode(':', $ip, 2)[0]);
        }

        return $ip;
    }

    /**
     * A public, routable IP the GST provider will accept.
     */
    public static function isUsable(string $ip): bool
    {
        return filter_var(
            $ip,
            FILTER_VALIDATE_IP,
            FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE
        ) !== false;
    }
}
