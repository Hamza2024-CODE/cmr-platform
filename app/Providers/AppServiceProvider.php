<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Force HTTPS URL generation when behind a reverse proxy (ngrok, production load balancer)
        // Only activates when the proxy sends X-Forwarded-Proto: https
        if (request()->header('X-Forwarded-Proto') === 'https') {
            URL::forceScheme('https');
            URL::forceRootUrl(config('app.url'));
        }

        // Set custom SAN3A Apple Pagination View
        Paginator::defaultView('vendor.pagination.san3a');

        // 1. Registration Rate Limiter (5 requests / min per IP)
        RateLimiter::for('registration', function (Request $request) {
            return Limit::perMinute(5)->by($request->ip())->response(function () {
                return response()->json([
                    'message' => __('تم تجاوز الحد المسموح به من محاولات التسجيل. يرجى الانتظار دقيقة واحدة.'),
                ], 429);
            });
        });

        // 2. OTP Request & Verification Limiter (3 per min)
        RateLimiter::for('otp', function (Request $request) {
            $destination = $request->input('phone') ?? $request->input('email') ?? $request->ip();
            return Limit::perMinute(3)->by($destination)->response(function () {
                return response()->json([
                    'message' => __('تجاوزت الحد المسموح لإرسال أو التحقق من رمز OTP. حاول بعد دقيقة.'),
                ], 429);
            });
        });

        // 3. Login Limiter (5 per min)
        RateLimiter::for('login', function (Request $request) {
            $email = (string) $request->input('email');
            return Limit::perMinute(5)->by($email . '|' . $request->ip());
        });

        // 4. API General Limiter (60 per min)
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });
    }
}
