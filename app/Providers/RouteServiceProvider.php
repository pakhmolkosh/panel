<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * The path to the "home" route for your application.
     *
     * کاربر پس از لاگین به همین مسیر می‌رود؛ همچنین مهمان‌های واردنشده
     * از ریشه سایت به این مسیر یا لاگین هدایت می‌شوند.
     */
    public const HOME = '/dashboard';

    /**
     * Define your route model bindings, pattern filters, and other route configuration.
     */
    public function boot(): void
    {
        $this->configureRateLimiting();

        $this->routes(function () {
            Route::middleware('web')
                ->group(base_path('routes/web.php'));
        });
    }

    /**
     * Configure the rate limiters for the application.
     */
    protected function configureRateLimiting(): void
    {
        // محدودیت کلی برای مسیرهای api
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });

        // محدودیت سرمایش چت: بررسی پیام‌های جدید هر چند ثانیه
        RateLimiter::for('chat', function (Request $request) {
            return Limit::perMinute(120)->by($request->user()?->id ?: $request->ip());
        });

        // محدودیت اکشن‌های حساس احراز هویت (لاگین/ثبت‌نام) — ضد brute-force
        RateLimiter::for('auth-actions', function (Request $request) {
            return Limit::perMinute(10)->by($request->ip());
        });
    }
}
