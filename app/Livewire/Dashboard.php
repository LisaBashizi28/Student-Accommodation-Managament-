<?php

namespace App\Livewire;

use App\Models\Room;
use App\Models\Apartment;
use App\Models\Tenant;
use App\Models\Payment;
use App\Models\Site;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class Dashboard extends Component
{
    public $view = 'overview'; // overview, students, residence
    
    // Student Accommodation Stats
    public $totalRooms = 0;
    public $vacantRooms = 0;
    public $occupiedRooms = 0;
    public $partiallyOccupiedRooms = 0;
    public $totalBeds = 0;
    public $occupiedBeds = 0;
    public $availableBeds = 0;
    public $unavailableBeds = 0;
    
    // Residential Stats
    public $totalApartments = 0;
    public $vacantApartments = 0;
    public $occupiedApartments = 0;
    
    // General Stats
    public $totalTenants = 0;
    public $studentTenants = 0;
    public $residentialTenants = 0;
    public $totalRevenue = 0;
    public $pendingPayments = 0;
    public $monthlyRevenue = 0;
    public $annualRevenue = 0;

    // Site Info
    public $siteId;
    public $accommodationType;
    public $siteName;

    // Additional properties for the Blade view
    public $averageResidentialRent = 0;
    public $residentialRevenue = 0;
    public $recentTenants = [];

    // Charts data
    public $roomStatusData = [];
    public $tenantTypeData = [];
    public $revenueTrendData = [];

    public function mount()
    {
        $user = Auth::user();
        
        if ($user->hasRole('building_manager') && $user->site_id) {
            $this->siteId = $user->site_id;
            $site = Site::find($user->site_id);
            $this->accommodationType = $site->accommodation_type;
            $this->siteName = $site->name;
            $this->loadSiteStats($user->site_id);
        } else {
            $this->loadGlobalStats();
        }
        
        $this->loadChartData();
        $this->loadRecentTenants();
        $this->calculateResidentialRent();
        $this->calculateResidentialRevenue();
    }

    public function setView($view)
    {
        $this->view = $view;
    }

    private function loadSiteStats($siteId)
    {
        $site = Site::find($siteId);
        
        if ($site->isStudentAccommodation()) {
            $this->loadStudentStats($siteId);
        } elseif ($site->isResidential()) {
            $this->loadResidentialStats($siteId);
        }
        
        $this->loadCommonStats($siteId);
    }

    private function loadGlobalStats()
    {
        $this->loadStudentStats();
        $this->loadResidentialStats();
        $this->loadCommonStats();
    }

    private function loadStudentStats($siteId = null)
    {
        $roomsQuery = Room::query();
        
        if ($siteId) {
            $roomsQuery->whereHas('floor.unit.block.site', function($q) use ($siteId) {
                $q->where('id', $siteId);
            });
        }

        $this->totalRooms = $roomsQuery->count();
        $this->vacantRooms = (clone $roomsQuery)->where('status', 'vacant')->count();
        $this->occupiedRooms = (clone $roomsQuery)->where('status', 'occupied')->count();

        // Calculate bed statistics
        $this->totalBeds = (clone $roomsQuery)->sum('capacity');
        
        $bedsQuery = DB::table('beds')
            ->join('rooms', 'beds.room_id', '=', 'rooms.id');
        
        if ($siteId) {
            $bedsQuery->join('floors', 'rooms.floor_id', '=', 'floors.id')
                ->join('units', 'floors.unit_id', '=', 'units.id')
                ->join('blocks', 'units.block_id', '=', 'blocks.id')
                ->where('blocks.site_id', $siteId);
        }
        
        $this->occupiedBeds = (clone $bedsQuery)->where('beds.is_occupied', true)->count();
        $this->availableBeds = $this->totalBeds - $this->occupiedBeds;
        
        // Unavailable beds (in locked or maintenance rooms)
        $unavailableRoomsQuery = (clone $roomsQuery)
            ->whereIn('status', ['locked', 'maintenance']);
        $this->unavailableBeds = $unavailableRoomsQuery->sum('capacity');

        // Partially occupied rooms
        $this->partiallyOccupiedRooms = (clone $roomsQuery)
            ->where('status', 'occupied')
            ->whereRaw('(SELECT COUNT(*) FROM beds WHERE beds.room_id = rooms.id AND beds.is_occupied = true) < rooms.capacity')
            ->whereRaw('(SELECT COUNT(*) FROM beds WHERE beds.room_id = rooms.id AND beds.is_occupied = true) > 0')
            ->count();
    }

    private function loadResidentialStats($siteId = null)
    {
        $apartmentsQuery = Apartment::query();
        
        if ($siteId) {
            $apartmentsQuery->whereHas('floor.unit.block.site', function($q) use ($siteId) {
                $q->where('id', $siteId);
            });
        }

        $this->totalApartments = $apartmentsQuery->count();
        $this->vacantApartments = (clone $apartmentsQuery)->where('status', 'vacant')->count();
        $this->occupiedApartments = (clone $apartmentsQuery)->where('status', 'occupied')->count();
    }

    private function loadCommonStats($siteId = null)
    {
        $tenantsQuery = Tenant::where('status', 'active');
        
        if ($siteId) {
            $tenantsQuery->where(function($q) use ($siteId) {
                $q->whereHas('room.floor.unit.block.site', function($sq) use ($siteId) {
                    $sq->where('id', $siteId);
                })->orWhereHas('apartment.floor.unit.block.site', function($sq) use ($siteId) {
                    $sq->where('id', $siteId);
                });
            });
        }

        $this->totalTenants = $tenantsQuery->count();
        $this->studentTenants = (clone $tenantsQuery)
            ->whereIn('tenant_type', ['cash_student', 'nsfas'])
            ->count();
        $this->residentialTenants = (clone $tenantsQuery)
            ->where('tenant_type', 'residential')
            ->count();

        // Revenue stats - Last 30 days
        $paymentsQuery = Payment::where('status', 'paid')
            ->where('created_at', '>=', now()->subDays(30));
        
        if ($siteId) {
            $paymentsQuery->whereHas('tenant', function($q) use ($siteId) {
                $q->where(function($sq) use ($siteId) {
                    $sq->whereHas('room.floor.unit.block.site', function($ssq) use ($siteId) {
                        $ssq->where('id', $siteId);
                    })->orWhereHas('apartment.floor.unit.block.site', function($ssq) use ($siteId) {
                        $ssq->where('id', $siteId);
                    });
                });
            });
        }

        $this->monthlyRevenue = $paymentsQuery->sum('amount');
        
        // Annual revenue
        $annualPaymentsQuery = Payment::where('status', 'paid')
            ->whereYear('created_at', date('Y'));
            
        if ($siteId) {
            $annualPaymentsQuery->whereHas('tenant', function($q) use ($siteId) {
                $q->where(function($sq) use ($siteId) {
                    $sq->whereHas('room.floor.unit.block.site', function($ssq) use ($siteId) {
                        $ssq->where('id', $siteId);
                    })->orWhereHas('apartment.floor.unit.block.site', function($ssq) use ($siteId) {
                        $ssq->where('id', $siteId);
                    });
                });
            });
        }
        
        $this->annualRevenue = $annualPaymentsQuery->sum('amount');
        $this->totalRevenue = $this->annualRevenue;
        
        // Pending payments
        $pendingQuery = Payment::where('status', 'pending');
        if ($siteId) {
            $pendingQuery->whereHas('tenant', function($q) use ($siteId) {
                $q->where(function($sq) use ($siteId) {
                    $sq->whereHas('room.floor.unit.block.site', function($ssq) use ($siteId) {
                        $ssq->where('id', $siteId);
                    })->orWhereHas('apartment.floor.unit.block.site', function($ssq) use ($siteId) {
                        $ssq->where('id', $siteId);
                    });
                });
            });
        }
        
        $this->pendingPayments = $pendingQuery->count();
    }

    private function loadChartData()
    {
        // Room status data for pie chart
        $this->roomStatusData = [
            'labels' => ['Vacant', 'Occupied', 'Partially Occupied', 'Maintenance'],
            'datasets' => [[
                'data' => [
                    $this->vacantRooms,
                    $this->occupiedRooms,
                    $this->partiallyOccupiedRooms,
                    $this->totalRooms - ($this->vacantRooms + $this->occupiedRooms + $this->partiallyOccupiedRooms)
                ],
                'backgroundColor' => ['#10B981', '#3B82F6', '#F59E0B', '#EF4444'],
            ]]
        ];

        // Tenant type data
        $this->tenantTypeData = [
            'labels' => ['Cash Students', 'NSFAS', 'Residential'],
            'datasets' => [[
                'data' => [
                    Tenant::where('tenant_type', 'cash_student')->where('status', 'active')->count(),
                    Tenant::where('tenant_type', 'nsfas')->where('status', 'active')->count(),
                    Tenant::where('tenant_type', 'residential')->where('status', 'active')->count()
                ],
                'backgroundColor' => ['#10B981', '#3B82F6', '#8B5CF6'],
            ]]
        ];

        // Revenue trend (last 6 months)
        $months = [];
        $revenues = [];
        
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $months[] = $month->format('M');
            
            $revenue = Payment::where('status', 'paid')
                ->whereMonth('created_at', $month->month)
                ->whereYear('created_at', $month->year)
                ->sum('amount');
                
            $revenues[] = $revenue;
        }
        
        $this->revenueTrendData = [
            'labels' => $months,
            'datasets' => [[
                'label' => 'Monthly Revenue',
                'data' => $revenues,
                'borderColor' => '#8B5CF6',
                'backgroundColor' => 'rgba(139, 92, 246, 0.1)',
                'fill' => true,
            ]]
        ];
    }

    private function loadRecentTenants()
    {
        $query = Tenant::with(['room', 'apartment'])
            ->latest()
            ->limit(5);
            
        if ($this->siteId) {
            $query->where(function($q) {
                $q->whereHas('room.floor.unit.block.site', function($sq) {
                    $sq->where('id', $this->siteId);
                })->orWhereHas('apartment.floor.unit.block.site', function($sq) {
                    $sq->where('id', $this->siteId);
                });
            });
        }
        
        $this->recentTenants = $query->get();
    }

    private function calculateResidentialRent()
    {
        $query = Tenant::where('tenant_type', 'residential')
            ->where('status', 'active');
            
        if ($this->siteId) {
            $query->whereHas('apartment.floor.unit.block.site', function($q) {
                $q->where('id', $this->siteId);
            });
        }
        
        $this->averageResidentialRent = $query->avg('monthly_rent') ?? 0;
    }

    private function calculateResidentialRevenue()
    {
        $query = Payment::where('status', 'paid')
            ->whereHas('tenant', function($q) {
                $q->where('tenant_type', 'residential');
            })
            ->where('created_at', '>=', now()->subDays(30));
            
        if ($this->siteId) {
            $query->whereHas('tenant.apartment.floor.unit.block.site', function($q) {
                $q->where('id', $this->siteId);
            });
        }
        
        $this->residentialRevenue = $query->sum('amount');
    }

    public function getOccupancyRateProperty()
    {
        if ($this->totalBeds === 0) return 0;
        return round(($this->occupiedBeds / $this->totalBeds) * 100, 1);
    }

    public function getRevenueGrowth()
    {
        // Calculate revenue growth compared to previous month
        $currentMonthQuery = Payment::where('status', 'paid')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year);
            
        $lastMonthQuery = Payment::where('status', 'paid')
            ->whereMonth('created_at', now()->subMonth()->month)
            ->whereYear('created_at', now()->subMonth()->year);
        
        // Apply site filter if siteId is set
        if ($this->siteId) {
            $currentMonthQuery->whereHas('tenant', function($q) {
                $q->where(function($sq) {
                    $sq->whereHas('room.floor.unit.block.site', function($ssq) {
                        $ssq->where('id', $this->siteId);
                    })->orWhereHas('apartment.floor.unit.block.site', function($ssq) {
                        $ssq->where('id', $this->siteId);
                    });
                });
            });
            
            $lastMonthQuery->whereHas('tenant', function($q) {
                $q->where(function($sq) {
                    $sq->whereHas('room.floor.unit.block.site', function($ssq) {
                        $ssq->where('id', $this->siteId);
                    })->orWhereHas('apartment.floor.unit.block.site', function($ssq) {
                        $ssq->where('id', $this->siteId);
                    });
                });
            });
        }
        
        $currentMonth = $currentMonthQuery->sum('amount');
        $lastMonth = $lastMonthQuery->sum('amount');
            
        if ($lastMonth === 0) return 0;
        
        return round((($currentMonth - $lastMonth) / $lastMonth) * 100, 1);
    }

    public function render()
    {
        return view('livewire.dashboard');
    }
}