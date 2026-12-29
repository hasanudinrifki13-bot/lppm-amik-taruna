<?php

namespace App\Providers;

// use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        // 'App\Models\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     */
    // File: app/Providers/AuthServiceProvider.php

    public function boot(): void
    {
        $this->registerPolicies();

        Gate::define('access-lppm', function ($user) {
            return $user->role === 'lppm';
        });

        Gate::define('access-dosen', function ($user) {
            return $user->role === 'dosen';
        });

        Gate::define('access-administrasi', function ($user) {
            return $user->role === 'administrasi';
        });

        Gate::define('access-wadir_ii', function ($user) {
            return $user->role === 'wadir_ii';
        });
    }
}
