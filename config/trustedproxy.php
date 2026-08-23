<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Trusted Proxies
    |--------------------------------------------------------------------------
    |
    | This configuration is natively consumed by Laravel's built-in
    | Illuminate\Http\Middleware\TrustProxies middleware (verified against
    | the installed framework at vendor/laravel/framework, line 69):
    |
    |   $trustedIps = $this->proxies() ?: config('trustedproxy.proxies');
    |
    | Set TRUSTED_PROXIES in your .env to the comma-separated IP address(es)
    | of your upstream load balancer(s) or reverse proxy/proxies.
    |
    | IMPORTANT — Do not blindly use '*' without understanding the consequences:
    |   '*'  — Trust the calling IP as the proxy. Only safe when your deployment
    |           architecture guarantees that (a) all inbound traffic passes through
    |           a controlled load balancer and (b) that load balancer strips or
    |           overwrites incoming X-Forwarded-For headers from external clients.
    |           Appropriate for: AWS ALB + Security Groups, Cloudflare + IP allowlist.
    |
    |   '10.0.0.1,10.0.0.2' — Trust only specific proxy IPs. Most secure option
    |           when your LB IP range is predictable (e.g., a VPC-internal ALB).
    |
    |   null  — Trust no proxies. The application reads REMOTE_ADDR directly.
    |           Correct for: direct server deployments with no reverse proxy.
    |           DO NOT use this behind a load balancer — secure cookies and IP-based
    |           rate limiting will break.
    |
    | Production deployment team must set this value explicitly after reviewing
    | the actual network topology. There is no safe universal default.
    |
    */
    'proxies' => env('TRUSTED_PROXIES', null),

    /*
    |--------------------------------------------------------------------------
    | Trusted Proxy Headers
    |--------------------------------------------------------------------------
    |
    | These are the forwarded headers Laravel will trust from the proxies above.
    | The defaults cover the standard X-Forwarded-* suite used by AWS ALB,
    | Cloudflare, Nginx, and most common reverse proxies.
    |
    | Do not narrow these unless you have a specific reason to do so.
    |
    */
    'headers' => \Illuminate\Http\Request::HEADER_X_FORWARDED_FOR |
                 \Illuminate\Http\Request::HEADER_X_FORWARDED_HOST |
                 \Illuminate\Http\Request::HEADER_X_FORWARDED_PORT |
                 \Illuminate\Http\Request::HEADER_X_FORWARDED_PROTO |
                 \Illuminate\Http\Request::HEADER_X_FORWARDED_PREFIX,

];
