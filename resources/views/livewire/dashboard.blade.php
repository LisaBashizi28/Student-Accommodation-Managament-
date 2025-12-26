<div>
    <!-- Header -->
    <div class="mb-6">
        <div class="flex justify-between items-start">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Dashboard</h1>
                <p class="text-gray-600">Welcome back, {{ Auth::user()->name }}</p>
                @if($siteName)
                    <div class="mt-2 inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        {{ $siteName }}
                    </div>
                @endif
            </div>
            
            <!-- Quick Actions -->
            <div class="flex space-x-2">
                <button onclick="window.location.href='{{ route('pre-billing.dashboard') }}'"
                        class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-lg hover:from-indigo-700 hover:to-purple-700 transition">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    Pre-Billing
                </button>
                
                <button onclick="window.location.href='{{ route('payment-reminders.index') }}'"
                        class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-green-600 to-emerald-600 text-white rounded-lg hover:from-green-700 hover:to-emerald-700 transition">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                    </svg>
                    Reminders
                </button>
            </div>
        </div>
    </div>

    <!-- View Toggle -->
    <div class="mb-6 flex gap-2">
        <button 
            wire:click="setView('overview')"
            class="px-4 py-2 rounded-lg font-medium transition {{ $view === 'overview' ? 'bg-indigo-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-50 border border-gray-300' }}"
        >
            Overview
        </button>
        <button 
            wire:click="setView('students')"
            class="px-4 py-2 rounded-lg font-medium transition {{ $view === 'students' ? 'bg-indigo-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-50 border border-gray-300' }}"
        >
            Students (Rooms)
        </button>
        <button 
            wire:click="setView('residence')"
            class="px-4 py-2 rounded-lg font-medium transition {{ $view === 'residence' ? 'bg-indigo-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-50 border border-gray-300' }}"
        >
            Residence (Apartments)
        </button>
    </div>

    @if($view === 'overview')
        <!-- Overview Stats -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Total Beds -->
            <div class="bg-white overflow-hidden shadow rounded-lg border border-gray-200">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-gradient-to-r from-indigo-500 to-purple-500 rounded-md p-3">
                            <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                            </svg>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Total Beds</dt>
                                <dd class="text-3xl font-semibold text-gray-900">{{ $totalBeds }}</dd>
                                <dd class="text-xs text-gray-500 mt-1">
                                   {{ $this->occupancyRate }}% occupied
                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Available Beds -->
            <div class="bg-white overflow-hidden shadow rounded-lg border border-gray-200">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-gradient-to-r from-green-500 to-emerald-500 rounded-md p-3">
                            <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Available Beds</dt>
                                <dd class="text-3xl font-semibold text-gray-900">{{ $availableBeds }}</dd>
                                <dd class="text-xs text-gray-500 mt-1">
                                    {{ $totalBeds > 0 ? round(($availableBeds / $totalBeds) * 100, 1) : 0 }}% available
                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Unavailable Beds -->
            <div class="bg-white overflow-hidden shadow rounded-lg border border-gray-200">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-gradient-to-r from-red-500 to-pink-500 rounded-md p-3">
                            <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Unavailable Beds</dt>
                                <dd class="text-3xl font-semibold text-gray-900">{{ $unavailableBeds }}</dd>
                                <dd class="text-xs text-gray-500 mt-1">Locked/Maintenance</dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Rooms -->
            <div class="bg-white overflow-hidden shadow rounded-lg border border-gray-200">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-gradient-to-r from-purple-500 to-pink-500 rounded-md p-3">
                            <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Available Rooms</dt>
                                <dd class="text-3xl font-semibold text-gray-900">{{ $vacantRooms + $partiallyOccupiedRooms }}</dd>
                                <dd class="text-xs text-gray-500 mt-1">
                                    {{ $partiallyOccupiedRooms }} partially occupied
                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Revenue Stats -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <!-- Monthly Revenue -->
            <div class="bg-white overflow-hidden shadow rounded-lg border border-gray-200">
                <div class="p-5">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500 truncate">Monthly Revenue</p>
                            <p class="mt-1 text-3xl font-semibold text-gray-900">R{{ number_format($monthlyRevenue, 2) }}</p>
                            @php
                                $growth = $this->getRevenueGrowth();
                                $growthColor = $growth >= 0 ? 'text-green-600' : 'text-red-600';
                                $growthIcon = $growth >= 0 ? '↑' : '↓';
                            @endphp
                            <div class="flex items-center mt-1">
                                <span class="text-sm {{ $growthColor }} font-medium">
                                    {{ $growthIcon }} {{ abs($growth) }}%
                                </span>
                                <span class="text-sm text-gray-500 ml-2">vs last month</span>
                            </div>
                        </div>
                        <div class="flex-shrink-0 bg-gradient-to-r from-green-100 to-emerald-100 rounded-lg p-3">
                            <svg class="h-8 w-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Annual Revenue -->
            <div class="bg-white overflow-hidden shadow rounded-lg border border-gray-200">
                <div class="p-5">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500 truncate">Annual Revenue</p>
                            <p class="mt-1 text-3xl font-semibold text-gray-900">R{{ number_format($annualRevenue, 2) }}</p>
                            <p class="text-sm text-gray-500 mt-1">{{ date('Y') }} Year to Date</p>
                        </div>
                        <div class="flex-shrink-0 bg-gradient-to-r from-blue-100 to-indigo-100 rounded-lg p-3">
                            <svg class="h-8 w-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pending Payments -->
            <div class="bg-white overflow-hidden shadow rounded-lg border border-gray-200">
                <div class="p-5">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500 truncate">Pending Payments</p>
                            <p class="mt-1 text-3xl font-semibold text-gray-900">{{ $pendingPayments }}</p>
                            <p class="text-sm text-gray-500 mt-1">Require action</p>
                        </div>
                        <div class="flex-shrink-0 bg-gradient-to-r from-yellow-100 to-orange-100 rounded-lg p-3">
                            <svg class="h-8 w-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tenant Stats -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <!-- Total Tenants -->
            <div class="bg-white overflow-hidden shadow rounded-lg border border-gray-200">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-gradient-to-r from-blue-500 to-cyan-500 rounded-md p-3">
                            <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Total Tenants</dt>
                                <dd class="text-3xl font-semibold text-gray-900">{{ $totalTenants }}</dd>
                                <dd class="text-xs text-gray-500 mt-1">
                                    {{ $studentTenants }} students, {{ $residentialTenants }} residential
                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Student Tenants -->
            <div class="bg-white overflow-hidden shadow rounded-lg border border-gray-200">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-gradient-to-r from-yellow-500 to-amber-500 rounded-md p-3">
                            <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Students</dt>
                                <dd class="text-3xl font-semibold text-gray-900">{{ $studentTenants }}</dd>
                                <dd class="text-xs text-gray-500 mt-1">
                                    {{ $totalTenants > 0 ? round(($studentTenants / $totalTenants) * 100, 1) : 0 }}% of total
                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Residential Tenants -->
            <div class="bg-white overflow-hidden shadow rounded-lg border border-gray-200">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-gradient-to-r from-purple-500 to-violet-500 rounded-md p-3">
                            <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Residential</dt>
                                <dd class="text-3xl font-semibold text-gray-900">{{ $residentialTenants }}</dd>
                                <dd class="text-xs text-gray-500 mt-1">
                                    {{ $totalTenants > 0 ? round(($residentialTenants / $totalTenants) * 100, 1) : 0 }}% of total
                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Room Status Chart -->
            <div class="bg-white shadow rounded-lg border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Room Status Distribution</h3>
                <div class="h-64 flex items-center justify-center">
                    <canvas id="roomStatusChart"></canvas>
                </div>
            </div>

            <!-- Revenue Trend Chart -->
            <div class="bg-white shadow rounded-lg border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Revenue Trend (Last 6 Months)</h3>
                <div class="h-64">
                    <canvas id="revenueTrendChart"></canvas>
                </div>
            </div>
        </div>

    @elseif($view === 'students')
        <!-- Student Accommodation Stats -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white overflow-hidden shadow rounded-lg border border-gray-200">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-gradient-to-r from-indigo-500 to-purple-500 rounded-md p-3">
                            <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                            </svg>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Total Rooms</dt>
                                <dd class="text-3xl font-semibold text-gray-900">{{ $totalRooms }}</dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow rounded-lg border border-gray-200">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-gradient-to-r from-green-500 to-emerald-500 rounded-md p-3">
                            <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Vacant Rooms</dt>
                                <dd class="text-3xl font-semibold text-gray-900">{{ $vacantRooms }}</dd>
                                <dd class="text-xs text-gray-500 mt-1">
                                    {{ $totalRooms > 0 ? round(($vacantRooms / $totalRooms) * 100, 1) : 0 }}% vacancy rate
                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow rounded-lg border border-gray-200">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-gradient-to-r from-blue-500 to-cyan-500 rounded-md p-3">
                            <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                            </svg>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Occupied Rooms</dt>
                                <dd class="text-3xl font-semibold text-gray-900">{{ $occupiedRooms }}</dd>
                                @if($partiallyOccupiedRooms > 0)
                                    <dd class="text-xs text-yellow-600 mt-1 font-medium">
                                        {{ $partiallyOccupiedRooms }} partially occupied
                                    </dd>
                                @endif
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow rounded-lg border border-gray-200">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-gradient-to-r from-purple-500 to-pink-500 rounded-md p-3">
                            <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                            </svg>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Bed Occupancy</dt>
                                <dd class="text-3xl font-semibold text-gray-900">{{ $occupiedBeds }}/{{ $totalBeds }}</dd>
                                <dd class="text-xs text-gray-500 mt-1">
                                    {{ $this->occupancyRate }}% occupancy rate
                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detailed Bed Stats -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white shadow rounded-lg border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Bed Availability</h3>
                <div class="space-y-4">
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Available Beds</span>
                        <span class="font-semibold text-green-600">{{ $availableBeds }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Occupied Beds</span>
                        <span class="font-semibold text-blue-600">{{ $occupiedBeds }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Unavailable Beds</span>
                        <span class="font-semibold text-red-600">{{ $unavailableBeds }}</span>
                    </div>
                </div>
            </div>

            <div class="bg-white shadow rounded-lg border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Room Status</h3>
                <div class="space-y-4">
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Vacant Rooms</span>
                        <span class="font-semibold text-green-600">{{ $vacantRooms }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Occupied Rooms</span>
                        <span class="font-semibold text-blue-600">{{ $occupiedRooms }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Partially Occupied</span>
                        <span class="font-semibold text-yellow-600">{{ $partiallyOccupiedRooms }}</span>
                    </div>
                </div>
            </div>

            <div class="bg-white shadow rounded-lg border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Quick Actions</h3>
                <div class="space-y-3">
                    {{-- <a href="{{ route('rooms.index') }}" 
                       class="block w-full text-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                        View All Rooms
                    </a> --}}
                    {{-- <a href="{{ route('rooms.create') }}" 
                       class="block w-full text-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                        Add New Room
                    </a> --}}
                    <a href="{{ route('tenants.index') }}" 
                       class="block w-full text-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                        Manage Tenants
                    </a>
                </div>
            </div>
        </div>

    @elseif($view === 'residence')
        <!-- Residential Stats -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
            <div class="bg-white overflow-hidden shadow rounded-lg border border-gray-200">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-gradient-to-r from-indigo-500 to-purple-500 rounded-md p-3">
                            <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Total Apartments</dt>
                                <dd class="text-3xl font-semibold text-gray-900">{{ $totalApartments }}</dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow rounded-lg border border-gray-200">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-gradient-to-r from-green-500 to-emerald-500 rounded-md p-3">
                            <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Vacant Apartments</dt>
                                <dd class="text-3xl font-semibold text-gray-900">{{ $vacantApartments }}</dd>
                                <dd class="text-xs text-gray-500 mt-1">
                                    {{ $totalApartments > 0 ? round(($vacantApartments / $totalApartments) * 100, 1) : 0 }}% vacancy rate
                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow rounded-lg border border-gray-200">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-gradient-to-r from-blue-500 to-cyan-500 rounded-md p-3">
                            <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                            </svg>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Occupied Apartments</dt>
                                <dd class="text-3xl font-semibold text-gray-900">{{ $occupiedApartments }}</dd>
                                <dd class="text-xs text-gray-500 mt-1">
                                    {{ $totalApartments > 0 ? round(($occupiedApartments / $totalApartments) * 100, 1) : 0 }}% occupancy rate
                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Residential Details -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            <div class="bg-white shadow rounded-lg border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Residential Summary</h3>
                <div class="space-y-4">
                    <div class="flex justify-between items-center pb-3 border-b border-gray-200">
                        <span class="text-gray-600">Total Residential Tenants</span>
                        <span class="font-semibold text-gray-900">{{ $residentialTenants }}</span>
                    </div>
                    <div class="flex justify-between items-center pb-3 border-b border-gray-200">
                        <span class="text-gray-600">Active Contracts</span>
                        <span class="font-semibold text-green-600">{{ $residentialTenants }}</span>
                    </div>
                    <div class="flex justify-between items-center pb-3 border-b border-gray-200">
                        <span class="text-gray-600">Average Monthly Rent</span>
                        <span class="font-semibold text-blue-600">
                            R{{ number_format($averageResidentialRent, 2) }}
                        </span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Revenue from Residential</span>
                        <span class="font-semibold text-purple-600">
                            R{{ number_format($residentialRevenue, 2) }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="bg-white shadow rounded-lg border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Quick Actions</h3>
                <div class="space-y-3">
                    {{-- <a href="{{ route('apartments.index') }}" 
                       class="block w-full text-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                        View All Apartments
                    </a> --}}
                    {{-- <a href="{{ route('apartments.create') }}" 
                       class="block w-full text-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                        Add New Apartment
                    </a> --}}
                    {{-- <a href="{{ route('tenants.create') }}" 
                       class="block w-full text-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                        Add Residential Tenant
                    </a> --}}
                    {{-- <a href="{{ route('contracts.index') }}" 
                       class="block w-full text-center px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition">
                        Manage Contracts
                    </a> --}}
                </div>
            </div>
        </div>
    @endif

    <!-- Recent Activity Section -->
    <div class="mt-8">
        <div class="bg-white shadow rounded-lg border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800">Recent Activity</h3>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    @foreach($recentTenants as $tenant)
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-10 w-10 bg-blue-100 rounded-full flex items-center justify-center">
                                    <span class="text-blue-600 font-semibold">
                                        {{ strtoupper(substr($tenant->full_name, 0, 1)) }}
                                    </span>
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900">
                                        {{ $tenant->full_name }}
                                    </div>
                                    <div class="text-sm text-gray-500">
                                        {{ $tenant->tenant_type === 'cash_student' ? 'Cash Student' : 
                                           ($tenant->tenant_type === 'nsfas' ? 'NSFAS Student' : 'Residential') }}
                                    </div>
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="text-sm text-gray-500">
                                    {{ $tenant->created_at->diffForHumans() }}
                                </div>
                                <div class="text-sm font-medium text-gray-900">
                                    @if($tenant->room)
                                        Room {{ $tenant->room->room_number }}
                                    @elseif($tenant->apartment)
                                        Apt {{ $tenant->apartment->apartment_number }}
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                    
                    @if($recentTenants->isEmpty())
                        <div class="text-center py-8 text-gray-500">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.801 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.801 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z"/>
                            </svg>
                            <p class="mt-2">No recent activity</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('livewire:init', () => {
        // Initialize charts
        function initRoomStatusChart() {
            const ctx = document.getElementById('roomStatusChart').getContext('2d');
            new Chart(ctx, {
                type: 'doughnut',
                data: @json($roomStatusData),
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    let label = context.label || '';
                                    if (label) {
                                        label += ': ';
                                    }
                                    label += context.raw;
                                    return label;
                                }
                            }
                        }
                    }
                }
            });
        }
        
        function initRevenueTrendChart() {
            const ctx = document.getElementById('revenueTrendChart').getContext('2d');
            new Chart(ctx, {
                type: 'line',
                data: @json($revenueTrendData),
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return 'R' + value.toLocaleString();
                                }
                            }
                        }
                    },
                    plugins: {
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return 'Revenue: R' + context.raw.toLocaleString();
                                }
                            }
                        }
                    }
                }
            });
        }
        
        // Initialize charts when Livewire is ready
        Livewire.on('charts-ready', () => {
            initRoomStatusChart();
            initRevenueTrendChart();
        });
        
        // Initialize charts on page load
        setTimeout(() => {
            if (document.getElementById('roomStatusChart')) {
                initRoomStatusChart();
            }
            if (document.getElementById('revenueTrendChart')) {
                initRevenueTrendChart();
            }
        }, 100);
    });
</script>
@endpush