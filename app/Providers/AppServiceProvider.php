<?php

namespace App\Providers;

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
        // Register Livewire components
        Livewire::component('pre-billing.pre-billing-dashboard', \App\Livewire\PreBilling\PreBillingDashboard::class);
        Livewire::component('pre-billing.real-time-status', \App\Livewire\PreBilling\RealTimeStatus::class);
        Livewire::component('pre-billing.batch-items', \App\Livewire\PreBilling\BatchItems::class);
        
        // Set default pagination view
        \Illuminate\Pagination\Paginator::useBootstrap();
    }
}
