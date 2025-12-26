<div class="py-6">
    <!-- Header with Last Updated -->
    <div class="mb-6">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Pre-Billing Management</h1>
                <p class="text-gray-600">Create and manage pre-billing batches</p>
            </div>
            
            @if($lastUpdatedAt)
                <div class="text-sm text-gray-500 bg-gray-50 px-3 py-2 rounded-lg">
                    <span class="font-medium">Last Updated:</span>
                    <span class="ml-1">{{ $lastUpdatedAt }}</span>
                </div>
            @endif
        </div>
    </div>

    <!-- Current Batch Status -->
    @if($currentBatch)
        <div class="mb-6">
            <livewire:pre-billing.real-time-status :batchId="$currentBatch->id" />
        </div>
    @endif

    <!-- Action Buttons -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <button wire:click="$toggle('showCreateModal')" 
                class="bg-blue-600 text-white px-4 py-3 rounded-lg hover:bg-blue-700 transition flex items-center justify-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
            </svg>
            New Batch
        </button>

        @if($currentBatch && $currentBatch->status === 'draft')
            <button wire:click="addToBatch" 
                    class="bg-green-600 text-white px-4 py-3 rounded-lg hover:bg-green-700 transition flex items-center justify-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                Add Selected ({{ $selectedCount }})
            </button>

            <button wire:click="$set('showReviewModal', true)" 
                    class="bg-yellow-600 text-white px-4 py-3 rounded-lg hover:bg-yellow-700 transition flex items-center justify-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Submit for Review
            </button>
        @endif

        @if($currentBatch && $currentBatch->status === 'pending_review')
            <button wire:click="$set('showConfirmModal', true)" 
                    class="bg-purple-600 text-white px-4 py-3 rounded-lg hover:bg-purple-700 transition flex items-center justify-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                Confirm Batch
            </button>
        @endif

        @if($currentBatch && $currentBatch->status === 'confirmed')
            <button wire:click="pushToBilling" 
                    class="bg-indigo-600 text-white px-4 py-3 rounded-lg hover:bg-indigo-700 transition flex items-center justify-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                </svg>
                Push to Billing
            </button>
        @endif
    </div>

    <!-- Batch Summary -->
    @if($currentBatch)
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Batch Information</h3>
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Batch Number:</span>
                        <span class="font-semibold">{{ $currentBatch->batch_number }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Period:</span>
                        <span class="font-semibold">{{ $getPeriodDescription() }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Created By:</span>
                        <span class="font-semibold">{{ $currentBatch->creator->name ?? 'N/A' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Created At:</span>
                        <span class="font-semibold">{{ $currentBatch->created_at->format('Y-m-d H:i:s') }}</span>
                    </div>
                    @if($currentBatch->confirmed_at)
                        <div class="flex justify-between">
                            <span class="text-gray-600">Confirmed At:</span>
                            <span class="font-semibold">{{ $currentBatch->confirmed_at->format('Y-m-d H:i:s') }}</span>
                        </div>
                    @endif
                    @if($currentBatch->billed_at)
                        <div class="flex justify-between">
                            <span class="text-gray-600">Billed At:</span>
                            <span class="font-semibold">{{ $currentBatch->billed_at->format('Y-m-d H:i:s') }}</span>
                        </div>
                    @endif
                </div>
            </div>

            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Financial Summary</h3>
                <div class="space-y-4">
                    <div>
                        <div class="text-2xl font-bold text-gray-900">
                            R{{ number_format($currentBatch->total_amount, 2) }}
                        </div>
                        <div class="text-sm text-gray-600">Total Amount</div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <div class="text-lg font-semibold text-gray-800">
                                {{ $currentBatch->item_count }}
                            </div>
                            <div class="text-sm text-gray-600">Total Items</div>
                        </div>
                        <div>
                            <div class="text-lg font-semibold text-gray-800">
                                {{ $currentBatch->items()->where('status', 'confirmed')->count() }}
                            </div>
                            <div class="text-sm text-gray-600">Confirmed Items</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Current Selection Summary -->
            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Current Selection</h3>
                <div class="space-y-4">
                    <div>
                        <div class="text-2xl font-bold text-blue-600">
                            {{ $selectedCount }}
                        </div>
                        <div class="text-sm text-gray-600">Selected Tenants</div>
                    </div>
                    <div>
                        <div class="text-xl font-semibold text-green-600">
                            R{{ number_format($totalAmount, 2) }}
                        </div>
                        <div class="text-sm text-gray-600">Estimated Amount</div>
                    </div>
                    <button wire:click="selectAllTenants" 
                            class="w-full bg-blue-50 text-blue-700 px-4 py-2 rounded-lg hover:bg-blue-100 transition text-sm">
                        Select All Matching Tenants
                    </button>
                </div>
            </div>
        </div>

        <!-- Batch Items -->
        <div class="mb-8">
            <livewire:pre-billing.batch-items :batchId="$currentBatch->id" />
        </div>
    @endif

    <!-- Tenants Selection Table -->
    <div class="bg-white shadow rounded-lg overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800">Select Tenants for Batch</h3>
            <p class="text-sm text-gray-600 mt-1">Select tenants to add to the current pre-billing batch</p>
        </div>

        <!-- Filters -->
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <input type="text" 
                           wire:model.live.debounce.300ms="search" 
                           placeholder="Search tenants..."
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
                <div>
                    <select wire:model.live="siteFilter" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">All Sites</option>
                        @foreach($sites as $site)
                            <option value="{{ $site->id }}">{{ $site->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <select wire:model.live="tenantTypeFilter" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">All Types</option>
                        <option value="cash_student">Cash Student</option>
                        <option value="nsfas">NSFAS</option>
                        <option value="residential">Residential</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Tenants Table -->
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <input type="checkbox" 
                                   @if(count($selectedTenants) === $tenants->total()) checked @endif
                                   wire:click="selectAllTenants"
                                   class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Tenant
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Type
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Accommodation
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Monthly Rent
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Status
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Last Updated
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($tenants as $tenant)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <input type="checkbox" 
                                       value="{{ $tenant->id }}"
                                       wire:model.live="selectedTenants"
                                       class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ $tenant->full_name }}
                                        </div>
                                        <div class="text-sm text-gray-500">
                                            {{ $tenant->email }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    {{ $tenant->tenant_type === 'cash_student' ? 'bg-green-100 text-green-800' : 
                                       ($tenant->tenant_type === 'nsfas' ? 'bg-blue-100 text-blue-800' : 'bg-purple-100 text-purple-800') }}">
                                    {{ ucfirst(str_replace('_', ' ', $tenant->tenant_type)) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                @if($tenant->room)
                                    Room {{ $tenant->room->room_number }}
                                @elseif($tenant->apartment)
                                    Apt {{ $tenant->apartment->apartment_number }}
                                @else
                                    N/A
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">
                                R{{ number_format($tenant->monthly_rent, 2) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    {{ $tenant->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                    {{ ucfirst($tenant->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $tenant->updated_at->format('Y-m-d H:i') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                                No tenants found matching your criteria.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($tenants->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $tenants->links() }}
            </div>
        @endif
    </div>

    <!-- Recent Batches -->
    <div class="mt-8">
        <div class="bg-white shadow rounded-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800">Recent Pre-Billing Batches</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Batch Number
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Period
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Status
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Amount
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Items
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Last Updated
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($batches as $batch)
                            <tr class="{{ $currentBatch && $currentBatch->id === $batch->id ? 'bg-blue-50' : 'hover:bg-gray-50' }}">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    {{ $batch->batch_number }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ \Carbon\Carbon::parse($batch->billing_period_start)->format('M d') }} - 
                                    {{ \Carbon\Carbon::parse($batch->billing_period_end)->format('M d, Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                        {{ $batch->status === 'draft' ? 'bg-gray-100 text-gray-800' :
                                           ($batch->status === 'pending_review' ? 'bg-yellow-100 text-yellow-800' :
                                           ($batch->status === 'confirmed' ? 'bg-blue-100 text-blue-800' :
                                           ($batch->status === 'billed' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'))) }}">
                                        {{ ucfirst(str_replace('_', ' ', $batch->status)) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">
                                    R{{ number_format($batch->total_amount, 2) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $batch->item_count }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $batch->updated_at->format('Y-m-d H:i') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <button wire:click="$set('currentBatch', {{ $batch->id }})" 
                                            class="text-blue-600 hover:text-blue-900">
                                        Select
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if($batches->hasPages())
                <div class="px-6 py-4 border-t border-gray-200">
                    {{ $batches->links() }}
                </div>
            @endif
        </div>
    </div>

    <!-- Modals -->
    @if($showCreateModal)
        <!-- Create Batch Modal -->
        <div class="fixed inset-0 overflow-y-auto z-50">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 transition-opacity" aria-hidden="true">
                    <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
                </div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                <div class="inline-block align-bottom bg-white rounded-lg sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-blue-100 sm:mx-0 sm:h-10 sm:w-10">
                                <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                </svg>
                            </div>
                            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                                <h3 class="text-lg font-medium leading-6 text-gray-900">
                                    Create New Pre-Billing Batch
                                </h3>
                                <div class="mt-2">
                                    <p class="text-sm text-gray-500">
                                        Create a new pre-billing batch for the selected period.
                                    </p>
                                    
                                    <div class="mt-4 space-y-4">
                                        <div>
                                            <label for="billingPeriodStart" class="block text-sm font-medium text-gray-700">
                                                Billing Period Start
                                            </label>
                                            <input type="date" 
                                                   wire:model="billingPeriodStart"
                                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                                        </div>
                                        
                                        <div>
                                            <label for="billingPeriodEnd" class="block text-sm font-medium text-gray-700">
                                                Billing Period End
                                            </label>
                                            <input type="date" 
                                                   wire:model="billingPeriodEnd"
                                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                                        </div>
                                        
                                        <div>
                                            <label for="notes" class="block text-sm font-medium text-gray-700">
                                                Notes (Optional)
                                            </label>
                                            <textarea wire:model="notes" 
                                                      rows="3"
                                                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                                                      placeholder="Add any notes about this batch..."></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
                        <button type="button"
                                wire:click="createNewBatch"
                                class="inline-flex w-full justify-center rounded-md border border-transparent bg-blue-600 px-4 py-2 text-base font-medium text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:ml-3 sm:w-auto sm:text-sm">
                            Create Batch
                        </button>
                        <button type="button"
                                wire:click="$toggle('showCreateModal')"
                                class="mt-3 inline-flex w-full justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-base font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                            Cancel
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @if($showReviewModal)
        <!-- Submit for Review Modal -->
        <div class="fixed inset-0 overflow-y-auto z-50">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 transition-opacity" aria-hidden="true">
                    <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
                </div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-yellow-100 sm:mx-0 sm:h-10 sm:w-10">
                                <svg class="h-6 w-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                                <h3 class="text-lg font-medium leading-6 text-gray-900">
                                    Submit for Finance Review
                                </h3>
                                <div class="mt-2">
                                    <p class="text-sm text-gray-500">
                                        Are you ready to submit this batch for finance review?
                                    </p>
                                    
                                    <div class="mt-4 bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                                        <div class="flex">
                                            <div class="flex-shrink-0">
                                                <svg class="h-5 w-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                                </svg>
                                            </div>
                                            <div class="ml-3">
                                                <h4 class="text-sm font-medium text-yellow-800">
                                                    Before submitting, please confirm:
                                                </h4>
                                                <div class="mt-2 text-sm text-yellow-700">
                                                    <ul class="list-disc pl-5 space-y-1">
                                                        <li>All tenant information is correct</li>
                                                        <li>Monthly rent amounts are accurate</li>
                                                        <li>No duplicate entries exist</li>
                                                        <li>All selected tenants are active</li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="mt-4">
                                        <h4 class="text-sm font-medium text-gray-700">Batch Summary:</h4>
                                        <div class="mt-2 grid grid-cols-2 gap-2 text-sm">
                                            <div class="text-gray-600">Total Items:</div>
                                            <div class="font-medium">{{ $currentBatch->item_count ?? 0 }}</div>
                                            
                                            <div class="text-gray-600">Total Amount:</div>
                                            <div class="font-medium">R{{ number_format($currentBatch->total_amount ?? 0, 2) }}</div>
                                            
                                            <div class="text-gray-600">Period:</div>
                                            <div class="font-medium">{{ $getPeriodDescription() }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
                        <button type="button"
                                wire:click="submitForReview"
                                class="inline-flex w-full justify-center rounded-md border border-transparent bg-yellow-600 px-4 py-2 text-base font-medium text-white shadow-sm hover:bg-yellow-700 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:ring-offset-2 sm:ml-3 sm:w-auto sm:text-sm">
                            Submit for Review
                        </button>
                        <button type="button"
                                wire:click="$toggle('showReviewModal')"
                                class="mt-3 inline-flex w-full justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-base font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                            Cancel
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @if($showConfirmModal)
        <!-- Confirm Batch Modal -->
        <div class="fixed inset-0 overflow-y-auto z-50">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 transition-opacity" aria-hidden="true">
                    <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
                </div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-purple-100 sm:mx-0 sm:h-10 sm:w-10">
                                <svg class="h-6 w-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                                <h3 class="text-lg font-medium leading-6 text-gray-900">
                                    Confirm Pre-Billing Batch
                                </h3>
                                <div class="mt-2">
                                    <p class="text-sm text-gray-500">
                                        Confirm this pre-billing batch as approved by the finance department.
                                    </p>
                                    
                                    <div class="mt-4 bg-purple-50 border border-purple-200 rounded-lg p-4">
                                        <div class="flex">
                                            <div class="flex-shrink-0">
                                                <svg class="h-5 w-5 text-purple-400" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                                </svg>
                                            </div>
                                            <div class="ml-3">
                                                <h4 class="text-sm font-medium text-purple-800">
                                                    Finance Confirmation Checklist:
                                                </h4>
                                                <div class="mt-2 text-sm text-purple-700">
                                                    <ul class="list-disc pl-5 space-y-1">
                                                        <li>All amounts have been verified</li>
                                                        <li>No adjustments are pending</li>
                                                        <li>All tenant details are accurate</li>
                                                        <li>Batch is ready for billing</li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="mt-4">
                                        <h4 class="text-sm font-medium text-gray-700">Final Batch Summary:</h4>
                                        <div class="mt-2 grid grid-cols-2 gap-2 text-sm">
                                            <div class="text-gray-600">Batch Number:</div>
                                            <div class="font-medium">{{ $currentBatch->batch_number ?? 'N/A' }}</div>
                                            
                                            <div class="text-gray-600">Total Items:</div>
                                            <div class="font-medium">{{ $currentBatch->item_count ?? 0 }}</div>
                                            
                                            <div class="text-gray-600">Final Amount:</div>
                                            <div class="font-medium">R{{ number_format($currentBatch->total_amount ?? 0, 2) }}</div>
                                            
                                            <div class="text-gray-600">Period:</div>
                                            <div class="font-medium">{{ $getPeriodDescription() }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
                        <button type="button"
                                wire:click="confirmBatch"
                                class="inline-flex w-full justify-center rounded-md border border-transparent bg-purple-600 px-4 py-2 text-base font-medium text-white shadow-sm hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 sm:ml-3 sm:w-auto sm:text-sm">
                            Confirm Batch
                        </button>
                        <button type="button"
                                wire:click="$toggle('showConfirmModal')"
                                class="mt-3 inline-flex w-full justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-base font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                            Cancel
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Flash Messages -->
    @if(session()->has('success'))
        <div x-data="{ show: true }" 
             x-show="show" 
             x-transition
             x-init="setTimeout(() => show = false, 5000)"
             class="fixed bottom-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50">
            <div class="flex items-center">
                <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif

    @if(session()->has('error'))
        <div x-data="{ show: true }" 
             x-show="show" 
             x-transition
             x-init="setTimeout(() => show = false, 5000)"
             class="fixed bottom-4 right-4 bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg z-50">
            <div class="flex items-center">
                <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                <span>{{ session('error') }}</span>
            </div>
        </div>
    @endif

    <!-- Loading Indicator -->
    <div wire:loading wire:target="createNewBatch,addToBatch,submitForReview,confirmBatch,pushToBilling" 
         class="fixed inset-0 bg-gray-600 bg-opacity-50 z-50 flex items-center justify-center">
        <div class="bg-white rounded-lg p-6 shadow-xl">
            <div class="flex items-center">
                <svg class="animate-spin h-8 w-8 text-blue-600 mr-3" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span class="text-gray-700 font-medium">Processing...</span>
            </div>
        </div>
    </div>
</div>

<!-- Alpine.js for animations -->
<script src="//unpkg.com/alpinejs" defer></script>