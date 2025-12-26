<?php

namespace App\Livewire;

use App\Models\Tenant;
use App\Models\Site;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Gate;

class TenantPreBilling extends Component
{
    use WithPagination;

    public $search = '';
    public $siteFilter = '';
    public $typeFilter = '';
    public $statusFilter = '';
    
    public $showPreBillModal = false;
    public $showRemovePreBillModal = false;
    public $selectedTenant = null;
    public $preBillNotes = '';
    public $removeReason = '';

    protected $queryString = [
        'search' => ['except' => ''],
        'siteFilter' => ['except' => ''],
        'typeFilter' => ['except' => ''],
        'statusFilter' => ['except' => ''],
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function showPreBillModal($tenantId)
    {
        Gate::authorize('pre-bill tenants');
        
        $this->selectedTenant = Tenant::with('preBilledBy')->find($tenantId);
        $this->preBillNotes = '';
        $this->showPreBillModal = true;
    }

    public function showRemovePreBillModal($tenantId)
    {
        Gate::authorize('pre-bill tenants');
        
        $this->selectedTenant = Tenant::with('preBilledBy')->find($tenantId);
        $this->removeReason = '';
        $this->showRemovePreBillModal = true;
    }

    public function preBillTenant()
    {
        Gate::authorize('pre-bill tenants');
        
        if (!$this->selectedTenant) {
            session()->flash('error', 'Tenant not found.');
            return;
        }

        $success = $this->selectedTenant->markAsPreBilled($this->preBillNotes);
        
        if ($success) {
            session()->flash('success', "Tenant {$this->selectedTenant->full_name} has been marked for billing!");
            $this->showPreBillModal = false;
            $this->selectedTenant = null;
            $this->preBillNotes = '';
        } else {
            session()->flash('error', 'Tenant is already pre-billed.');
        }
    }

    public function removePreBill()
    {
        Gate::authorize('pre-bill tenants');
        
        $this->validate([
            'removeReason' => 'required|string|min:10|max:500',
        ]);

        if (!$this->selectedTenant) {
            session()->flash('error', 'Tenant not found.');
            return;
        }

        $success = $this->selectedTenant->removePreBilling($this->removeReason);
        
        if ($success) {
            session()->flash('success', "Pre-billing removed for {$this->selectedTenant->full_name}.");
            $this->showRemovePreBillModal = false;
            $this->selectedTenant = null;
            $this->removeReason = '';
        } else {
            session()->flash('error', 'Tenant is not pre-billed.');
        }
    }

    public function viewHistory($tenantId)
    {
        return redirect()->route('tenants.history', $tenantId);
    }

    private function getTenantsQuery()
    {
        return Tenant::query()
            ->with([
                'room.floor.unit.block.site',
                'apartment.floor.unit.block.site',
                'preBilledBy'
            ])
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('full_name', 'like', "%{$this->search}%")
                      ->orWhere('email', 'like', "%{$this->search}%")
                      ->orWhere('student_number', 'like', "%{$this->search}%");
                });
            })
            ->when($this->siteFilter, function ($query) {
                $query->where(function ($q) {
                    $q->whereHas('room.floor.unit.block.site', function ($sq) {
                        $sq->where('id', $this->siteFilter);
                    })->orWhereHas('apartment.floor.unit.block.site', function ($sq) {
                        $sq->where('id', $this->siteFilter);
                    });
                });
            })
            ->when($this->typeFilter, function ($query) {
                $query->where('tenant_type', $this->typeFilter);
            })
            ->when($this->statusFilter, function ($query) {
                if ($this->statusFilter === 'pre_billed') {
                    $query->preBilled();
                } elseif ($this->statusFilter === 'not_pre_billed') {
                    $query->notPreBilled();
                }
            });
    }

    public function render()
    {
        $tenants = $this->getTenantsQuery()
            ->where('status', 'active')
            ->latest()
            ->paginate(20);

        $sites = Site::where('is_active', true)->get();

        // Statistics
        $totalActive = Tenant::where('status', 'active')->count();
        $preBilled = Tenant::preBilled()->where('status', 'active')->count();
        $readyToBill = Tenant::readyForBilling()->count();
        $totalValue = Tenant::preBilled()
            ->where('status', 'active')
            ->sum('monthly_rent');

        return view('livewire.tenant-pre-billing', [
            'tenants' => $tenants,
            'sites' => $sites,
            'totalActive' => $totalActive,
            'preBilled' => $preBilled,
            'readyToBill' => $readyToBill,
            'totalValue' => $totalValue,
        ]);
    }
}