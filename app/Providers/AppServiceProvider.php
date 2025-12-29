<?php

namespace App\Providers;

use App\Models\User;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{

    /**
     * Bootstrap any application services.
     */

    public function boot(): void
    {

        // Gate to access the admin panel.

        Gate::define('access-admin-panel', fn (User $user) => $user->role === 'Admin');

        // Gate to manage users.

        Gate::define('manage-user', function (User $user, User $targetUser) {
            return $user->isAdmin() 
                && $user->id !== $targetUser->id 
                && !$targetUser->isSuperAdmin();
        });

        // Using the paginator.
        
        Paginator::useBootstrapFive();

    }

}