<?php

namespace App\Livewire;

use App\Models\Tenant;
use App\Models\Site;
use App\Models\PreBillingHistory;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log; // Add this import

class FinanceBilling extends Component
{
    use WithPagination;

    public $search = '';
    public $siteFilter = '';
    public $typeFilter = '';
    public $sortBy = 'updated_at_desc';

    public $selectedTenants = [];
    public $selectAll = false;
    public $showBatchBillModal = false;
    public $showNotesModal = false;
    public $notesContent = '';

    protected $queryString = [
        'search' => ['except' => ''],
        'siteFilter' => ['except' => ''],
        'typeFilter' => ['except' => ''],
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatedSelectAll($value)
    {
        if ($value) {
            $this->selectedTenants = $this->getTenantsQuery()->pluck('id')->toArray();
        } else {
            $this->selectedTenants = [];
        }
    }

    public function showBatchBillModal()
    {
        if (empty($this->selectedTenants)) {
            session()->flash('error', 'Please select at least one tenant.');
            return;
        }

        $this->showBatchBillModal = true;
    }

    public function getSelectedTotal()
    {
        return Tenant::whereIn('id', $this->selectedTenants)->sum('monthly_rent');
    }

    public function showNotes($tenantId)
    {
        $tenant = Tenant::find($tenantId);
        if ($tenant && $tenant->pre_billing_notes) {
            $this->notesContent = $tenant->pre_billing_notes;
            $this->showNotesModal = true;
        }
    }

    public function billSingleTenant($tenantId)
    {
        Gate::authorize('generate invoices');

        $tenant = Tenant::find($tenantId);

        if (!$tenant || !$tenant->is_pre_billed) {
            session()->flash('error', 'Tenant must be pre-billed before invoicing.');
            return;
        }

        try {
            DB::beginTransaction();

            // Mark tenant as invoiced
            $tenant->update([
                'has_invoice' => true,
                'invoiced_at' => now(),
                'invoiced_by' => auth()->id(),
            ]);

            // Record in billing history
            PreBillingHistory::create([
                'tenant_id' => $tenant->id,
                'performed_by' => auth()->id(),
                'action' => 'invoice_generated',
                'amount' => $tenant->monthly_rent,
                'notes' => 'Invoice generated for ' . now()->format('F Y'),
            ]);

            DB::commit();

            session()->flash('success', "Invoice generated for {$tenant->full_name}!");
            $this->resetPage();
        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Failed to generate invoice: ' . $e->getMessage());
        }
    }

    public function generateBatchInvoices()
    {
        Gate::authorize('generate invoices');

        if (empty($this->selectedTenants)) {
            session()->flash('error', 'No tenants selected.');
            return;
        }

        try {
            DB::beginTransaction();

            $tenants = Tenant::whereIn('id', $this->selectedTenants)
                ->where('is_pre_billed', true)
                ->where('status', 'active')
                ->get();

            $successCount = 0;
            $failedCount = 0;

            foreach ($tenants as $tenant) {
                try {
                    // Mark tenant as invoiced
                    $tenant->update([
                        'has_invoice' => true,
                        'invoiced_at' => now(),
                        'invoiced_by' => auth()->id(),
                    ]);

                    // Record in billing history
                    PreBillingHistory::create([
                        'tenant_id' => $tenant->id,
                        'performed_by' => auth()->id(),
                        'action' => 'invoice_generated',
                        'amount' => $tenant->monthly_rent,
                        'notes' => 'Batch invoice generated for ' . now()->format('F Y'),
                    ]);

                    $successCount++;
                } catch (\Exception $e) {
                    $failedCount++;
                    // Fixed: Using Log facade instead of \Log
                    Log::error("Failed to bill tenant {$tenant->id}: " . $e->getMessage());
                }
            }

            DB::commit();

            $this->selectedTenants = [];
            $this->showBatchBillModal = false;

            if ($failedCount === 0) {
                session()->flash('success', "Successfully generated {$successCount} invoices!");
            } else {
                session()->flash('warning', "Generated {$successCount} invoices. {$failedCount} failed.");
            }

            $this->resetPage();

        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Batch billing failed: ' . $e->getMessage());
        }
    }

    private function getTenantsQuery()
    {
        $query = Tenant::query()
           ->where('is_pre_billed', true)
            ->where('status', 'active')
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
            });

        // Apply sorting
        switch ($this->sortBy) {
            case 'pre_billed_at_asc':
                $query->orderBy('updated_at', 'asc');
                break;
            case 'amount_desc':
                $query->orderBy('monthly_rent', 'desc');
                break;
            case 'amount_asc':
                $query->orderBy('monthly_rent', 'asc');
                break;
            default: // pre_billed_at_desc
                $query->orderBy('updated_at', 'desc');
        }

        return $query;
    }

    public function render()
    {
        $tenants = $this->getTenantsQuery()->paginate(20);

        $sites = Site::where('is_active', true)->get();

        // Statistics
        $preBilledCount = Tenant::where('is_pre_billed', true)->where('status', 'active')->count();
        $totalValue = Tenant::where('is_pre_billed', true)->where('status', 'active')->sum('monthly_rent');

        $billedToday = PreBillingHistory::where('action', 'invoice_generated')
            ->whereDate('created_at', today())
            ->count();

        $monthTotal = PreBillingHistory::where('action', 'invoice_generated')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('amount');

        return view('livewire.finance-billing', [
            'tenants' => $tenants,
            'sites' => $sites,
            'preBilledCount' => $preBilledCount,
            'totalValue' => $totalValue,
            'billedToday' => $billedToday,
            'monthTotal' => $monthTotal,
        ]);
    }
}