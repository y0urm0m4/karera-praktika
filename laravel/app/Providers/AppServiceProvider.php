<?php

namespace App\Providers;

use App\Http\Middleware\CheckRole;
use App\Models\User;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;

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
        Paginator::useBootstrapFive();
        Livewire::addPersistentMiddleware([CheckRole::class]);

        Gate::define('manage-applications', static fn (User $user): bool => $user->role?->name === 'admin');
    }
}
