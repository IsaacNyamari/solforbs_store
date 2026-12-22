<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * 301-redirects GET/HEAD requests arriving on a non-canonical scheme or host
 * (http://, www.) to APP_URL's scheme and host in a single hop, keeping the
 * path and query string. Disabled unless SEO_REDIRECT_TO_CANONICAL_HOST=true.
 */
class RedirectToCanonicalHost
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! config('seo.redirect_to_canonical_host') || ! $request->isMethodSafe()) {
            return $next($request);
        }

        $canonicalScheme = parse_url((string) config('app.url'), PHP_URL_SCHEME);
        $canonicalHost = parse_url((string) config('app.url'), PHP_URL_HOST);

        if (! $canonicalScheme || ! $canonicalHost) {
            return $next($request);
        }

        if ($request->getScheme() === $canonicalScheme && strcasecmp($request->getHost(), $canonicalHost) === 0) {
            return $next($request);
        }

        $port = parse_url((string) config('app.url'), PHP_URL_PORT);

        return redirect()->away(
            $canonicalScheme.'://'.$canonicalHost.($port ? ':'.$port : '').$request->getRequestUri(),
            301,
        );
    }
}
