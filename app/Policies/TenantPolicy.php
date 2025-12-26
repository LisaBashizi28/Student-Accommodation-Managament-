<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Tenant;
use Illuminate\Auth\Access\HandlesAuthorization;

class TenantPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
        return $user->can('view tenants');
    }

    public function view(User $user, Tenant $tenant)
    {
        return $user->can('view tenants');
    }

    public function create(User $user)
    {
        return $user->can('manage tenants');
    }

    public function update(User $user, Tenant $tenant)
    {
        return $user->can('manage tenants');
    }

    public function delete(User $user, Tenant $tenant)
    {
        return $user->can('manage tenants');
    }

    public function preBill(User $user, Tenant $tenant)
    {
        // Can only pre-bill active tenants with valid rent
        return $user->can('pre-bill tenants') 
               && $tenant->status === 'active'
               && $tenant->monthly_rent > 0
               && !$tenant->is_pre_billed;
    }

    public function removePreBilling(User $user, Tenant $tenant)
    {
        // Can only remove pre-billing if tenant is pre-billed
        return $user->can('pre-bill tenants') 
               && $tenant->is_pre_billed;
    }

    public function generateInvoice(User $user, Tenant $tenant)
    {
        // Can only generate invoice if tenant is pre-billed
        return $user->can('generate invoices') 
               && $tenant->is_pre_billed
               && $tenant->status === 'active';
    }

    public function viewBillingHistory(User $user, Tenant $tenant)
    {
        return $user->can('view billing history');
    }
}