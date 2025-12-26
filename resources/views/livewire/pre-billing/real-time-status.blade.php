<div>
    <!-- Header with Last Updated -->
    <div class="flex justify-between items-center mb-4">
        <h4 class="text-lg font-semibold text-gray-800">Batch Items</h4>
        @if($lastUpdated)
            <div class="text-sm text-gray-500">
                Last updated: {{ $lastUpdated }}
            </div>
        @endif
    </div>

    <!-- Items Table -->
    <div class="overflow-x-auto bg-white rounded-lg shadow">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Tenant
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Type
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Description
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Amount
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Status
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
                @forelse($items as $item)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">
                                {{ $item->tenant->full_name }}
                            </div>
                            <div class="text-sm text-gray-500">
                                {{ $item->tenant->email }}
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ ucfirst(str_replace('_', ' ', $item->tenant->tenant_type)) }}
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900">{{ $item->description }}</div>
                            @if($item->adjustment_reason)
                                <div class="text-xs text-yellow-600 mt-1">
                                    Adjustment: {{ $item->adjustment_reason }}
                                </div>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-semibold text-gray-900">
                                R{{ number_format($item->final_amount, 2) }}
                            </div>
                            @if($item->adjusted_amount && $item->adjusted_amount != $item->amount)
                                <div class="text-xs text-gray-500 line-through">
                                    Was: R{{ number_format($item->amount, 2) }}
                                </div>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                {{ $item->status === 'pending' ? 'bg-yellow-100 text-yellow-800' :
                                   ($item->status === 'confirmed' ? 'bg-green-100 text-green-800' :
                                   ($item->status === 'adjusted' ? 'bg-blue-100 text-blue-800' : 'bg-red-100 text-red-800')) }}">
                                {{ ucfirst($item->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $item->updated_at->format('Y-m-d H:i') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            @if($batch->status === 'draft')
                                <button wire:click="removeItem({{ $item->id }})" 
                                        class="text-red-600 hover:text-red-900 mr-3">
                                    Remove
                                </button>
                            @endif
                            
                            @if(in_array($batch->status, ['draft', 'pending_review']))
                                <button wire:click="startEdit({{ $item->id }})" 
                                        class="text-blue-600 hover:text-blue-900">
                                    Adjust
                                </button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                            No items in this batch yet. Select tenants from the list above.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Edit Modal -->
    @if($editItemId)
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity z-50">
            <div class="fixed inset-0 z-50 overflow-y-auto">
                <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                    <div class="relative transform overflow-hidden rounded-lg bg-white px-4 pb-4 pt-5 text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg sm:p-6">
                        <div>
                            <div class="mt-3 text-center sm:mt-0 sm:text-left">
                                <h3 class="text-lg font-semibold leading-6 text-gray-900">
                                    Adjust Item Amount
                                </h3>
                                <div class="mt-2">
                                    <div class="space-y-4">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700">
                                                Original Amount
                                            </label>
                                            <div class="mt-1 text-lg font-semibold text-gray-900">
                                                R{{ number_format($editAmount, 2) }}
                                            </div>
                                        </div>
                                        
                                        <div>
                                            <label for="editAmount" class="block text-sm font-medium text-gray-700">
                                                New Amount
                                            </label>
                                            <input type="number" 
                                                   step="0.01"
                                                   min="0"
                                                   wire:model="editAmount"
                                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                                        </div>
                                        
                                        <div>
                                            <label for="editReason" class="block text-sm font-medium text-gray-700">
                                                Adjustment Reason
                                            </label>
                                            <textarea wire:model="editReason" 
                                                      rows="3"
                                                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                                                      placeholder="Explain why this adjustment is needed..."></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="mt-5 sm:mt-4 sm:flex sm:flex-row-reverse">
                            <button type="button"
                                    wire:click="saveEdit"
                                    class="inline-flex w-full justify-center rounded-md bg-blue-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-500 sm:ml-3 sm:w-auto">
                                Save Adjustment
                            </button>
                            <button type="button"
                                    wire:click="$set('editItemId', null)"
                                    class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto">
                                Cancel
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>