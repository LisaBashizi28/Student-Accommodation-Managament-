<?php

use App\Livewire\Dashboard;
use App\Livewire\RoomManagement;
use App\Livewire\TenantRegistration;
use App\Livewire\TenantManagement;
use App\Livewire\TenantDetails;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard
    Route::get('/dashboard', Dashboard::class)->name('dashboard');
    
    // Profile (from Breeze)
    Route::view('/profile', 'profile')->name('profile');
    
    // Rooms Management
    Route::get('/rooms', RoomManagement::class)
        ->name('rooms.index')
        ->middleware('can:view rooms');
    
    // Tenant Registration
    Route::get('/rooms/{roomId}/register-tenant', TenantRegistration::class)
        ->name('rooms.register-tenant')
        ->middleware('can:manage tenants');
    
    // Tenant Management
    Route::get('/tenants', TenantManagement::class)
        ->name('tenants.index')
        ->middleware('can:view tenants');
    
    // Tenant Details
    Route::get('/tenants/{tenantId}', TenantDetails::class)
        ->name('tenants.details')
        ->middleware('can:view tenants');
    
    // Apartments Management
    Route::get('/apartments', \App\Livewire\ApartmentManagement::class)
        ->name('apartments.index')
        ->middleware('can:view apartments');
    
    // Pre-billing Dashboard
    Route::get('/pre-billing', \App\Livewire\PreBilling\PreBillingDashboard::class)
        ->name('pre-billing.dashboard')
        ->middleware('can:create pre-billing');
    
    // Payment Reminders
    Route::get('/payment-reminders', \App\Livewire\PaymentReminders\Index::class)
        ->name('payment-reminders.index')
        ->middleware('can:send payment reminders');
    
    // ========== NEW BILLING ROUTES ==========
    
    // Admin/Residence Manager Pre-Billing
    Route::middleware(['can:pre-bill tenants'])->group(function () {
        Route::get('/tenants/pre-billing', \App\Livewire\TenantPreBilling::class)
            ->name('tenants.pre-billing');
            
        Route::get('/tenants/{tenant}/history', function ($tenantId) {
            $tenant = \App\Models\Tenant::with('preBillingHistory.performedBy')->findOrFail($tenantId);
            return view('tenants.history', compact('tenant'));
        })->name('tenants.history');
    });
    
    // Finance Billing
    Route::middleware(['can:generate invoices'])->group(function () {
        Route::get('/finance/billing', \App\Livewire\FinanceBilling::class)
            ->name('finance.billing');
    });
});

require __DIR__.'/auth.php';