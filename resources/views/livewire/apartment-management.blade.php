<div class="p-6 space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Apartment Management</h1>
            <p class="text-gray-600 mt-1">Manage apartments across sites and floors</p>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 font-medium">Total Apartments</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $stats['total'] }}</p>
                </div>
                <div class="bg-purple-100 p-3 rounded-lg">
                    <i class="fas fa-building text-2xl text-purple-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 font-medium">Vacant</p>
                    <p class="text-3xl font-bold text-green-600 mt-2">{{ $stats['vacant'] }}</p>
                    <p class="text-xs text-gray-500 mt-1">
                        {{ $stats['total'] > 0 ? round(($stats['vacant'] / $stats['total']) * 100, 1) : 0 }}% available
                    </p>
                </div>
                <div class="bg-green-100 p-3 rounded-lg">
                    <i class="fas fa-door-open text-2xl text-green-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 font-medium">Occupied</p>
                    <p class="text-3xl font-bold text-blue-600 mt-2">{{ $stats['occupied'] }}</p>
                    <p class="text-xs text-gray-500 mt-1">
                        {{ $stats['total'] > 0 ? round(($stats['occupied'] / $stats['total']) * 100, 1) : 0 }}% occupancy
                    </p>
                </div>
                <div class="bg-blue-100 p-3 rounded-lg">
                    <i class="fas fa-user-check text-2xl text-blue-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 font-medium">Maintenance</p>
                    <p class="text-3xl font-bold text-amber-600 mt-2">{{ $stats['maintenance'] }}</p>
                </div>
                <div class="bg-amber-100 p-3 rounded-lg">
                    <i class="fas fa-tools text-2xl text-amber-600"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters Section -->
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-4">
            <!-- Site Filter -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Site</label>
                <select wire:model.live="selectedSite" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    <option value="">All Sites</option>
                    @foreach($sites as $site)
                        <option value="{{ $site->id }}">{{ $site->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Floor Filter -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Floor</label>
                <div class="flex gap-2">
                    <select wire:model.live="selectedFloor" 
                            class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                            {{ !$selectedSite ? 'disabled' : '' }}>
                        <option value="">All Floors</option>
                        @foreach($floors as $floor)
                            <option value="{{ $floor->id }}">
                                Floor {{ $floor->floor_number }}
                            </option>
                        @endforeach
                    </select>
                    @if($selectedFloor)
                        <button wire:click="clearFloorFilter" 
                                class="px-3 py-2 bg-gray-100 text-gray-600 rounded-lg hover:bg-gray-200">
                            <i class="fas fa-times"></i>
                        </button>
                    @endif
                </div>
            </div>

            <!-- Status Filter -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                <select wire:model.live="statusFilter" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    <option value="all">All Status</option>
                    <option value="vacant">Vacant</option>
                    <option value="occupied">Occupied</option>
                    <option value="maintenance">Maintenance</option>
                </select>
            </div>

            <!-- Search -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Search</label>
                <input type="text" 
                       wire:model.live.debounce.300ms="search" 
                       placeholder="Apartment number..."
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
            </div>
        </div>
    </div>

    <!-- Apartments Grid -->
    @if($apartments->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($apartments as $apartment)
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition-shadow duration-300">
                    <!-- Status Header -->
                    <div class="p-4 {{ 
                        $apartment->status === 'vacant' ? 'bg-green-50 border-b border-green-100' : 
                        ($apartment->status === 'occupied' ? 'bg-blue-50 border-b border-blue-100' : 
                        'bg-amber-50 border-b border-amber-100') 
                    }}">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-bold text-gray-900">
                                Apt {{ $apartment->apartment_number }}
                            </h3>
                            <span class="px-3 py-1 rounded-full text-xs font-semibold {{
                                $apartment->status === 'vacant' ? 'bg-green-100 text-green-700' :
                                ($apartment->status === 'occupied' ? 'bg-blue-100 text-blue-700' :
                                'bg-amber-100 text-amber-700')
                            }}">
                                {{ ucfirst($apartment->status) }}
                            </span>
                        </div>
                    </div>

                    <!-- Apartment Details -->
                    <div class="p-4 space-y-3">
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-map-marker-alt w-5 text-purple-500"></i>
                            <span class="ml-2">{{ $apartment->floor->site->name ?? 'N/A' }}</span>
                        </div>
                        
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-layer-group w-5 text-purple-500"></i>
                            <span class="ml-2">Floor {{ $apartment->floor->floor_number ?? 'N/A' }}</span>
                        </div>

                        @if($apartment->bedrooms)
                            <div class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-bed w-5 text-purple-500"></i>
                                <span class="ml-2">{{ $apartment->bedrooms }} Bedroom(s)</span>
                            </div>
                        @endif

                        @if($apartment->monthly_rent)
                            <div class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-money-bill-wave w-5 text-purple-500"></i>
                                <span class="ml-2 font-semibold text-gray-900">R{{ number_format($apartment->monthly_rent, 2) }}/mo</span>
                            </div>
                        @endif

                        @if($apartment->tenant)
                            <div class="pt-3 border-t border-gray-100">
                                <div class="flex items-center text-sm">
                                    <i class="fas fa-user w-5 text-blue-500"></i>
                                    <span class="ml-2 font-medium text-gray-900">{{ $apartment->tenant->full_name }}</span>
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- Actions -->
                    <div class="px-4 pb-4">
                        <button class="w-full px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors text-sm font-medium">
                            <i class="fas fa-eye mr-2"></i>View Details
                        </button>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $apartments->links() }}
        </div>
    @else
        <div class="bg-white rounded-xl shadow-sm p-12 text-center border border-gray-100">
            <i class="fas fa-building text-6xl text-gray-300 mb-4"></i>
            <h3 class="text-xl font-semibold text-gray-700 mb-2">No Apartments Found</h3>
            <p class="text-gray-500">
                @if($search)
                    No apartments match your search criteria.
                @elseif($selectedSite)
                    No apartments found in the selected site/floor.
                @else
                    There are no apartments in the system yet. Add some apartments to get started.
                @endif
            </p>
        </div>
    @endif
</div>