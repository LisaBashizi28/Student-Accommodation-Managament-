<?php

namespace App\Providers;

use App\Models\Tenant;
use App\Models\Room;
use App\Policies\TenantPolicy;
use App\Policies\RoomPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Tenant::class => TenantPolicy::class,
        Room::class => RoomPolicy::class,
    ];

    public function boot()
    {
        $this->registerPolicies();

        // Define gates
        Gate::define('view rooms', function ($user) {
            return $user->hasPermissionTo('view rooms');
        });

        Gate::define('manage tenants', function ($user) {
            return $user->hasPermissionTo('manage tenants');
        });

        Gate::define('view tenants', function ($user) {
            return $user->hasPermissionTo('view tenants');
        });

        Gate::define('view apartments', function ($user) {
            return $user->hasPermissionTo('view apartments');
        });

        Gate::define('manage apartments', function ($user) {
            return $user->hasPermissionTo('manage apartments');
        });

        Gate::define('create pre-billing', function ($user) {
            return $user->hasPermissionTo('create pre-billing');
        });

        Gate::define('send payment reminders', function ($user) {
            return $user->hasPermissionTo('send payment reminders');
        });

        // New billing gates
        Gate::define('pre-bill tenants', function ($user) {
            return $user->hasPermissionTo('pre-bill tenants');
        });

        Gate::define('generate invoices', function ($user) {
            return $user->hasPermissionTo('generate invoices');
        });

        Gate::define('view billing history', function ($user) {
            return $user->hasPermissionTo('view billing history');
        });
    }
}