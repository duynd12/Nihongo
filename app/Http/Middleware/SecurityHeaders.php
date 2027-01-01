<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Vite;
use Symfony\Component\HttpFoundation\Response;

/** Security headers for every web response, including the Content-Security-Policy. */
final class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        // Before rendering: @vite and the inline script in app.blade.php print this nonce.
        $nonce = Vite::useCspNonce();

        /** @var Response $response */
        $response = $next($request);

        $headers = $response->headers;
        $headers->set('X-Content-Type-Options', 'nosniff');
        $headers->set('X-Frame-Options', 'SAMEORIGIN');
        $headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $headers->set('Permissions-Policy', 'camera=(), microphone=(self), geolocation=(), payment=()');

        // Laravel's debug error page (never shown in production) relies on its own inline scripts.
        if (! (config('app.debug') && $response->isServerError())) {
            $headers->set('Content-Security-Policy', $this->policy($nonce, $request->isSecure()));
        }

        if ($request->isSecure()) {
            $headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        return $response;
    }

    private function policy(string $nonce, bool $secure): string
    {
        $dev = $this->viteDevServer();

        $directives = [
            "default-src 'self'",
            // No unsafe-inline and no unsafe-eval: injected scripts do not run.
            trim("script-src 'self' 'nonce-{$nonce}' {$dev}"),
            // Inline styles stay allowed: Vue style bindings, diagrams and toasts set them.
            trim("style-src 'self' 'unsafe-inline' {$dev}"),
            trim("img-src 'self' data: blob: {$dev}"),
            trim("font-src 'self' data: {$dev}"),
            "media-src 'self' blob:",
            trim("connect-src 'self' {$dev} ".str_replace('http', 'ws', $dev)),
            "object-src 'none'",
            "base-uri 'self'",
            "form-action 'self'",
            "frame-ancestors 'self'",
        ];
        if ($secure) {
            $directives[] = 'upgrade-insecure-requests';
        }

        return implode('; ', $directives);
    }

    /** Origin of the Vite dev server while `npm run dev` is running, otherwise empty. */
    private function viteDevServer(): string
    {
        if (app()->isProduction() || ! Vite::isRunningHot()) {
            return '';
        }

        return rtrim(trim((string) file_get_contents(Vite::hotFile())), '/');
    }
}
