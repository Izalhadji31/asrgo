<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Menambahkan header keamanan pada semua respons (temuan F1/F2 hasil pengujian OWASP 5 Okt 2026).
 *
 * Catatan CSP: aplikasi ini memakai Tailwind Play CDN (menyuntik <style> saat runtime) dan
 * Alpine.js (mengevaluasi ekspresi dengan Function), sehingga 'unsafe-inline' dan 'unsafe-eval'
 * masih diperlukan. Konsekuensinya CSP di sini TIDAK menutup celah XSS dari dalam aplikasi,
 * tetapi tetap membatasi sumber daya eksternal yang boleh dimuat (mengurangi eksfiltrasi data).
 * Kalau nanti Tailwind di-build (bukan CDN), 'unsafe-eval' masih perlu untuk Alpine.
 */
class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        // Buang jejak versi PHP kalau php.ini masih expose_php=On (mis. saat deploy di Apache).
        if (function_exists('header_remove')) {
            header_remove('X-Powered-By');
        }

        $response = $next($request);

        $csp = implode('; ', [
            "default-src 'self'",
            "script-src 'self' 'unsafe-inline' 'unsafe-eval' https://app.sandbox.midtrans.com https://app.midtrans.com",
            "style-src 'self' 'unsafe-inline'",
            "img-src 'self' data: blob:",
            "font-src 'self' data:",
            "connect-src 'self' https://app.sandbox.midtrans.com https://api.sandbox.midtrans.com https://app.midtrans.com https://api.midtrans.com",
            "frame-src 'self' https://app.sandbox.midtrans.com https://app.midtrans.com",
            "object-src 'none'",
            "base-uri 'self'",
            "form-action 'self'",
        ]);

        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Content-Security-Policy', $csp);
        $response->headers->set('Permissions-Policy', 'geolocation=(), microphone=(), camera=()');

        // HSTS hanya bermakna lewat HTTPS; dikirim kalau permintaan sudah secure (mis. saat hosting).
        if ($request->isSecure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        return $response;
    }
}
