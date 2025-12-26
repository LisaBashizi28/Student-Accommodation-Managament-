<?php

namespace App\Livewire\PreBilling;

use App\Models\PreBilling;
use Livewire\Component;

class RealTimeStatus extends Component
{
    public $batchId;
    public $batch;
    public $lastUpdated;
    public $refreshInterval = 30; // seconds

    protected $listeners = ['batchUpdated' => 'refreshData'];

    public function mount($batchId)
    {
        $this->batchId = $batchId;
        $this->refreshData();
    }

    public function refreshData()
    {
        $this->batch = PreBilling::with(['creator', 'confirmer', 'biller'])->find($this->batchId);
        
        if ($this->batch) {
            $this->lastUpdated = $this->batch->updated_at->format('Y-m-d H:i:s');
        }
    }

    public function getStatusColor($status)
    {
        return match($status) {
            'draft' => 'bg-gray-100 text-gray-800',
            'pending_review' => 'bg-yellow-100 text-yellow-800',
            'confirmed' => 'bg-blue-100 text-blue-800',
            'billed' => 'bg-green-100 text-green-800',
            'cancelled' => 'bg-red-100 text-red-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    public function getStatusIcon($status)
    {
        return match($status) {
            'draft' => '📝',
            'pending_review' => '⏳',
            'confirmed' => '✅',
            'billed' => '💰',
            'cancelled' => '❌',
            default => '📄',
        };
    }

    public function render()
    {
        return view('livewire.pre-billing.real-time-status');
    }
}