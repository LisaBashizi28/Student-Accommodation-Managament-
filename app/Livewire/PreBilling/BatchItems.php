<?php

namespace App\Livewire\PreBilling;

use App\Models\PreBilling;
use App\Models\PreBillingItem;
use Livewire\Component;
use Illuminate\Support\Facades\Gate;

class BatchItems extends Component
{
    public $batch;
    public $items = [];
    public $editItemId = null;
    public $editAmount = 0;
    public $editReason = '';
    public $lastUpdated = null;

    protected $listeners = ['batchUpdated' => 'loadItems'];

    public function mount($batchId)
    {
        $this->batch = PreBilling::with(['items.tenant'])->find($batchId);
        $this->loadItems();
    }

    public function loadItems()
    {
        $this->batch->refresh();
        $this->items = $this->batch->items()
            ->with('tenant')
            ->latest()
            ->get();
        
        $this->lastUpdated = $this->batch->updated_at->format('Y-m-d H:i:s');
    }

    public function startEdit($itemId)
    {
        Gate::authorize('adjust balances');
        
        $item = PreBillingItem::find($itemId);
        if ($item && in_array($item->status, ['pending', 'confirmed'])) {
            $this->editItemId = $itemId;
            $this->editAmount = $item->amount;
            $this->editReason = $item->adjustment_reason ?? '';
        }
    }

    public function saveEdit()
    {
        Gate::authorize('adjust balances');
        
        $this->validate([
            'editAmount' => 'required|numeric|min:0',
            'editReason' => 'required|string|min:10|max:500',
        ]);

        $item = PreBillingItem::find($this->editItemId);
        
        if ($item) {
            $item->update([
                'adjusted_amount' => $this->editAmount,
                'adjustment_reason' => $this->editReason,
                'status' => 'adjusted',
                'adjusted_by' => auth()->id(),
                'adjusted_at' => now(),
            ]);

            $this->batch->touch(); // Update batch timestamp
            $this->lastUpdated = now()->format('Y-m-d H:i:s');
            
            $this->reset(['editItemId', 'editAmount', 'editReason']);
            $this->loadItems();
            
            $this->dispatch('notify', [
                'type' => 'success',
                'message' => 'Item adjusted successfully!',
            ]);
        }
    }

    public function removeItem($itemId)
    {
        $item = PreBillingItem::find($itemId);
        
        if ($item && $this->batch->status === 'draft') {
            $item->delete();
            $this->batch->touch();
            $this->lastUpdated = now()->format('Y-m-d H:i:s');
            $this->loadItems();
            
            $this->dispatch('notify', [
                'type' => 'info',
                'message' => 'Item removed from batch.',
            ]);
        }
    }

    public function render()
    {
        return view('livewire.pre-billing.batch-items');
    }
}