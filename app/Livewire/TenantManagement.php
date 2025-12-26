<?php

namespace App\Livewire;

use App\Models\Tenant;
use App\Models\Site;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;

class TenantManagement extends Component
{
    use WithPagination;

    public $search = '';
    public $tenantTypeFilter = '';
    public $statusFilter = '';
    public $siteFilter = '';
    public $sites;

    public function mount()
    {
        $user = Auth::user();
        
        if ($user->hasRole('building_manager') && $user->site_id) {
            $this->sites = Site::where('id', $user->site_id)->get();
            $this->siteFilter = $user->site_id;
        } else {
            $this->sites = Site::where('is_active', true)->get();
        }
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingTenantTypeFilter()
    {
        $this->resetPage();
    }

    public function updatingStatusFilter()
    {
        $this->resetPage();
    }

    public function updatingSiteFilter()
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = Tenant::with(['room.floor.unit.block.site', 'bed', 'payments']);

        // Search filter
        if ($this->search) {
            $query->where(function($q) {
                $q->where('full_name', 'like', '%' . $this->search . '%')
                  ->orWhere('email', 'like', '%' . $this->search . '%')
                  ->orWhere('student_number', 'like', '%' . $this->search . '%')
                  ->orWhere('id_number', 'like', '%' . $this->search . '%')
                  ->orWhere('phone', 'like', '%' . $this->search . '%');
            });
        }

        // Tenant type filter
        if ($this->tenantTypeFilter) {
            $query->where('tenant_type', $this->tenantTypeFilter);
        }

        // Status filter
        if ($this->statusFilter) {
            $query->where('status', $this->statusFilter);
        }

        // Site filter
        if ($this->siteFilter) {
            $query->whereHas('room.floor.unit.block', function($q) {
                $q->where('site_id', $this->siteFilter);
            });
        }

        $tenants = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('livewire.tenant-management', [
            'tenants' => $tenants,
        ]);
    }
}