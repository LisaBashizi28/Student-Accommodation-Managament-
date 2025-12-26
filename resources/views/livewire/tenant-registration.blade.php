<div>
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Register Tenant</h1>
        <p class="text-gray-600">Room {{ $room->room_number }} - {{ $room->room_type === 'sharing' ? 'Sharing Room' : 'Single Room' }}</p>
    </div>

    <div class="bg-white shadow rounded-lg p-6">
        <form wire:submit="save">
            <!-- Tenant Type -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Tenant Type</label>
                <div class="grid grid-cols-3 gap-4">
                    <label class="relative flex cursor-pointer rounded-lg border p-4 hover:border-indigo-500 {{ $tenant_type === 'cash_student' ? 'border-indigo-500 bg-indigo-50' : 'border-gray-300' }}">
                        <input type="radio" wire:model.live="tenant_type" value="cash_student" class="sr-only">
                        <span class="flex flex-1">
                            <span class="flex flex-col">
                                <span class="block text-sm font-medium text-gray-900">Cash Student</span>
                                <span class="mt-1 flex items-center text-sm text-gray-500">Pay directly with cash</span>
                            </span>
                        </span>
                    </label>

                    <label class="relative flex cursor-pointer rounded-lg border p-4 hover:border-indigo-500 {{ $tenant_type === 'nsfas' ? 'border-indigo-500 bg-indigo-50' : 'border-gray-300' }}">
                        <input type="radio" wire:model.live="tenant_type" value="nsfas" class="sr-only">
                        <span class="flex flex-1">
                            <span class="flex flex-col">
                                <span class="block text-sm font-medium text-gray-900">NSFAS</span>
                                <span class="mt-1 flex items-center text-sm text-gray-500">Funded by NSFAS or bursary</span>
                            </span>
                        </span>
                    </label>

                    <label class="relative flex cursor-pointer rounded-lg border p-4 hover:border-indigo-500 {{ $tenant_type === 'residential' ? 'border-indigo-500 bg-indigo-50' : 'border-gray-300' }}">
                        <input type="radio" wire:model.live="tenant_type" value="residential" class="sr-only">
                        <span class="flex flex-1">
                            <span class="flex flex-col">
                                <span class="block text-sm font-medium text-gray-900">Residential</span>
                                <span class="mt-1 flex items-center text-sm text-gray-500">Non-student tenant</span>
                            </span>
                        </span>
                    </label>
                </div>
                @error('tenant_type') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <!-- Select Bed -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700">Select Bed</label>
                <select wire:model="selected_bed_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">Choose a bed</option>
                    @foreach($availableBeds as $bed)
                        <option value="{{ $bed->id }}">Bed {{ $bed->bed_label }}</option>
                    @endforeach
                </select>
                @error('selected_bed_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Full Name -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Full Name</label>
                    <input type="text" wire:model="full_name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @error('full_name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Email</label>
                    <input type="email" wire:model="email" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @error('email') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <!-- Phone -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Phone</label>
                    <input type="text" wire:model="phone" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @error('phone') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <!-- Conditional Fields based on Tenant Type -->
                @if($tenant_type === 'cash_student' || $tenant_type === 'nsfas')
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Student Number</label>
                        <input type="text" wire:model="student_number" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @error('student_number') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                @endif

                @if($tenant_type === 'residential')
                    <div>
                        <label class="block text-sm font-medium text-gray-700">ID Number</label>
                        <input type="text" wire:model="id_number" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @error('id_number') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                @endif

                @if($tenant_type === 'nsfas')
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Funder</label>
                        <input type="text" wire:model="funder" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @error('funder') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Merchant Name</label>
                        <input type="text" wire:model="merchant_name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @error('merchant_name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                @endif

                <!-- Lease Dates -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Lease Start Date</label>
                    <input type="date" wire:model="lease_start" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @error('lease_start') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Lease End Date</label>
                    <input type="date" wire:model="lease_end" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @error('lease_end') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <!-- Financial Fields -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Monthly Rent</label>
                    <input type="number" step="0.01" wire:model="monthly_rent" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @error('monthly_rent') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                @if($tenant_type === 'cash_student')
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Registration Fee</label>
                        <input type="number" step="0.01" wire:model="registration_fee" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @error('registration_fee') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                @endif
            </div>

            <!-- File Uploads for Residential -->
            @if($tenant_type === 'residential')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Bank Statement (PDF)</label>
                        <input type="file" wire:model="bank_statement" accept=".pdf" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                        @error('bank_statement') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        <div wire:loading wire:target="bank_statement" class="text-sm text-gray-500 mt-1">Uploading...</div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Contract/Lease Agreement (PDF)</label>
                        <input type="file" wire:model="contract" accept=".pdf" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                        @error('contract') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        <div wire:loading wire:target="contract" class="text-sm text-gray-500 mt-1">Uploading...</div>
                    </div>
                </div>
            @endif

            <!-- Action Buttons -->
            <div class="flex justify-end space-x-4">
                <a href="{{ route('rooms.index') }}" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                    Cancel
                </a>
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                    Register Tenant
                </button>
            </div>
        </form>
    </div>
</div>