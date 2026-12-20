<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Middleware\TrustProxies;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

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
        if ($proxies = config('app.trusted_proxies')) {
            TrustProxies::at($proxies);
        }

        $tooMany = fn (string $field) => fn (Request $request, array $headers) => back()
            ->withInput($request->except(['password', 'password_confirmation', 'code']))
            ->withErrors([$field => 'Too many attempts. Please wait ' . ($headers['Retry-After'] ?? 60) . ' seconds and try again.']);

        // Password guessing: per account and per visitor
        RateLimiter::for('login', function (Request $request) use ($tooMany) {
            $email = is_string($request->input('email')) ? Str::lower($request->input('email')) : '';

            return [
                Limit::perMinute(5)->by("login|{$email}|{$request->ip()}")->response($tooMany('email')),
                Limit::perMinute(20)->by("login|{$request->ip()}")->response($tooMany('email')),
            ];
        });

        // Guessing the 6-digit code: per account, whatever the visitor's address
        RateLimiter::for('two-factor', fn (Request $request) => Limit::perMinute(5)
            ->by('2fa|' . ($request->session()->get('2fa:user_id') ?? $request->ip()))
            ->response($tooMany('code')));

        // Public forms (contact, register, password reset)
        RateLimiter::for('forms', fn (Request $request) => Limit::perMinute(10)
            ->by("form|{$request->path()}|{$request->ip()}")
            ->response($tooMany('email')));
    }
}
