<?php

namespace App\Providers;

use App\Models\Post;
use App\Models\ReligiousEvent;
use App\Models\User;
use App\Policies\PostPolicy;
use App\Policies\ReligiousEventPolicy;
use App\Policies\UserPolicy;
use App\Support\LoginThrottle;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Illuminate\Cache\RateLimiting\Limit;

class AppServiceProvider extends ServiceProvider
{
    protected $policies = [
        Post::class => PostPolicy::class,
        ReligiousEvent::class => ReligiousEventPolicy::class,
        User::class => UserPolicy::class,
    ];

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
        Carbon::setLocale('id');

        Gate::define('access-admin', fn (User $user): bool => $user->isAdmin() || $user->isEditor());
        Gate::define('manage-portal', fn (User $user): bool => $user->isAdmin());

        RateLimiter::for(LoginThrottle::LIMITER, function (Request $request): array {
            $email = Str::lower((string) $request->input('email'));

            return [
                Limit::perMinute(LoginThrottle::MAX_PER_EMAIL_AND_IP)
                    ->by($email.'|'.$request->ip()),
                Limit::perMinute(LoginThrottle::MAX_PER_IP)
                    ->by($request->ip()),
            ];
        });
    }
}
