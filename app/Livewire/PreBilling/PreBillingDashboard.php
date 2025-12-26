<?php

namespace App\Livewire\PreBilling;

use App\Models\PreBilling;
use App\Models\PreBillingItem;
use App\Models\Tenant;
use App\Models\Site;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class PreBillingDashboard extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $currentBatch = null;
    public $selectedTenants = [];
    public $billingPeriodStart;
    public $billingPeriodEnd;
    public $notes = '';
    public $search = '';
    public $siteFilter = '';
    public $tenantTypeFilter = '';
    public $showCreateModal = false;
    public $showReviewModal = false;
    public $showConfirmModal = false;

    // Statistics
    public $totalAmount = 0;
    public $selectedCount = 0;
    public $lastUpdatedAt = null;

    protected $listeners = [
        'refreshDashboard' => '$refresh',
        'batchCreated' => 'handleBatchCreated',
        'batchUpdated' => 'handleBatchUpdated',
    ];

    public function mount()
    {
        $this->billingPeriodStart = now()->startOfMonth()->format('Y-m-d');
        $this->billingPeriodEnd = now()->endOfMonth()->format('Y-m-d');
        $this->loadLatestBatch();
    }

    public function loadLatestBatch()
    {
        $this->currentBatch = PreBilling::latest()->first();
        if ($this->currentBatch) {
            $this->lastUpdatedAt = $this->currentBatch->updated_at->format('Y-m-d H:i:s');
        }
    }

    public function handleBatchCreated($batchId)
    {
        $this->currentBatch = PreBilling::find($batchId);
        $this->lastUpdatedAt = $this->currentBatch->updated_at->format('Y-m-d H:i:s');
    }

    public function handleBatchUpdated($batchId)
    {
        if ($this->currentBatch && $this->currentBatch->id == $batchId) {
            $this->currentBatch->refresh();
            $this->lastUpdatedAt = $this->currentBatch->updated_at->format('Y-m-d H:i:s');
        }
    }

    public function createNewBatch()
    {
        Gate::authorize('create pre-billing');

        $this->validate([
            'billingPeriodStart' => 'required|date',
            'billingPeriodEnd' => 'required|date|after_or_equal:billingPeriodStart',
        ]);

        $batch = PreBilling::create([
            'batch_number' => PreBilling::generateBatchNumber(),
            'billing_period_start' => $this->billingPeriodStart,
            'billing_period_end' => $this->billingPeriodEnd,
            'status' => 'draft',
            'created_by' => Auth::id(),
            'notes' => $this->notes,
        ]);

        $this->currentBatch = $batch;
        $this->lastUpdatedAt = $batch->updated_at->format('Y-m-d H:i:s');
        
        $this->reset(['notes', 'showCreateModal']);
        $this->dispatch('batchCreated', $batch->id);
        
        session()->flash('success', 'New pre-billing batch created successfully!');
    }

    public function selectAllTenants()
    {
        $query = $this->getTenantsQuery();
        $tenantIds = $query->pluck('id')->toArray();
        
        $this->selectedTenants = $tenantIds;
        $this->calculateSelectionTotals();
    }

    public function toggleTenant($tenantId)
    {
        if (in_array($tenantId, $this->selectedTenants)) {
            $this->selectedTenants = array_diff($this->selectedTenants, [$tenantId]);
        } else {
            $this->selectedTenants[] = $tenantId;
        }
        
        $this->calculateSelectionTotals();
    }

    public function calculateSelectionTotals()
    {
        $this->selectedCount = count($this->selectedTenants);
        
        $this->totalAmount = Tenant::whereIn('id', $this->selectedTenants)
            ->sum('monthly_rent');
    }

    public function addToBatch()
    {
        if (!$this->currentBatch || $this->currentBatch->status !== 'draft') {
            session()->flash('error', 'Cannot add items to this batch. Please select a draft batch.');
            return;
        }

        $tenants = Tenant::whereIn('id', $this->selectedTenants)->get();
        
        foreach ($tenants as $tenant) {
            $description = "Monthly rent for {$tenant->full_name}";
            
            // Add additional details based on tenant type
            if ($tenant->tenant_type === 'cash_student') {
                $description .= " (Cash Student)";
            } elseif ($tenant->tenant_type === 'nsfas') {
                $description .= " (NSFAS - {$tenant->funder})";
            } elseif ($tenant->tenant_type === 'residential') {
                $description .= " (Residential)";
            }
            
            PreBillingItem::updateOrCreate(
                [
                    'pre_billing_id' => $this->currentBatch->id,
                    'tenant_id' => $tenant->id,
                ],
                [
                    'amount' => $tenant->monthly_rent,
                    'description' => $description,
                    'status' => 'pending',
                ]
            );
        }

        $this->currentBatch->refresh();
        $this->lastUpdatedAt = $this->currentBatch->updated_at->format('Y-m-d H:i:s');
        
        $this->reset(['selectedTenants']);
        $this->calculateSelectionTotals();
        
        session()->flash('success', 'Tenants added to batch successfully!');
        $this->dispatch('batchUpdated', $this->currentBatch->id);
    }

    public function submitForReview()
    {
        Gate::authorize('review pre-billing');

        if (!$this->currentBatch) {
            session()->flash('error', 'No batch selected.');
            return;
        }

        $itemCount = $this->currentBatch->items()->count();
        
        if ($itemCount === 0) {
            session()->flash('error', 'Cannot submit empty batch for review.');
            return;
        }

        $this->currentBatch->update([
            'status' => 'pending_review',
            'notes' => ($this->currentBatch->notes ?? '') . "\n\nSubmitted for review on " . now()->format('Y-m-d H:i:s'),
        ]);

        $this->lastUpdatedAt = $this->currentBatch->updated_at->format('Y-m-d H:i:s');
        $this->dispatch('batchUpdated', $this->currentBatch->id);
        
        session()->flash('success', 'Batch submitted for finance review!');
        $this->showReviewModal = false;
    }

    public function confirmBatch()
    {
        Gate::authorize('confirm pre-billing');

        if (!$this->currentBatch || $this->currentBatch->status !== 'pending_review') {
            session()->flash('error', 'Batch is not ready for confirmation.');
            return;
        }

        $this->currentBatch->update([
            'status' => 'confirmed',
            'confirmed_by' => Auth::id(),
            'confirmed_at' => now(),
            'notes' => ($this->currentBatch->notes ?? '') . "\n\nConfirmed by Finance on " . now()->format('Y-m-d H:i:s'),
        ]);

        $this->lastUpdatedAt = $this->currentBatch->updated_at->format('Y-m-d H:i:s');
        $this->dispatch('batchUpdated', $this->currentBatch->id);
        
        session()->flash('success', 'Batch confirmed successfully!');
        $this->showConfirmModal = false;
    }

    public function pushToBilling()
    {
        Gate::authorize('push to billing');

        if (!$this->currentBatch || $this->currentBatch->status !== 'confirmed') {
            session()->flash('error', 'Batch must be confirmed before pushing to billing.');
            return;
        }

        // Here you would integrate with your billing system
        // For now, we'll just mark it as billed
        
        $this->currentBatch->update([
            'status' => 'billed',
            'billed_by' => Auth::id(),
            'billed_at' => now(),
            'notes' => ($this->currentBatch->notes ?? '') . "\n\nPushed to billing system on " . now()->format('Y-m-d H:i:s'),
        ]);

        $this->lastUpdatedAt = $this->currentBatch->updated_at->format('Y-m-d H:i:s');
        $this->dispatch('batchUpdated', $this->currentBatch->id);
        
        session()->flash('success', 'Batch pushed to billing system successfully!');
    }

    public function getPeriodDescription()
    {
        if (!$this->currentBatch) return '';
        
        $start = \Carbon\Carbon::parse($this->currentBatch->billing_period_start)->format('M d');
        $end = \Carbon\Carbon::parse($this->currentBatch->billing_period_end)->format('M d, Y');
        
        return "{$start} - {$end}";
    }

    private function getTenantsQuery()
    {
        return Tenant::query()
            ->where('status', 'active')
            ->whereNotNull('monthly_rent')
            ->where('monthly_rent', '>', 0)
            ->with(['room.floor.unit.block.site', 'apartment.floor.unit.block.site'])
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('full_name', 'like', "%{$this->search}%")
                      ->orWhere('email', 'like', "%{$this->search}%")
                      ->orWhere('student_number', 'like', "%{$this->search}%")
                      ->orWhere('id_number', 'like', "%{$this->search}%");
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
            ->when($this->tenantTypeFilter, function ($query) {
                $query->where('tenant_type', $this->tenantTypeFilter);
            });
    }

    public function render()
    {
        $batches = PreBilling::with(['creator', 'confirmer', 'biller'])
            ->latest()
            ->paginate(10);

        $tenants = $this->getTenantsQuery()
            ->paginate(15);

        $sites = Site::where('is_active', true)->get();
        
        $currentBatchItems = $this->currentBatch 
            ? $this->currentBatch->items()
                ->with('tenant')
                ->latest()
                ->get()
            : collect();

        return view('livewire.pre-billing.pre-billing-dashboard', [
            'batches' => $batches,
            'tenants' => $tenants,
            'sites' => $sites,
            'currentBatchItems' => $currentBatchItems,
        ]);
    }
}