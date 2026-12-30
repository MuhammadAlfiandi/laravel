<?php

namespace App\Http\Middleware;

use Illuminate\Http\Middleware\TrustProxies as Middleware;
use Illuminate\Http\Request;

class TrustProxies extends Middleware
{
    /**
     * The trusted proxies for this application.
     *
     * Trust all proxies so Laravel detects HTTPS/host correctly behind Vercel.
     *
     * @var array<int, string>|string|null
     */
    protected $proxies = '*';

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

    /**
     * Vercel serverless tidak selalu mengisi REMOTE_ADDR. Symfony IpUtils
     * melempar TypeError bila trusted proxy berisi null, yang memicu 500.
     */
    protected function setTrustedProxyIpAddressesToTheCallingIp(Request $request)
    {
        $ip = $request->server->get('REMOTE_ADDR') ?: '127.0.0.1';

        $request->setTrustedProxies([$ip], $this->getTrustedHeaderNames());
    }
}
