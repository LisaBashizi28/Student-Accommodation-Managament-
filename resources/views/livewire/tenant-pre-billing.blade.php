<div>
    <!-- Header with Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-2xl shadow-lg p-6 card-hover">
            <div class="flex items-center">
                <div class="w-12 h-12 rounded-xl bg-blue-100 flex items-center justify-center mr-4">
                    <i class="fas fa-users text-blue-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Active Tenants</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $totalActive }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-2xl shadow-lg p-6 card-hover">
            <div class="flex items-center">
                <div class="w-12 h-12 rounded-xl bg-green-100 flex items-center justify-center mr-4">
                    <i class="fas fa-check-circle text-green-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Ready for Pre-Billing</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $readyToBill }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-2xl shadow-lg p-6 card-hover">
            <div class="flex items-center">
                <div class="w-12 h-12 rounded-xl bg-indigo-100 flex items-center justify-center mr-4">
                    <i class="fas fa-file-invoice-dollar text-indigo-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Pre-Billed</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $preBilled }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-2xl shadow-lg p-6 card-hover">
            <div class="flex items-center">
                <div class="w-12 h-12 rounded-xl bg-amber-100 flex items-center justify-center mr-4">
                    <i class="fas fa-money-bill-wave text-amber-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Total Value</p>
                    <p class="text-2xl font-bold text-gray-800">R {{ number_format($totalValue, 2) }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-2xl shadow-lg p-6 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <!-- Search -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Search Tenants</label>
                <input type="text" 
                       wire:model.live="search"
                       placeholder="Search by name, email, or student number..."
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>
            
            <!-- Site Filter -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Site</label>
                <select wire:model.live="siteFilter" class="w-full px-4 py-3 border border-gray-300 rounded-lg">
                    <option value="">All Sites</option>
                    @foreach($sites as $site)
                        <option value="{{ $site->id }}">{{ $site->name }}</option>
                    @endforeach
                </select>
            </div>
            
            <!-- Type Filter -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tenant Type</label>
                <select wire:model.live="typeFilter" class="w-full px-4 py-3 border border-gray-300 rounded-lg">
                    <option value="">All Types</option>
                    <option value="cash_student">Cash Student</option>
                    <option value="nsfas">NSFAS</option>
                    <option value="residential">Residential</option>
                </select>
            </div>
            
            <!-- Status Filter -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Pre-Billing Status</label>
                <select wire:model.live="statusFilter" class="w-full px-4 py-3 border border-gray-300 rounded-lg">
                    <option value="">All Status</option>
                    <option value="not_pre_billed">Not Pre-Billed</option>
                    <option value="pre_billed">Pre-Billed</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Tenants Table -->
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tenant</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Accommodation</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Monthly Rent</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($tenants as $tenant)
                        <tr class="hover:bg-gray-50 transition-colors duration-150">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10">
                                        <div class="h-10 w-10 rounded-full bg-gradient-to-r from-blue-400 to-purple-500 flex items-center justify-center text-white font-semibold">
                                            {{ strtoupper(substr($tenant->full_name, 0, 1)) }}
                                        </div>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">{{ $tenant->full_name }}</div>
                                        <div class="text-sm text-gray-500">{{ $tenant->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($tenant->room_id)
                                    <div class="text-sm text-gray-900">Room {{ $tenant->room->room_number ?? 'N/A' }}</div>
                                    <div class="text-sm text-gray-500">{{ $tenant->room->floor->unit->block->site->name ?? 'N/A' }}</div>
                                @elseif($tenant->apartment_id)
                                    <div class="text-sm text-gray-900">Apartment {{ $tenant->apartment->apartment_number ?? 'N/A' }}</div>
                                    <div class="text-sm text-gray-500">{{ $tenant->apartment->floor->unit->block->site->name ?? 'N/A' }}</div>
                                @else
                                    <span class="text-sm text-gray-500">Not Assigned</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($tenant->tenant_type === 'cash_student')
                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Cash Student</span>
                                @elseif($tenant->tenant_type === 'nsfas')
                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">NSFAS</span>
                                @else
                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">Residential</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                R {{ number_format($tenant->monthly_rent, 2) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($tenant->is_pre_billed)
                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-indigo-100 text-indigo-800">
                                        <i class="fas fa-check-circle mr-1"></i> Pre-Billed
                                    </span>
                                    @if($tenant->pre_billed_at)
                                        <div class="text-xs text-gray-500 mt-1">
                                            {{ $tenant->pre_billed_at->format('M d, Y') }}<br>
                                            by {{ $tenant->preBilledBy->name ?? 'Unknown' }}
                                        </div>
                                    @endif
                                @else
                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                                        <i class="fas fa-clock mr-1"></i> Not Pre-Billed
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex space-x-2">
                                    @if(!$tenant->is_pre_billed)
                                        <button wire:click="showPreBillModal({{ $tenant->id }})"
                                                class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition-colors duration-200">
                                            <i class="fas fa-check mr-1"></i> Mark for Billing
                                        </button>
                                    @else
                                        <button wire:click="showRemovePreBillModal({{ $tenant->id }})"
                                                class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors duration-200">
                                            <i class="fas fa-times mr-1"></i> Remove
                                        </button>
                                    @endif
                                    
                                    <button wire:click="viewHistory({{ $tenant->id }})"
                                            class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors duration-200">
                                        <i class="fas fa-history mr-1"></i> History
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                <div class="flex flex-col items-center justify-center">
                                    <i class="fas fa-users text-4xl text-gray-300 mb-4"></i>
                                    <p class="text-lg">No tenants found matching your criteria</p>
                                    <p class="text-sm mt-1">Try adjusting your filters</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $tenants->links() }}
        </div>
    </div>

    <!-- Pre-Bill Modal -->
    @if($showPreBillModal)
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center z-50">
            <div class="bg-white rounded-2xl shadow-xl max-w-md w-full mx-4">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-xl font-bold text-gray-900">Mark Tenant for Billing</h3>
                        <button wire:click="$set('showPreBillModal', false)" class="text-gray-400 hover:text-gray-500">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    
                    @if($selectedTenant)
                        <div class="mb-6">
                            <p class="text-gray-700 mb-2"><strong>Tenant:</strong> {{ $selectedTenant->full_name }}</p>
                            <p class="text-gray-700 mb-2"><strong>Rent Amount:</strong> R {{ number_format($selectedTenant->monthly_rent, 2) }}</p>
                            <p class="text-gray-700"><strong>Accommodation:</strong> 
                                @if($selectedTenant->room_id)
                                    Room {{ $selectedTenant->room->room_number ?? 'N/A' }}
                                @elseif($selectedTenant->apartment_id)
                                    Apartment {{ $selectedTenant->apartment->apartment_number ?? 'N/A' }}
                                @else
                                    Not Assigned
                                @endif
                            </p>
                        </div>
                        
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Notes (Optional)</label>
                            <textarea wire:model="preBillNotes" 
                                      rows="4"
                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                                      placeholder="Add any notes about this pre-billing..."></textarea>
                            @error('preBillNotes') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        
                        <div class="flex justify-end space-x-3">
                            <button wire:click="$set('showPreBillModal', false)"
                                    class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                                Cancel
                            </button>
                            <button wire:click="preBillTenant"
                                    class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700">
                                <i class="fas fa-check mr-1"></i> Mark for Billing
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif

    <!-- Remove Pre-Bill Modal -->
    @if($showRemovePreBillModal)
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center z-50">
            <div class="bg-white rounded-2xl shadow-xl max-w-md w-full mx-4">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-xl font-bold text-gray-900">Remove Pre-Billing</h3>
                        <button wire:click="$set('showRemovePreBillModal', false)" class="text-gray-400 hover:text-gray-500">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    
                    @if($selectedTenant)
                        <div class="mb-6">
                            <p class="text-gray-700 mb-2"><strong>Tenant:</strong> {{ $selectedTenant->full_name }}</p>
                            <p class="text-gray-700 mb-2"><strong>Rent Amount:</strong> R {{ number_format($selectedTenant->monthly_rent, 2) }}</p>
                            <p class="text-gray-700 mb-4"><strong>Pre-billed on:</strong> {{ $selectedTenant->pre_billed_at ? $selectedTenant->pre_billed_at->format('M d, Y') : 'Unknown' }}</p>
                        </div>
                        
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Reason for Removal *</label>
                            <textarea wire:model="removeReason" 
                                      rows="4"
                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500"
                                      placeholder="Explain why you're removing the pre-billing..."></textarea>
                            @error('removeReason') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        
                        <div class="flex justify-end space-x-3">
                            <button wire:click="$set('showRemovePreBillModal', false)"
                                    class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                                Cancel
                            </button>
                            <button wire:click="removePreBill"
                                    class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                                <i class="fas fa-times mr-1"></i> Remove Pre-Billing
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif
</div>