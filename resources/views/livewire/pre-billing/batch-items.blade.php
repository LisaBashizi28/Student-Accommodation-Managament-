{{-- resources/views/livewire/pre-billing/batch-items.blade.php --}}
<div>
    <!-- Header with Last Updated -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h3 class="text-xl font-semibold text-gray-800">Batch Items</h3>
            <p class="text-sm text-gray-600">Manage individual items in this batch</p>
        </div>
        
        @if($lastUpdated)
            <div class="text-sm text-gray-500 bg-gray-50 px-3 py-2 rounded-lg">
                <span class="font-medium">Last Updated:</span>
                <span class="ml-1">{{ $lastUpdated }}</span>
            </div>
        @endif
    </div>

    <!-- Batch Status Info -->
    <div class="mb-6">
        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
            <div class="flex items-center space-x-4">
                <div class="{{ $this->getStatusBadgeClass($batch->status) }} px-3 py-1 rounded-full text-sm font-medium">
                    {{ ucfirst(str_replace('_', ' ', $batch->status)) }}
                </div>
                <div class="text-sm text-gray-600">
                    <span class="font-medium">Batch:</span> {{ $batch->batch_number }}
                </div>
                <div class="text-sm text-gray-600">
                    <span class="font-medium">Items:</span> {{ $items->count() }}
                </div>
                <div class="text-sm font-semibold text-gray-800">
                    Total: R{{ number_format($batch->total_amount, 2) }}
                </div>
            </div>
            
            @if($batch->status === 'draft')
                <div class="text-sm text-blue-600 font-medium">
                    Draft Mode - Items can be edited
                </div>
            @endif
        </div>
    </div>

    <!-- Items Table -->
    <div class="bg-white shadow rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Tenant Details
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Type
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Description
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Amount
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Status
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Last Updated
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($items as $item)
                        <tr class="hover:bg-gray-50 transition-colors duration-150">
                            <!-- Tenant Details -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10 bg-blue-100 rounded-full flex items-center justify-center">
                                        <span class="text-blue-600 font-semibold">
                                            {{ strtoupper(substr($item->tenant->full_name, 0, 1)) }}
                                        </span>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ $item->tenant->full_name }}
                                        </div>
                                        <div class="text-sm text-gray-500">
                                            {{ $item->tenant->email }}
                                        </div>
                                        @if($item->tenant->student_number)
                                            <div class="text-xs text-gray-400 mt-1">
                                                {{ $item->tenant->student_number }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            <!-- Tenant Type -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                    {{ $item->tenant->tenant_type === 'cash_student' ? 'bg-green-100 text-green-800' : 
                                       ($item->tenant->tenant_type === 'nsfas' ? 'bg-blue-100 text-blue-800' : 'bg-purple-100 text-purple-800') }}">
                                    {{ ucfirst(str_replace('_', ' ', $item->tenant->tenant_type)) }}
                                </span>
                            </td>

                            <!-- Description -->
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900 max-w-xs">
                                    {{ $item->description }}
                                </div>
                                @if($item->adjustment_reason)
                                    <div class="mt-1 text-xs text-yellow-600 bg-yellow-50 px-2 py-1 rounded">
                                        <span class="font-medium">Adjustment:</span> {{ $item->adjustment_reason }}
                                    </div>
                                @endif
                            </td>

                            <!-- Amount -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-semibold text-gray-900">
                                    R{{ number_format($item->final_amount, 2) }}
                                </div>
                                @if($item->adjusted_amount && $item->adjusted_amount != $item->amount)
                                    <div class="text-xs text-gray-500 line-through">
                                        Original: R{{ number_format($item->amount, 2) }}
                                    </div>
                                @endif
                            </td>

                            <!-- Status -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                    {{ $item->status === 'pending' ? 'bg-yellow-100 text-yellow-800' :
                                       ($item->status === 'confirmed' ? 'bg-green-100 text-green-800' :
                                       ($item->status === 'adjusted' ? 'bg-blue-100 text-blue-800' : 'bg-red-100 text-red-800')) }}">
                                    @if($item->status === 'adjusted')
                                        <svg class="-ml-0.5 mr-1.5 h-2 w-2 text-blue-400" fill="currentColor" viewBox="0 0 8 8">
                                            <circle cx="4" cy="4" r="3" />
                                        </svg>
                                    @endif
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>

                            <!-- Last Updated -->
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <div class="flex flex-col">
                                    <span>{{ $item->updated_at->format('Y-m-d') }}</span>
                                    <span class="text-gray-400">{{ $item->updated_at->format('H:i') }}</span>
                                </div>
                            </td>

                            <!-- Actions -->
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex space-x-2">
                                    @if($batch->status === 'draft')
                                        <button wire:click="removeItem({{ $item->id }})" 
                                                onclick="return confirm('Are you sure you want to remove this item?')"
                                                class="text-red-600 hover:text-red-900 transition-colors duration-150"
                                                title="Remove item">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    @endif

                                    @if(in_array($batch->status, ['draft', 'pending_review']) && auth()->user()->can('adjust balances'))
                                        <button wire:click="startEdit({{ $item->id }})" 
                                                class="text-blue-600 hover:text-blue-900 transition-colors duration-150"
                                                title="Adjust amount">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                        </button>
                                    @endif

                                    @if($item->adjusted_by)
                                        <button title="View adjustment details"
                                                class="text-purple-600 hover:text-purple-900 transition-colors duration-150">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center justify-center text-gray-400">
                                    <svg class="w-16 h-16 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.801 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.801 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z"/>
                                    </svg>
                                    <h4 class="text-lg font-medium text-gray-500 mb-2">No Items Found</h4>
                                    <p class="text-sm text-gray-400 max-w-sm">
                                        This batch doesn't have any items yet. Select tenants from the main table above to add them to this batch.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Summary Footer -->
        @if($items->count() > 0)
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                <div class="flex justify-between items-center">
                    <div class="text-sm text-gray-600">
                        Showing {{ $items->count() }} item{{ $items->count() !== 1 ? 's' : '' }}
                    </div>
                    <div class="flex items-center space-x-6">
                        <div class="text-sm">
                            <span class="text-gray-600">Pending:</span>
                            <span class="font-semibold ml-2">
                                {{ $items->where('status', 'pending')->count() }}
                            </span>
                        </div>
                        <div class="text-sm">
                            <span class="text-gray-600">Adjusted:</span>
                            <span class="font-semibold ml-2">
                                {{ $items->where('status', 'adjusted')->count() }}
                            </span>
                        </div>
                        <div class="text-sm">
                            <span class="text-gray-600">Confirmed:</span>
                            <span class="font-semibold ml-2">
                                {{ $items->where('status', 'confirmed')->count() }}
                            </span>
                        </div>
                        <div class="text-lg font-bold text-gray-900">
                            Total: R{{ number_format($items->sum('final_amount'), 2) }}
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Edit Modal -->
    @if($editItemId)
        <div class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <!-- Background overlay -->
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>

                <!-- Modal panel -->
                <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-blue-100 sm:mx-0 sm:h-10 sm:w-10">
                                <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                            </div>
                            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                                <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                    Adjust Item Amount
                                </h3>
                                <div class="mt-2">
                                    <p class="text-sm text-gray-500">
                                        Adjust the amount for this billing item. This change will be logged and require a reason.
                                    </p>
                                    
                                    <!-- Tenant Info -->
                                    @php
                                        $currentItem = $items->firstWhere('id', $editItemId);
                                    @endphp
                                    @if($currentItem && $currentItem->tenant)
                                        <div class="mt-4 p-4 bg-gray-50 rounded-lg">
                                            <div class="text-sm font-medium text-gray-900">
                                                {{ $currentItem->tenant->full_name }}
                                            </div>
                                            <div class="text-sm text-gray-600">
                                                {{ $currentItem->tenant->email }}
                                            </div>
                                            <div class="mt-2 text-sm text-gray-500">
                                                Original amount: <span class="font-semibold">R{{ number_format($currentItem->amount, 2) }}</span>
                                            </div>
                                        </div>
                                    @endif

                                    <!-- Adjustment Form -->
                                    <div class="mt-6 space-y-4">
                                        <div>
                                            <label for="editAmount" class="block text-sm font-medium text-gray-700">
                                                New Amount
                                            </label>
                                            <div class="mt-1 relative rounded-md shadow-sm">
                                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                                    <span class="text-gray-500 sm:text-sm">R</span>
                                                </div>
                                                <input type="number" 
                                                       step="0.01"
                                                       min="0"
                                                       wire:model="editAmount"
                                                       id="editAmount"
                                                       class="focus:ring-blue-500 focus:border-blue-500 block w-full pl-7 pr-12 sm:text-sm border-gray-300 rounded-md"
                                                       placeholder="0.00">
                                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                                    <span class="text-gray-500 sm:text-sm">ZAR</span>
                                                </div>
                                            </div>
                                            @error('editAmount')
                                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                            @enderror
                                        </div>

                                        <div>
                                            <label for="editReason" class="block text-sm font-medium text-gray-700">
                                                Adjustment Reason
                                                <span class="text-gray-500 text-xs">(Required, 10-500 characters)</span>
                                            </label>
                                            <div class="mt-1">
                                                <textarea wire:model="editReason" 
                                                          id="editReason"
                                                          rows="4"
                                                          class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md"
                                                          placeholder="Please provide a detailed reason for this adjustment..."></textarea>
                                            </div>
                                            @error('editReason')
                                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                            @enderror
                                        </div>

                                        <!-- Preview -->
                                        <div class="mt-4 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                                            <div class="text-sm text-blue-800 font-medium mb-2">Change Preview:</div>
                                            <div class="grid grid-cols-2 gap-2 text-sm">
                                                @if($currentItem)
                                                    <div class="text-gray-600">Original Amount:</div>
                                                    <div class="font-medium text-gray-900">R{{ number_format($currentItem->amount, 2) }}</div>
                                                    
                                                    <div class="text-gray-600">New Amount:</div>
                                                    <div class="font-medium {{ $editAmount > $currentItem->amount ? 'text-green-600' : ($editAmount < $currentItem->amount ? 'text-red-600' : 'text-gray-900') }}">
                                                        R{{ number_format($editAmount, 2) }}
                                                    </div>
                                                    
                                                    <div class="text-gray-600">Difference:</div>
                                                    <div class="font-medium {{ ($editAmount - $currentItem->amount) > 0 ? 'text-green-600' : (($editAmount - $currentItem->amount) < 0 ? 'text-red-600' : 'text-gray-900') }}">
                                                        {{ ($editAmount - $currentItem->amount) > 0 ? '+' : '' }}R{{ number_format($editAmount - $currentItem->amount, 2) }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                        <button type="button"
                                wire:click="saveEdit"
                                wire:loading.attr="disabled"
                                class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:ml-3 sm:w-auto sm:text-sm disabled:opacity-50 disabled:cursor-not-allowed">
                            <svg wire:loading wire:target="saveEdit" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span>Save Adjustment</span>
                        </button>
                        <button type="button"
                                wire:click="$set('editItemId', null)"
                                class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                            Cancel
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Loading State -->
    <div wire:loading wire:target="removeItem,saveEdit" 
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


    <!-- Helper method for status badge class -->
    @php
        function getStatusBadgeClass($status) {
            return match($status) {
                'draft' => 'bg-gray-100 text-gray-800',
                'pending_review' => 'bg-yellow-100 text-yellow-800',
                'confirmed' => 'bg-blue-100 text-blue-800',
                'billed' => 'bg-green-100 text-green-800',
                'cancelled' => 'bg-red-100 text-red-800',
                default => 'bg-gray-100 text-gray-800',
            };
        }
    @endphp

    <!-- Alpine.js for additional interactivity -->
    <script>
        document.addEventListener('livewire:init', () => {
            // Listen for notifications from Livewire
            Livewire.on('notify', (data) => {
                // Create notification element
                const notification = document.createElement('div');
                notification.className = `fixed bottom-4 right-4 px-6 py-3 rounded-lg shadow-lg z-50 transform transition-all duration-300 ${
                    data.type === 'success' ? 'bg-green-500 text-white' : 
                    data.type === 'error' ? 'bg-red-500 text-white' : 
                    'bg-blue-500 text-white'
                }`;
                
                // Add icon based on type
                let icon = '';
                if (data.type === 'success') {
                    icon = '<svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>';
                } else if (data.type === 'error') {
                    icon = '<svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>';
                } else {
                    icon = '<svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>';
                }
                
                notification.innerHTML = `
                    <div class="flex items-center">
                        ${icon}
                        <span>${data.message}</span>
                    </div>
                `;
                
                // Add to body
                document.body.appendChild(notification);
                
                // Remove after 5 seconds
                setTimeout(() => {
                    notification.style.opacity = '0';
                    notification.style.transform = 'translateY(20px)';
                    setTimeout(() => notification.remove(), 300);
                }, 5000);
            });
        });
    </script>
</div>