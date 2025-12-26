<?php

namespace App\Livewire;

use App\Models\Site;
use App\Models\Block;
use App\Models\Unit;
use App\Models\Floor;
use App\Models\Room;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;

class RoomManagement extends Component
{
    use WithPagination;

    // Properties for filtering
    public $sites = [];
    public $blocks = [];
    public $units = [];
    public $floors = [];
    
    public $selectedSite = '';
    public $selectedBlock = '';
    public $selectedUnit = '';
    public $selectedFloor = '';
    public $statusFilter = '';
    public $occupancyFilter = ''; // NEW: Filter for occupancy levels

    public function mount()
    {
        $user = Auth::user();
        
        if ($user->hasRole('building_manager') && $user->site_id) {
            $this->sites = Site::where('id', $user->site_id)->get();
            $this->selectedSite = $user->site_id;
            $this->loadBlocks();
        } else {
            $this->sites = Site::with('buildingType')->where('is_active', true)->get();
        }
    }

    public function updatedSelectedSite()
    {
        $this->loadBlocks();
        $this->selectedBlock = '';
        $this->selectedUnit = '';
        $this->selectedFloor = '';
        $this->units = [];
        $this->floors = [];
    }

    public function updatedSelectedBlock()
    {
        $this->loadUnits();
        $this->selectedUnit = '';
        $this->selectedFloor = '';
        $this->floors = [];
    }

    public function updatedSelectedUnit()
    {
        $this->loadFloors();
        $this->selectedFloor = '';
    }

    private function loadBlocks()
    {
        if ($this->selectedSite) {
            $this->blocks = Block::where('site_id', $this->selectedSite)
                ->where('is_active', true)
                ->get();
        } else {
            $this->blocks = [];
        }
    }

    private function loadUnits()
    {
        if ($this->selectedBlock) {
            $this->units = Unit::where('block_id', $this->selectedBlock)
                ->where('is_active', true)
                ->get();
        } else {
            $this->units = [];
        }
    }

    private function loadFloors()
    {
        if ($this->selectedUnit) {
            $this->floors = Floor::where('unit_id', $this->selectedUnit)
                ->where('is_active', true)
                ->get();
        } else {
            $this->floors = [];
        }
    }

    public function render()
    {
        $query = Room::with(['floor.unit.block.site', 'beds.tenant']);

        // Apply hierarchy filters
        if ($this->selectedFloor) {
            $query->where('floor_id', $this->selectedFloor);
        } elseif ($this->selectedUnit) {
            $query->whereHas('floor', function($q) {
                $q->where('unit_id', $this->selectedUnit);
            });
        } elseif ($this->selectedBlock) {
            $query->whereHas('floor.unit', function($q) {
                $q->where('block_id', $this->selectedBlock);
            });
        } elseif ($this->selectedSite) {
            $query->whereHas('floor.unit.block', function($q) {
                $q->where('site_id', $this->selectedSite);
            });
        }

        // Apply status filter
        if ($this->statusFilter) {
            $query->where('status', $this->statusFilter);
        }

        // NEW: Apply occupancy filter
        if ($this->occupancyFilter) {
            if ($this->occupancyFilter === 'vacant') {
                // No occupied beds
                $query->whereDoesntHave('beds', function($q) {
                    $q->where('is_occupied', true);
                });
            } elseif ($this->occupancyFilter === 'partially_occupied') {
                // Some beds occupied but not all
                $query->whereHas('beds', function($q) {
                    $q->where('is_occupied', true);
                })->whereRaw('(SELECT COUNT(*) FROM beds WHERE beds.room_id = rooms.id AND beds.is_occupied = true) < rooms.capacity')
                  ->whereRaw('(SELECT COUNT(*) FROM beds WHERE beds.room_id = rooms.id AND beds.is_occupied = true) > 0');
            } elseif ($this->occupancyFilter === 'fully_occupied') {
                // All beds occupied
                $query->whereRaw('(SELECT COUNT(*) FROM beds WHERE beds.room_id = rooms.id AND beds.is_occupied = true) = rooms.capacity');
            }
        }

        $rooms = $query->orderBy('room_number')->paginate(20);

        return view('livewire.room-management', [
            'rooms' => $rooms,
        ]);
    }
}