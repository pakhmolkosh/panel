<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    /**
     * افزودن هدرهای امنیتی استاندارد به همه پاسخ‌های وب.
     *
     * - Content-Security-Policy: منابع خارجی قابل بارگذاری نیستند؛
     *   'unsafe-inline' برای script/style لازم است چون viewها اسکریپت و استایل
     *   درون‌خطی دارند (مسیر ارتقا: nonce برای اسکریپت‌ها).
     * - X-Frame-Options: جلوگیری از clickjacking
     * - X-Content-Type-Options: جلوگیری از MIME sniffing
     * - Referrer-Policy: افشای نشدن اطلاعات URL به سایت‌های بیرونی
     * - Permissions-Policy: بستن APIهای مرورگر که استفاده نمی‌شوند
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $csp = implode('; ', [
            "default-src 'self'",
            "script-src 'self' 'unsafe-inline'",
            "style-src 'self' 'unsafe-inline'",
            "img-src 'self' data: blob:",
            "font-src 'self'",
            "connect-src 'self'",
            "media-src 'self' blob:",
            "object-src 'none'",
            "base-uri 'self'",
            "form-action 'self'",
            "frame-ancestors 'self'",
        ]);

        $response->headers->set('Content-Security-Policy', $csp);
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'camera=(), geolocation=(), payment=(), usb=()');

        return $response;
    }
}
