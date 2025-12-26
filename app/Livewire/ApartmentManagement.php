<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Floor;
use App\Models\Apartment;
use App\Models\Site;

class ApartmentManagement extends Component
{
    use WithPagination;

    public $selectedSite = null;
    public $selectedFloor = null;
    public $search = '';
    public $statusFilter = 'all';

    protected $queryString = ['search', 'statusFilter'];

    public function mount()
    {
        // Auto-select first site if available
        $firstSite = Site::where('is_active', true)->first();
        if ($firstSite) {
            $this->selectedSite = $firstSite->id;
        }
    }

    public function selectSite($siteId)
    {
        $this->selectedSite = $siteId;
        $this->selectedFloor = null;
        $this->resetPage();
    }

    public function selectFloor($floorId)
    {
        $this->selectedFloor = $floorId;
        $this->resetPage();
    }

    public function clearFloorFilter()
    {
        $this->selectedFloor = null;
        $this->resetPage();
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatusFilter()
    {
        $this->resetPage();
    }

    public function render()
    {
        // Get all active sites
        $sites = Site::where('is_active', true)->get();

        // Get floors for selected site (apartment floors only)
        $floors = collect();
        if ($this->selectedSite) {
            $floors = Floor::where('site_id', $this->selectedSite)
                ->orderBy('floor_number')
                ->get();
        }

        // Get apartments with filters
        $apartments = Apartment::query()
            ->when($this->selectedSite, function ($query) {
                $query->whereHas('floor', function ($q) {
                    $q->where('site_id', $this->selectedSite);
                });
            })
            ->when($this->selectedFloor, function ($query) {
                $query->where('floor_id', $this->selectedFloor);
            })
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('apartment_number', 'like', '%' . $this->search . '%')
                      ->orWhere('description', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->statusFilter !== 'all', function ($query) {
                $query->where('status', $this->statusFilter);
            })
            ->with(['floor.site', 'tenant'])
            ->orderBy('apartment_number')
            ->paginate(12);

        // Statistics
        $stats = [
            'total' => Apartment::count(),
            'vacant' => Apartment::where('status', 'vacant')->count(),
            'occupied' => Apartment::where('status', 'occupied')->count(),
            'maintenance' => Apartment::where('status', 'maintenance')->count(),
        ];

        return view('livewire.apartment-management', [
            'sites' => $sites,
            'floors' => $floors,
            'apartments' => $apartments,
            'stats' => $stats,
        ]);
    }
}