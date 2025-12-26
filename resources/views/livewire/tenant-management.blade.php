<div>
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Tenant Management</h1>
        <p class="text-gray-600">View and search all registered tenants</p>
    </div>

    <!-- Filters -->
    <div class="bg-white shadow rounded-lg p-6 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <!-- Search -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700">Search</label>
                <input 
                    type="text" 
                    wire:model.live.debounce.300ms="search" 
                    placeholder="Name, email, student number, ID number, phone..."
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            </div>

            <!-- Site Filter -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Site</label>
                <select wire:model.live="siteFilter" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">All Sites</option>
                    @foreach($sites as $site)
                        <option value="{{ $site->id }}">{{ $site->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Tenant Type Filter -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Tenant Type</label>
                <select wire:model.live="tenantTypeFilter" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">All Types</option>
                    <option value="cash_student">Cash Student</option>
                    <option value="nsfas">NSFAS</option>
                    <option value="residential">Residential</option>
                </select>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mt-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Status</label>
                <select wire:model.live="statusFilter" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">All Statuses</option>
                    <option value="active">Active</option>
                    <option value="vacating">Vacating</option>
                    <option value="vacated">Vacated</option>
                    <option value="suspended">Suspended</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Tenants Table -->
    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tenant Info</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Room & Bed</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Lease Period</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Monthly Rent</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($tenants as $tenant)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="text-sm font-medium text-gray-900">{{ $tenant->full_name }}</div>
                            <div class="text-sm text-gray-500">
                                @if($tenant->student_number)
                                    Student #: {{ $tenant->student_number }}
                                @elseif($tenant->id_number)
                                    ID: {{ $tenant->id_number }}
                                @endif
                            </div>
                            @if($tenant->email)
                                <div class="text-xs text-gray-400">{{ $tenant->email }}</div>
                            @endif
                            @if($tenant->phone)
                                <div class="text-xs text-gray-400">{{ $tenant->phone }}</div>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($tenant->tenant_type === 'cash_student')
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                    Cash Student
                                </span>
                            @elseif($tenant->tenant_type === 'nsfas')
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 text-purple-800">
                                    NSFAS
                                </span>
                                @if($tenant->funder)
                                    <div class="text-xs text-gray-500 mt-1">{{ $tenant->funder }}</div>
                                @endif
                            @else
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                                    Residential
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <div class="font-medium text-gray-900">Room {{ $tenant->room->room_number }}</div>
                            <div class="text-xs">Bed {{ $tenant->bed->bed_label }}</div>
                            <div class="text-xs text-gray-400">
                                {{ $tenant->room->floor->unit->block->site->name }} - 
                                {{ $tenant->room->floor->unit->block->name }}
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <div>{{ $tenant->lease_start->format('M d, Y') }}</div>
                            <div class="text-xs text-gray-400">to {{ $tenant->lease_end->format('M d, Y') }}</div>
                            @php
                                $daysRemaining = now()->diffInDays($tenant->lease_end, false);
                            @endphp
                            @if($daysRemaining > 0)
                                <div class="text-xs text-green-600">{{ $daysRemaining }} days left</div>
                            @elseif($daysRemaining < 0)
                                <div class="text-xs text-red-600">Expired {{ abs($daysRemaining) }} days ago</div>
                            @else
                                <div class="text-xs text-yellow-600">Expires today</div>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            R{{ number_format($tenant->monthly_rent, 2) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($tenant->status === 'active')
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Active</span>
                            @elseif($tenant->status === 'vacating')
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Vacating</span>
                            @elseif($tenant->status === 'vacated')
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">Vacated</span>
                            @else
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Suspended</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <a href="{{ route('tenants.details', $tenant->id) }}" class="text-indigo-600 hover:text-indigo-900">
                                View Details
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-4 text-center text-gray-500">
                            No tenants found. Please adjust your filters.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        
        <div class="px-6 py-4">
            {{ $tenants->links() }}
        </div>
    </div>
</div>