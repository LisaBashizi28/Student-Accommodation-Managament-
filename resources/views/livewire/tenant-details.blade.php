<div>
    <div class="mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">{{ $tenant->full_name }}</h1>
                <p class="text-gray-600">Tenant Details & Documents</p>
            </div>
            <a href="{{ route('tenants.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300">
                ← Back to Tenants
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Column - Tenant Info -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Personal Information -->
            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Personal Information</h2>
                <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Full Name</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $tenant->full_name }}</dd>
                    </div>
                    
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Tenant Type</dt>
                        <dd class="mt-1">
                            @if($tenant->tenant_type === 'cash_student')
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                    Cash Student
                                </span>
                            @elseif($tenant->tenant_type === 'nsfas')
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 text-purple-800">
                                    NSFAS
                                </span>
                            @else
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                                    Residential
                                </span>
                            @endif
                        </dd>
                    </div>

                    @if($tenant->email)
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Email</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $tenant->email }}</dd>
                    </div>
                    @endif

                    @if($tenant->phone)
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Phone</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $tenant->phone }}</dd>
                    </div>
                    @endif

                    @if($tenant->student_number)
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Student Number</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $tenant->student_number }}</dd>
                    </div>
                    @endif

                    @if($tenant->id_number)
                    <div>
                        <dt class="text-sm font-medium text-gray-500">ID Number</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $tenant->id_number }}</dd>
                    </div>
                    @endif

                    @if($tenant->funder)
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Funder</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $tenant->funder }}</dd>
                    </div>
                    @endif

                    @if($tenant->merchant_name)
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Merchant Name</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $tenant->merchant_name }}</dd>
                    </div>
                    @endif

                    <div>
                        <dt class="text-sm font-medium text-gray-500">Status</dt>
                        <dd class="mt-1">
                            @if($tenant->status === 'active')
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Active</span>
                            @elseif($tenant->status === 'vacating')
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Vacating</span>
                            @elseif($tenant->status === 'vacated')
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">Vacated</span>
                            @else
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Suspended</span>
                            @endif
                        </dd>
                    </div>

                    <div>
                        <dt class="text-sm font-medium text-gray-500">Registered On</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $tenant->created_at->format('M d, Y') }}</dd>
                    </div>
                </dl>
            </div>

            <!-- Accommodation Details -->
            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Accommodation Details</h2>
                <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Site</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $tenant->room->floor->unit->block->site->name }}</dd>
                    </div>

                    <div>
                        <dt class="text-sm font-medium text-gray-500">Block</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $tenant->room->floor->unit->block->name }}</dd>
                    </div>

                    <div>
                        <dt class="text-sm font-medium text-gray-500">Unit</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $tenant->room->floor->unit->name }}</dd>
                    </div>

                    <div>
                        <dt class="text-sm font-medium text-gray-500">Floor</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $tenant->room->floor->name }}</dd>
                    </div>

                    <div>
                        <dt class="text-sm font-medium text-gray-500">Room Number</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $tenant->room->room_number }}</dd>
                    </div>

                    <div>
                        <dt class="text-sm font-medium text-gray-500">Bed</dt>
                        <dd class="mt-1 text-sm text-gray-900">Bed {{ $tenant->bed->bed_label }}</dd>
                    </div>

                    <div>
                        <dt class="text-sm font-medium text-gray-500">Room Type</dt>
                        <dd class="mt-1 text-sm text-gray-900 capitalize">{{ $tenant->room->room_type }} Room</dd>
                    </div>

                    <div>
                        <dt class="text-sm font-medium text-gray-500">Monthly Rent</dt>
                        <dd class="mt-1 text-sm text-gray-900 font-semibold">R{{ number_format($tenant->monthly_rent, 2) }}</dd>
                    </div>

                    @if($tenant->registration_fee > 0)
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Registration Fee</dt>
                        <dd class="mt-1 text-sm text-gray-900">R{{ number_format($tenant->registration_fee, 2) }}</dd>
                    </div>
                    @endif
                </dl>
            </div>

            <!-- Lease Information -->
            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Lease Information</h2>
                <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Lease Start Date</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $tenant->lease_start->format('F d, Y') }}</dd>
                    </div>

                    <div>
                        <dt class="text-sm font-medium text-gray-500">Lease End Date</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $tenant->lease_end->format('F d, Y') }}</dd>
                    </div>

                    <div>
                        <dt class="text-sm font-medium text-gray-500">Lease Duration</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            {{ $tenant->lease_start->diffInMonths($tenant->lease_end) }} months
                        </dd>
                    </div>

                    <div>
                        <dt class="text-sm font-medium text-gray-500">Days Remaining</dt>
                        <dd class="mt-1 text-sm">
                            @php
                                $daysRemaining = now()->diffInDays($tenant->lease_end, false);
                            @endphp
                            @if($daysRemaining > 0)
                                <span class="text-green-600 font-medium">{{ $daysRemaining }} days left</span>
                            @elseif($daysRemaining < 0)
                                <span class="text-red-600 font-medium">Expired {{ abs($daysRemaining) }} days ago</span>
                            @else
                                <span class="text-yellow-600 font-medium">Expires today</span>
                            @endif
                        </dd>
                    </div>
                </dl>
            </div>
             <!-- Add this after the Lease Information section in your blade file -->

<!-- Payment Summary Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
    <div class="bg-white shadow rounded-lg p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 font-medium">Total Paid</p>
                <p class="text-2xl font-bold text-green-600 mt-1">R{{ number_format($totalPaid, 2) }}</p>
            </div>
            <div class="bg-green-100 p-3 rounded-lg">
                <i class="fas fa-check-circle text-2xl text-green-600"></i>
            </div>
        </div>
    </div>

    <div class="bg-white shadow rounded-lg p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 font-medium">Pending</p>
                <p class="text-2xl font-bold text-yellow-600 mt-1">R{{ number_format($totalPending, 2) }}</p>
            </div>
            <div class="bg-yellow-100 p-3 rounded-lg">
                <i class="fas fa-clock text-2xl text-yellow-600"></i>
            </div>
        </div>
    </div>

    <div class="bg-white shadow rounded-lg p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 font-medium">Overdue</p>
                <p class="text-2xl font-bold text-red-600 mt-1">R{{ number_format($totalOverdue, 2) }}</p>
            </div>
            <div class="bg-red-100 p-3 rounded-lg">
                <i class="fas fa-exclamation-circle text-2xl text-red-600"></i>
            </div>
        </div>
    </div>
</div>

<!-- Success Message -->
@if (session()->has('message'))
    <div class="mt-6 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg">
        {{ session('message') }}
    </div>
@endif

<!-- Payment Schedule -->
<div class="bg-white shadow rounded-lg p-6 mt-6">
    <h2 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
        <i class="fas fa-calendar-alt text-blue-500 mr-2"></i>
        Payment Schedule
    </h2>
    
    @if(count($paymentSchedule) > 0)
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Month</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Due Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Amount Due</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Amount Paid</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Balance</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($paymentSchedule as $schedule)
                        <tr class="{{ $schedule['is_current_month'] ? 'bg-blue-50' : '' }}">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">
                                    {{ $schedule['month'] }}
                                    @if($schedule['is_current_month'])
                                        <span class="ml-2 px-2 py-1 text-xs bg-blue-100 text-blue-700 rounded-full">Current</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ \Carbon\Carbon::parse($schedule['due_date'])->format('M d, Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">
                                R{{ number_format($schedule['amount_due'], 2) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-green-600 font-medium">
                                R{{ number_format($schedule['amount_paid'], 2) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium {{
                                $schedule['balance'] > 0 ? 'text-red-600' : 'text-green-600'
                            }}">
                                R{{ number_format($schedule['balance'], 2) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full {{
                                    $schedule['status'] === 'paid' ? 'bg-green-100 text-green-800' :
                                    ($schedule['status'] === 'overdue' ? 'bg-red-100 text-red-800' :
                                    ($schedule['status'] === 'partial' ? 'bg-yellow-100 text-yellow-800' :
                                    'bg-gray-100 text-gray-800'))
                                }}">
                                    {{ ucfirst($schedule['status']) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                @if($schedule['status'] !== 'paid')
                                    <button 
                                        wire:click="openPaymentModal('{{ $schedule['month'] }}', {{ $schedule['year'] }}, {{ $schedule['month_num'] }}, {{ $schedule['amount_due'] }})"
                                        class="text-blue-600 hover:text-blue-900 font-medium">
                                        <i class="fas fa-plus-circle mr-1"></i>Record Payment
                                    </button>
                                @else
                                    <span class="text-green-600">
                                        <i class="fas fa-check-circle mr-1"></i>
                                        @if($schedule['payment_date'])
                                            Paid {{ \Carbon\Carbon::parse($schedule['payment_date'])->format('M d') }}
                                        @endif
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-gray-50">
                    <tr>
                        <td colspan="2" class="px-6 py-4 text-sm font-bold text-gray-900">Totals</td>
                        <td class="px-6 py-4 text-sm font-bold text-gray-900">
                            R{{ number_format(collect($paymentSchedule)->sum('amount_due'), 2) }}
                        </td>
                        <td class="px-6 py-4 text-sm font-bold text-green-600">
                            R{{ number_format($totalPaid, 2) }}
                        </td>
                        <td class="px-6 py-4 text-sm font-bold text-red-600">
                            R{{ number_format($totalPending + $totalOverdue, 2) }}
                        </td>
                        <td colspan="2"></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    @else
        <div class="text-center py-8 text-gray-500">
            <i class="fas fa-calendar-times text-4xl mb-2"></i>
            <p>No payment schedule available. Please set lease dates.</p>
        </div>
    @endif
</div>

<!-- Payment Modal -->
@if($showPaymentModal)
<div class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <!-- Background overlay -->
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" wire:click="closePaymentModal"></div>

        <!-- Modal panel -->
        <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                <div class="sm:flex sm:items-start">
                    <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-blue-100 sm:mx-0 sm:h-10 sm:w-10">
                        <i class="fas fa-money-bill-wave text-blue-600"></i>
                    </div>
                    <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left flex-1">
                        <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                            Record Payment for {{ $paymentMonth }}
                        </h3>
                        <div class="mt-4 space-y-4">
                            <!-- Amount -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Amount *</label>
                                <input type="number" step="0.01" wire:model="paymentAmount" 
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                @error('paymentAmount') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <!-- Payment Date -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Payment Date *</label>
                                <input type="date" wire:model="paymentDate" 
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                @error('paymentDate') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <!-- Payment Method -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Payment Method *</label>
                                <select wire:model="paymentMethod" 
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                    <option value="cash">Cash</option>
                                    <option value="bank_transfer">Bank Transfer</option>
                                    <option value="nsfas">NSFAS</option>
                                    <option value="bursary">Bursary</option>
                                </select>
                                @error('paymentMethod') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <!-- Reference Number -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Reference Number</label>
                                <input type="text" wire:model="referenceNumber" 
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                @error('referenceNumber') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <!-- Notes -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Notes</label>
                                <textarea wire:model="paymentNotes" rows="2"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"></textarea>
                                @error('paymentNotes') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                <button type="button" wire:click="savePayment"
                    class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:ml-3 sm:w-auto sm:text-sm">
                    Save Payment
                </button>
                <button type="button" wire:click="closePaymentModal"
                    class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                    Cancel
                </button>
            </div>
        </div>
    </div>
</div>
@endif
            <!-- Documents (for Residential tenants) -->
            @if($tenant->tenant_type === 'residential')
            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Documents</h2>
                <div class="space-y-4">
                    @if($tenant->bank_statement_path)
                    <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg">
                        <div class="flex items-center">
                            <svg class="h-8 w-8 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"/>
                            </svg>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-gray-900">Bank Statement</p>
                                <p class="text-xs text-gray-500">PDF Document</p>
                            </div>
                        </div>
                        <button wire:click="downloadDocument('bank_statement')" class="px-3 py-1 bg-indigo-600 text-white text-sm rounded hover:bg-indigo-700">
                            Download
                        </button>
                    </div>
                    @endif

                    @if($tenant->contract_path)
                    <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg">
                        <div class="flex items-center">
                            <svg class="h-8 w-8 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"/>
                            </svg>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-gray-900">Contract / Lease Agreement</p>
                                <p class="text-xs text-gray-500">PDF Document</p>
                            </div>
                        </div>
                        <button wire:click="downloadDocument('contract')" class="px-3 py-1 bg-indigo-600 text-white text-sm rounded hover:bg-indigo-700">
                            Download
                        </button>
                    </div>
                    @endif
                </div>
            </div>
            @endif
        </div>

        <!-- Right Column - Financial Summary -->
        <div class="space-y-6">
            <!-- Payment Summary -->
            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Payment Summary</h2>
                <dl class="space-y-4">
                    <div class="flex justify-between">
                        <dt class="text-sm text-gray-500">Total Paid</dt>
                        <dd class="text-sm font-semibold text-green-600">R{{ number_format($totalPaid, 2) }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-sm text-gray-500">Pending</dt>
                        <dd class="text-sm font-semibold text-yellow-600">R{{ number_format($totalPending, 2) }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-sm text-gray-500">Overdue</dt>
                        <dd class="text-sm font-semibold text-red-600">R{{ number_format($totalOverdue, 2) }}</dd>
                    </div>
                </dl>
            </div>

            <!-- Recent Payments -->
            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Recent Payments</h2>
                @if($payments->count() > 0)
                    <div class="space-y-3">
                        @foreach($payments->take(5) as $payment)
                        <div class="border-l-4 {{ $payment->status === 'paid' ? 'border-green-500' : ($payment->status === 'overdue' ? 'border-red-500' : 'border-yellow-500') }} pl-3 py-2">
                            <div class="flex justify-between">
                                <span class="text-sm font-medium text-gray-900">R{{ number_format($payment->amount, 2) }}</span>
                                <span class="text-xs text-gray-500">{{ $payment->payment_date->format('M d, Y') }}</span>
                            </div>
                            <div class="text-xs text-gray-500 capitalize">{{ str_replace('_', ' ', $payment->payment_type) }}</div>
                            <span class="text-xs px-2 py-0.5 rounded-full {{ $payment->status === 'paid' ? 'bg-green-100 text-green-800' : ($payment->status === 'overdue' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                                {{ ucfirst($payment->status) }}
                            </span>
                        </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-gray-500">No payment records yet.</p>
                @endif
            </div>

            <!-- Quick Actions -->
            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h2>
                <div class="space-y-2">
                    <button class="w-full px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 text-sm">
                        Record Payment
                    </button>
                    <button class="w-full px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 text-sm">
                        Send Reminder
                    </button>
                    <button class="w-full px-4 py-2 bg-red-100 text-red-700 rounded-md hover:bg-red-200 text-sm">
                        Suspend Tenant
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>