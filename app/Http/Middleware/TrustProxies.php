<?php

namespace App\Http\Middleware;

use Illuminate\Http\Middleware\TrustProxies as Middleware;
use Illuminate\Http\Request;

class TrustProxies extends Middleware
{
    /**
     * Resolve trusted proxies from configuration (avoid wildcard '*' spoofing).
     * Configure TRUSTED_PROXIES in .env (comma-separated IPs/CIDRs, or '*' only behind an isolated reverse proxy).
     *
     * @return array<int, string>|string|null
     */
    protected function proxies(): array|string|null
    {
        $configured = config('app.trusted_proxies');
        if (empty($configured)) {
            return null;
        }
        if ($configured === '*' || is_array($configured)) {
            return $configured;
        }

        return array_values(array_filter(array_map('trim', explode(',', (string) $configured))));
    }

    /**
     * The headers that should be used to detect proxies.
     *
     * @var int
     */
    protected $headers =
        Request::HEADER_X_FORWARDED_FOR |
        Request::HEADER_X_FORWARDED_HOST |
        Request::HEADER_X_FORWARDED_PORT |
        Request::HEADER_X_FORWARDED_PROTO |
        Request::HEADER_X_FORWARDED_AWS_ELB;
}
