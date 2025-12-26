<div>
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Room Management</h1>
        <p class="text-gray-600">Manage rooms, view status, and register tenants</p>
    </div>

    <!-- Filters -->
    <div class="bg-white shadow rounded-lg p-6 mb-6">
        <h2 class="text-lg font-semibold mb-4">Filters</h2>
        <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <!-- Site -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Site</label>
                <select wire:model.live="selectedSite" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                    <option value="">All Sites</option>
                    @foreach($sites as $site)
                        <option value="{{ $site->id }}">{{ $site->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Block -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Block</label>
                <select wire:model.live="selectedBlock" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm {{ empty($blocks) ? 'bg-gray-100' : '' }}" {{ empty($blocks) ? 'disabled' : '' }}>
                    <option value="">All Blocks</option>
                    @foreach($blocks as $block)
                        <option value="{{ $block->id }}">{{ $block->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Unit -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Unit</label>
                <select wire:model.live="selectedUnit" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm {{ empty($units) ? 'bg-gray-100' : '' }}" {{ empty($units) ? 'disabled' : '' }}>
                    <option value="">All Units</option>
                    @foreach($units as $unit)
                        <option value="{{ $unit->id }}">{{ $unit->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Floor -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Floor</label>
                <select wire:model.live="selectedFloor" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm {{ empty($floors) ? 'bg-gray-100' : '' }}" {{ empty($floors) ? 'disabled' : '' }}>
                    <option value="">All Floors</option>
                    @foreach($floors as $floor)
                        <option value="{{ $floor->id }}">{{ $floor->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Status -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <select wire:model.live="statusFilter" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                    <option value="">All Statuses</option>
                    <option value="vacant">Vacant</option>
                    <option value="occupied">Occupied</option>
                    <option value="vacate">Vacate</option>
                    <option value="locked">Locked</option>
                    <option value="maintenance">Maintenance</option>
                </select>
            </div>
        </div>

        <!-- Occupancy Filter (second row) -->
        <div class="mt-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Occupancy</label>
            <select wire:model.live="occupancyFilter" class="block w-64 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                <option value="">All</option>
                <option value="vacant">Empty (0 beds)</option>
                <option value="partially_occupied">Partial</option>
                <option value="fully_occupied">Full</option>
            </select>
        </div>
    </div>

    <!-- Rooms Table -->
    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Room Number</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Location</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Capacity</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Occupancy</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($rooms as $room)
                    <tr class="{{ $room->is_partially_occupied ? 'bg-yellow-50' : '' }}">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            {{ $room->room_number }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $room->floor->unit->block->site->name }} - {{ $room->floor->unit->block->name }} - {{ $room->floor->name }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <span class="capitalize">{{ $room->room_type }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $room->capacity }} bed(s)
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">
                            <div class="flex items-center gap-2">
                                <span class="font-semibold {{ $room->is_partially_occupied ? 'text-yellow-600' : '' }}">
                                    {{ $room->occupied_beds_count }} / {{ $room->capacity }}
                                </span>
                                @if($room->is_partially_occupied)
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                        Partial
                                    </span>
                                @endif
                            </div>
                            @if($room->room_type === 'sharing')
                                <div class="text-xs text-gray-400 mt-2 space-y-1">
                                    @foreach($room->beds as $bed)
                                        <div class="flex items-center">
                                            <span class="w-16">Bed {{ $bed->bed_label }}:</span>
                                            @if($bed->is_occupied)
                                                <span class="text-red-600 mr-1">●</span>
                                                <span class="text-gray-700">{{ $bed->tenant->full_name ?? 'Occupied' }}</span>
                                            @else
                                                <span class="text-green-600 mr-1">●</span>
                                                <span class="text-green-700 font-medium">Available</span>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($room->status === 'vacant')
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Vacant</span>
                            @elseif($room->status === 'occupied')
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                    Occupied
                                </span>
                                @if($room->available_beds_count > 0)
                                    <div class="text-xs text-yellow-600 mt-1">
                                        {{ $room->available_beds_count }} bed{{ $room->available_beds_count > 1 ? 's' : '' }} available
                                    </div>
                                @endif
                            @elseif($room->status === 'vacate')
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Vacate</span>
                            @elseif($room->status === 'locked')
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Locked</span>
                            @else
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">{{ ucfirst($room->status) }}</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            R{{ number_format($room->price_per_month, 2) }}
                            @if($room->room_type === 'sharing')
                                <div class="text-xs text-gray-400">per bed</div>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            @if($room->available_beds_count > 0 && $room->status !== 'locked' && $room->status !== 'maintenance')
                                @can('manage tenants')
                                    <a href="{{ route('rooms.register-tenant', $room->id) }}" class="text-indigo-600 hover:text-indigo-900">
                                        Register Tenant
                                    </a>
                                    <div class="text-xs text-gray-500 mt-1">
                                        {{ $room->available_beds_count }} bed{{ $room->available_beds_count > 1 ? 's' : '' }} available
                                    </div>
                                @endcan
                            @else
                                <span class="text-gray-400">No beds available</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-6 py-4 text-center text-gray-500">
                            No rooms found. Please adjust your filters.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        
        <div class="px-6 py-4">
            {{ $rooms->links() }}
        </div>
    </div>
</div>