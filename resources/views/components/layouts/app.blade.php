<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'CJS Accommodation Management' }}</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                        },
                        secondary: {
                            50: '#fdf4ff',
                            500: '#d946ef',
                            600: '#c026d3',
                        },
                        success: {
                            50: '#f0fdf4',
                            500: '#10b981',
                        },
                        warning: {
                            50: '#fffbeb',
                            500: '#f59e0b',
                        },
                        danger: {
                            50: '#fef2f2',
                            500: '#ef4444',
                        }
                    },
                    fontFamily: {
                        'sans': ['Poppins', 'system-ui', '-apple-system', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Chart.js for Dashboard -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    @livewireStyles
    
    <style>
        body {
            background: linear-gradient(135deg, #f6f9fc 0%, #f0f4f8 100%);
            min-height: 100vh;
            padding-top: 120px; /* Espace pour la navigation fixe */
        }
        
        .nav-active {
            background: linear-gradient(90deg, #3b82f6 0%, #2563eb 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
        }
        
        .card-hover {
            transition: all 0.3s ease;
        }
        
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .gradient-text {
            background: linear-gradient(90deg, #3b82f6 0%, #8b5cf6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .pulse-animation {
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(37, 99, 235, 0.4); }
            70% { box-shadow: 0 0 0 10px rgba(37, 99, 235, 0); }
            100% { box-shadow: 0 0 0 0 rgba(37, 99, 235, 0); }
        }
        
        .slide-in {
            animation: slideIn 0.5s ease-out;
        }
        
        @keyframes slideIn {
            from { transform: translateY(-20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        
        /* Style pour la navigation fixe */
        .fixed-nav {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.95);
        }
        
        /* Effet au scroll */
        .nav-scrolled {
            box-shadow: 0 6px 30px rgba(0, 0, 0, 0.15);
            background: rgba(255, 255, 255, 0.98);
        }
        
        /* Animation de notification */
        @keyframes notification {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }
        
        .notification-badge {
            animation: notification 2s ease-in-out infinite;
        }
        
        /* Hover effects pour les liens */
        .nav-link-hover {
            position: relative;
            overflow: hidden;
        }
        
        .nav-link-hover::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 3px;
            background: linear-gradient(90deg, #3b82f6, #8b5cf6);
            transition: all 0.3s ease;
            transform: translateX(-50%);
            border-radius: 2px;
        }
        
        .nav-link-hover:hover::after {
            width: 80%;
        }
        
        .nav-link-hover.active::after {
            width: 100%;
            background: white;
        }
        
        /* Chart container styles */
        .chart-container {
            position: relative;
            height: 300px;
            width: 100%;
        }
        
        /* Stat card animations */
        .stat-card {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .stat-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }
        
        /* Loading animation */
        .loading-spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(59, 130, 246, 0.3);
            border-radius: 50%;
            border-top-color: #3b82f6;
            animation: spin 1s ease-in-out infinite;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body class="font-sans">
    <!-- Top Header -->
    <div class="gradient-bg text-white py-2 px-4 fixed-nav">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <div class="flex items-center space-x-2">
                <i class="fas fa-university text-yellow-300"></i>
                <span class="text-sm font-medium">CJS Accommodation Management Portal</span>
            </div>
            <div class="text-sm">
                <i class="fas fa-calendar-alt mr-1"></i>
                <span id="current-date">{{ now()->format('l, F j, Y') }}</span>
            </div>
        </div>
    </div>

    <!-- Main Navigation - FIXED -->
    <nav class="fixed-nav mt-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                <!-- Logo Section -->
                <div class="flex items-center">
                    <div class="flex items-center space-x-4">
                        <div class="relative">
                            <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center shadow-lg">
                                <i class="fas fa-home text-white text-xl"></i>
                                <div class="absolute -top-1 -right-1 w-5 h-5 bg-green-500 rounded-full border-2 border-white notification-badge"></div>
                            </div>
                        </div>
                        <div>
                            <h1 class="text-2xl font-bold gradient-text">CJS<span class="text-gray-800">Homes</span></h1>
                            <p class="text-sm text-gray-500">Accommodation Management</p>
                        </div>
                    </div>
                </div>

                <!-- Navigation Links -->
                <div class="hidden md:flex items-center space-x-2">
                    <!-- Dashboard Link -->
                    <a href="{{ route('dashboard') }}" 
                       class="nav-link-hover flex items-center px-5 py-3 rounded-xl mx-1 font-medium transition-all duration-300 {{ request()->routeIs('dashboard') ? 'nav-active active' : 'text-gray-700 hover:bg-blue-50 hover:text-blue-600' }}">
                        <i class="fas fa-tachometer-alt mr-3 {{ request()->routeIs('dashboard') ? 'text-white' : 'text-blue-400' }}"></i>
                        <span>Dashboard</span>
                        @if(request()->routeIs('dashboard'))
                        <div class="ml-3 w-2 h-2 bg-white rounded-full pulse-animation"></div>
                        @endif
                    </a>
                    
                    <!-- Pre-Billing Link -->
                    @can('create pre-billing')
                    <a href="{{ route('pre-billing.dashboard') }}" 
                       class="nav-link-hover flex items-center px-5 py-3 rounded-xl mx-1 font-medium transition-all duration-300 {{ request()->routeIs('pre-billing.*') ? 'nav-active active' : 'text-gray-700 hover:bg-indigo-50 hover:text-indigo-600' }}">
                        <div class="relative">
                            <i class="fas fa-file-invoice-dollar mr-3 {{ request()->routeIs('pre-billing.*') ? 'text-white' : 'text-indigo-400' }}"></i>
                            <!-- Notification badge -->
                            @php
                                $pendingBillingCount = \App\Models\PreBilling::where('status', 'pending_review')->count();
                            @endphp
                            @if($pendingBillingCount > 0)
                            <span class="absolute -top-2 -right-2 w-5 h-5 bg-yellow-500 text-white text-xs rounded-full flex items-center justify-center">
                                {{ $pendingBillingCount }}
                            </span>
                            @endif
                        </div>
                        <span>Pre-Billing</span>
                        @if(request()->routeIs('pre-billing.*'))
                        <div class="ml-3 w-2 h-2 bg-white rounded-full pulse-animation"></div>
                        @endif
                    </a>
                    @endcan
                    
                    <!-- Tenant Pre-Billing Link (for Admin/Residence Manager) -->
                    @can('pre-bill tenants')
                    <a href="{{ route('tenants.pre-billing') }}" 
                       class="nav-link-hover flex items-center px-5 py-3 rounded-xl mx-1 font-medium transition-all duration-300 {{ request()->routeIs('tenants.pre-billing') ? 'nav-active active' : 'text-gray-700 hover:bg-emerald-50 hover:text-emerald-600' }}">
                        <div class="relative">
                            <i class="fas fa-check-square mr-3 {{ request()->routeIs('tenants.pre-billing') ? 'text-white' : 'text-emerald-400' }}"></i>
                            <!-- Notification badge for tenants ready for pre-billing -->
                            @php
                                $readyForPreBilling = \App\Models\Tenant::where('status', 'active')
                                    ->where('monthly_rent', '>', 0)
                                    ->where('is_pre_billed', false)
                                    ->count();
                            @endphp
                            @if($readyForPreBilling > 0)
                            <span class="absolute -top-2 -right-2 w-5 h-5 bg-green-500 text-white text-xs rounded-full flex items-center justify-center">
                                {{ $readyForPreBilling }}
                            </span>
                            @endif
                        </div>
                        <span>Mark Tenants</span>
                        @if(request()->routeIs('tenants.pre-billing'))
                        <div class="ml-3 w-2 h-2 bg-white rounded-full pulse-animation"></div>
                        @endif
                    </a>
                    @endcan
                    
                    <!-- Finance Billing Link -->
                    @can('generate invoices')
                    <a href="{{ route('finance.billing') }}" 
                       class="nav-link-hover flex items-center px-5 py-3 rounded-xl mx-1 font-medium transition-all duration-300 {{ request()->routeIs('finance.billing') ? 'nav-active active' : 'text-gray-700 hover:bg-rose-50 hover:text-rose-600' }}">
                        <div class="relative">
                            <i class="fas fa-file-invoice mr-3 {{ request()->routeIs('finance.billing') ? 'text-white' : 'text-rose-400' }}"></i>
                            <!-- Notification badge for pre-billed tenants -->
                            @php
                                $preBilledCount = \App\Models\Tenant::where('is_pre_billed', true)
                                    ->where('has_invoice', false)
                                    ->count();
                            @endphp
                            @if($preBilledCount > 0)
                            <span class="absolute -top-2 -right-2 w-5 h-5 bg-red-500 text-white text-xs rounded-full flex items-center justify-center">
                                {{ $preBilledCount }}
                            </span>
                            @endif
                        </div>
                        <span>Generate Invoices</span>
                        @if(request()->routeIs('finance.billing'))
                        <div class="ml-3 w-2 h-2 bg-white rounded-full pulse-animation"></div>
                        @endif
                    </a>
                    @endcan
                    
                    <!-- Rooms Link -->
                    @can('view rooms')
                    <a href="{{ route('rooms.index') }}" 
                       class="nav-link-hover flex items-center px-5 py-3 rounded-xl mx-1 font-medium transition-all duration-300 {{ request()->routeIs('rooms.*') ? 'nav-active active' : 'text-gray-700 hover:bg-green-50 hover:text-green-600' }}">
                        <div class="relative">
                            <i class="fas fa-door-open mr-3 {{ request()->routeIs('rooms.*') ? 'text-white' : 'text-green-400' }}"></i>
                            <!-- Notification badge -->
                            @php
                                $roomsNotification = 0;
                            @endphp
                            @if($roomsNotification > 0)
                            <span class="absolute -top-2 -right-2 w-5 h-5 bg-red-500 text-white text-xs rounded-full flex items-center justify-center">
                                {{ $roomsNotification }}
                            </span>
                            @endif
                        </div>
                        <span>Rooms</span>
                        @if(request()->routeIs('rooms.*'))
                        <div class="ml-3 w-2 h-2 bg-white rounded-full pulse-animation"></div>
                        @endif
                    </a>
                    @endcan
                    
                    <!-- Apartments Link -->
                    @can('view apartments')
                    <a href="{{ route('apartments.index') }}" 
                       class="nav-link-hover flex items-center px-5 py-3 rounded-xl mx-1 font-medium transition-all duration-300 {{ request()->routeIs('apartments.*') ? 'nav-active active' : 'text-gray-700 hover:bg-purple-50 hover:text-purple-600' }}">
                        <div class="relative">
                            <i class="fas fa-building mr-3 {{ request()->routeIs('apartments.*') ? 'text-white' : 'text-purple-400' }}"></i>
                        </div>
                        <span>Apartments</span>
                        @if(request()->routeIs('apartments.*'))
                        <div class="ml-3 w-2 h-2 bg-white rounded-full pulse-animation"></div>
                        @endif
                    </a>
                    @endcan
                    
                    <!-- Tenants Link -->
                    @can('view tenants')
                    <a href="{{ route('tenants.index') }}" 
                       class="nav-link-hover flex items-center px-5 py-3 rounded-xl mx-1 font-medium transition-all duration-300 {{ request()->routeIs('tenants.*') ? 'nav-active active' : 'text-gray-700 hover:bg-amber-50 hover:text-amber-600' }}">
                        <div class="relative">
                            <i class="fas fa-users mr-3 {{ request()->routeIs('tenants.*') ? 'text-white' : 'text-amber-400' }}"></i>
                            <!-- Notification badge -->
                            @php
                                $pendingPayments = \App\Models\Payment::where('status', 'pending')->count();
                            @endphp
                            @if($pendingPayments > 0)
                            <span class="absolute -top-2 -right-2 w-5 h-5 bg-red-500 text-white text-xs rounded-full flex items-center justify-center">
                                {{ $pendingPayments }}
                            </span>
                            @endif
                        </div>
                        <span>Tenants</span>
                        @if(request()->routeIs('tenants.*'))
                        <div class="ml-3 w-2 h-2 bg-white rounded-full pulse-animation"></div>
                        @endif
                    </a>
                    @endcan
                    
                    <!-- Profile Link -->
                    <a href="{{ route('profile') }}" 
                       class="nav-link-hover flex items-center px-5 py-3 rounded-xl mx-1 font-medium transition-all duration-300 {{ request()->routeIs('profile') ? 'nav-active active' : 'text-gray-700 hover:bg-gray-50 hover:text-gray-900' }}">
                        <i class="fas fa-user-circle mr-3 {{ request()->routeIs('profile') ? 'text-white' : 'text-gray-400' }}"></i>
                        <span>Profile</span>
                    </a>
                </div>

                <!-- User Profile -->
                <div class="flex items-center space-x-4">
                    <div class="hidden md:block text-right">
                        <p class="font-bold text-gray-800">{{ Auth::user()->name }}</p>
                        <p class="text-sm text-gray-500">
                            <i class="fas fa-shield-alt text-blue-400"></i>
                            @php
                                $roles = Auth::user()->getRoleNames()->first();
                            @endphp
                            {{ ucfirst($roles ?? 'User') }}
                        </p>
                    </div>
                    
                    <div class="relative group">
                        <div class="w-12 h-12 rounded-full bg-gradient-to-br from-orange-400 to-pink-500 flex items-center justify-center text-white font-bold text-lg cursor-pointer shadow-lg card-hover">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        
                        <!-- Dropdown Menu -->
                        <div class="absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-2xl border border-gray-200 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50">
                            <div class="p-4 border-b border-gray-100">
                                <p class="font-semibold text-gray-800">{{ Auth::user()->name }}</p>
                                <p class="text-sm text-gray-500">{{ Auth::user()->email }}</p>
                            </div>
                            <div class="p-2">
                                <a href="{{ route('profile') }}" class="flex items-center px-3 py-3 text-gray-700 hover:bg-blue-50 rounded-lg">
                                    <i class="fas fa-user-circle text-blue-500 mr-3"></i>
                                    <span>My Profile</span>
                                </a>
                                {{-- <a href="{{ route('settings') }}" class="flex items-center px-3 py-3 text-gray-700 hover:bg-blue-50 rounded-lg">
                                    <i class="fas fa-cog text-gray-500 mr-3"></i>
                                    <span>Settings</span>
                                </a>
                                <a href="{{ route('help') }}" class="flex items-center px-3 py-3 text-gray-700 hover:bg-blue-50 rounded-lg">
                                    <i class="fas fa-question-circle text-green-500 mr-3"></i>
                                    <span>Help & Support</span>
                                </a> --}}
                                <div class="border-t border-gray-100 mt-2 pt-2">
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="flex items-center w-full px-3 py-3 text-red-600 hover:bg-red-50 rounded-lg">
                                            <i class="fas fa-sign-out-alt mr-3"></i>
                                            <span>Logout</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mobile Navigation -->
        <div class="md:hidden bg-white border-t border-gray-200">
            <div class="flex justify-around py-3">
                <a href="{{ route('dashboard') }}" 
                   class="flex flex-col items-center {{ request()->routeIs('dashboard') ? 'text-blue-600' : 'text-gray-500' }}">
                    <div class="w-12 h-12 rounded-full {{ request()->routeIs('dashboard') ? 'bg-blue-100' : 'bg-gray-100' }} flex items-center justify-center">
                        <i class="fas fa-tachometer-alt {{ request()->routeIs('dashboard') ? 'text-blue-600' : 'text-gray-400' }}"></i>
                    </div>
                    <span class="text-xs mt-1 font-medium">Dashboard</span>
                </a>
                
                @can('view rooms')
                <a href="{{ route('rooms.index') }}" 
                   class="flex flex-col items-center {{ request()->routeIs('rooms.*') ? 'text-green-600' : 'text-gray-500' }}">
                    <div class="w-12 h-12 rounded-full {{ request()->routeIs('rooms.*') ? 'bg-green-100' : 'bg-gray-100' }} flex items-center justify-center">
                        <i class="fas fa-door-open {{ request()->routeIs('rooms.*') ? 'text-green-600' : 'text-gray-400' }}"></i>
                    </div>
                    <span class="text-xs mt-1 font-medium">Rooms</span>
                </a>
                @endcan
                
                @can('create pre-billing')
                <a href="{{ route('pre-billing.dashboard') }}" 
                   class="flex flex-col items-center {{ request()->routeIs('pre-billing.*') ? 'text-indigo-600' : 'text-gray-500' }}">
                    <div class="w-12 h-12 rounded-full {{ request()->routeIs('pre-billing.*') ? 'bg-indigo-100' : 'bg-gray-100' }} flex items-center justify-center">
                        <i class="fas fa-file-invoice-dollar {{ request()->routeIs('pre-billing.*') ? 'text-indigo-600' : 'text-gray-400' }}"></i>
                    </div>
                    <span class="text-xs mt-1 font-medium">Pre-Bill</span>
                </a>
                @endcan
                
                @can('pre-bill tenants')
                <a href="{{ route('tenants.pre-billing') }}" 
                   class="flex flex-col items-center {{ request()->routeIs('tenants.pre-billing') ? 'text-emerald-600' : 'text-gray-500' }}">
                    <div class="w-12 h-12 rounded-full {{ request()->routeIs('tenants.pre-billing') ? 'bg-emerald-100' : 'bg-gray-100' }} flex items-center justify-center">
                        <i class="fas fa-check-square {{ request()->routeIs('tenants.pre-billing') ? 'text-emerald-600' : 'text-gray-400' }}"></i>
                    </div>
                    <span class="text-xs mt-1 font-medium">Mark</span>
                </a>
                @endcan
                
                @can('generate invoices')
                <a href="{{ route('finance.billing') }}" 
                   class="flex flex-col items-center {{ request()->routeIs('finance.billing') ? 'text-rose-600' : 'text-gray-500' }}">
                    <div class="w-12 h-12 rounded-full {{ request()->routeIs('finance.billing') ? 'bg-rose-100' : 'bg-gray-100' }} flex items-center justify-center">
                        <i class="fas fa-file-invoice {{ request()->routeIs('finance.billing') ? 'text-rose-600' : 'text-gray-400' }}"></i>
                    </div>
                    <span class="text-xs mt-1 font-medium">Invoices</span>
                </a>
                @endcan
                
                @can('view tenants')
                <a href="{{ route('tenants.index') }}" 
                   class="flex flex-col items-center {{ request()->routeIs('tenants.*') ? 'text-amber-600' : 'text-gray-500' }}">
                    <div class="w-12 h-12 rounded-full {{ request()->routeIs('tenants.*') ? 'bg-amber-100' : 'bg-gray-100' }} flex items-center justify-center">
                        <i class="fas fa-users {{ request()->routeIs('tenants.*') ? 'text-amber-600' : 'text-gray-400' }}"></i>
                    </div>
                    <span class="text-xs mt-1 font-medium">Tenants</span>
                </a>
                @endcan
                
                <!-- Profile pour mobile -->
                <a href="{{ route('profile') }}" 
                   class="flex flex-col items-center {{ request()->routeIs('profile') ? 'text-gray-900' : 'text-gray-500' }}">
                    <div class="w-12 h-12 rounded-full {{ request()->routeIs('profile') ? 'bg-gray-100' : 'bg-gray-100' }} flex items-center justify-center">
                        <i class="fas fa-user-circle {{ request()->routeIs('profile') ? 'text-gray-900' : 'text-gray-400' }}"></i>
                    </div>
                    <span class="text-xs mt-1 font-medium">Profile</span>
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="py-8 px-4">
        <div class="max-w-7xl mx-auto">
            <!-- Flash Messages -->
            @if (session()->has('message'))
                <div class="mb-6 slide-in">
                    <div class="flex items-center p-5 rounded-2xl bg-gradient-to-r from-green-50 to-emerald-50 border-l-4 border-green-500 shadow-lg">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 rounded-full bg-green-100 flex items-center justify-center">
                                <i class="fas fa-check-circle text-green-600 text-xl"></i>
                            </div>
                        </div>
                        <div class="ml-4 flex-1">
                            <p class="text-lg font-semibold text-green-800">Success!</p>
                            <p class="text-green-700">{{ session('message') }}</p>
                        </div>
                        <button onclick="this.parentElement.remove()" class="text-green-500 hover:text-green-700">
                            <i class="fas fa-times text-xl"></i>
                        </button>
                    </div>
                </div>
            @endif
            
            @if (session()->has('error'))
                <div class="mb-6 slide-in">
                    <div class="flex items-center p-5 rounded-2xl bg-gradient-to-r from-red-50 to-rose-50 border-l-4 border-red-500 shadow-lg">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 rounded-full bg-red-100 flex items-center justify-center">
                                <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                            </div>
                        </div>
                        <div class="ml-4 flex-1">
                            <p class="text-lg font-semibold text-red-800">Error!</p>
                            <p class="text-red-700">{{ session('error') }}</p>
                        </div>
                        <button onclick="this.parentElement.remove()" class="text-red-500 hover:text-red-700">
                            <i class="fas fa-times text-xl"></i>
                        </button>
                    </div>
                </div>
            @endif
            
            @if (session()->has('success'))
                <div class="mb-6 slide-in">
                    <div class="flex items-center p-5 rounded-2xl bg-gradient-to-r from-blue-50 to-indigo-50 border-l-4 border-blue-500 shadow-lg">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center">
                                <i class="fas fa-info-circle text-blue-600 text-xl"></i>
                            </div>
                        </div>
                        <div class="ml-4 flex-1">
                            <p class="text-lg font-semibold text-blue-800">Info</p>
                            <p class="text-blue-700">{{ session('success') }}</p>
                        </div>
                        <button onclick="this.parentElement.remove()" class="text-blue-500 hover:text-blue-700">
                            <i class="fas fa-times text-xl"></i>
                        </button>
                    </div>
                </div>
            @endif

            <!-- Page Content -->
            <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden card-hover">
                <div class="px-8 py-6 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-white">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-800">
                                @if(isset($icon))
                                    <i class="fas fa-{{ $icon }} text-blue-500 mr-3"></i>
                                @elseif(request()->routeIs('dashboard'))
                                    <i class="fas fa-tachometer-alt text-blue-500 mr-3"></i>
                                @elseif(request()->routeIs('rooms.*'))
                                    <i class="fas fa-door-open text-green-500 mr-3"></i>
                                @elseif(request()->routeIs('apartments.*'))
                                    <i class="fas fa-building text-purple-500 mr-3"></i>
                                @elseif(request()->routeIs('tenants.*'))
                                    <i class="fas fa-users text-amber-500 mr-3"></i>
                                @elseif(request()->routeIs('pre-billing.*'))
                                    <i class="fas fa-file-invoice-dollar text-indigo-500 mr-3"></i>
                                @elseif(request()->routeIs('tenants.pre-billing'))
                                    <i class="fas fa-check-square text-emerald-500 mr-3"></i>
                                @elseif(request()->routeIs('finance.billing'))
                                    <i class="fas fa-file-invoice text-rose-500 mr-3"></i>
                                @else
                                    <i class="fas fa-chart-bar text-blue-500 mr-3"></i>
                                @endif
                                {{ $pageTitle ?? 'Dashboard' }}
                            </h2>
                            <p class="text-gray-600 mt-1">{{ $pageSubtitle ?? 'Overview and management' }}</p>
                        </div>
                        <div class="flex space-x-2">
                            <!-- Boutons conditionnels basés sur la page actuelle -->
                            @if(request()->routeIs('dashboard'))
                                <div class="flex space-x-2">
                                    <span class="px-3 py-1 bg-blue-100 text-blue-600 rounded-full text-sm font-medium">
                                        <i class="fas fa-sync-alt mr-1"></i> Real-time
                                    </span>
                                    <button onclick="location.reload()" class="px-4 py-2 bg-gray-100 text-gray-600 rounded-lg hover:bg-gray-200">
                                        <i class="fas fa-redo mr-2"></i>Refresh
                                    </button>
                                </div>
                            @elseif(request()->routeIs('tenants.pre-billing'))
                                <div class="flex space-x-2">
                                    <button onclick="window.dispatchEvent(new CustomEvent('refreshPreBilling'))" 
                                            class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700">
                                        <i class="fas fa-redo mr-2"></i>Refresh
                                    </button>
                                    <button class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700" 
                                            onclick="window.dispatchEvent(new CustomEvent('markAllPreBilling'))">
                                        <i class="fas fa-check-double mr-2"></i>Mark All
                                    </button>
                                </div>
                            @elseif(request()->routeIs('finance.billing'))
                                <div class="flex space-x-2">
                                    <button onclick="window.dispatchEvent(new CustomEvent('refreshBilling'))" 
                                            class="px-4 py-2 bg-rose-600 text-white rounded-lg hover:bg-rose-700">
                                        <i class="fas fa-redo mr-2"></i>Refresh
                                    </button>
                                    <button class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700"
                                            onclick="window.dispatchEvent(new CustomEvent('generateAllInvoices'))">
                                        <i class="fas fa-file-export mr-2"></i>Generate All
                                    </button>
                                </div>
                            @elseif(request()->routeIs('pre-billing.*'))
                                <button onclick="window.dispatchEvent(new CustomEvent('refreshDashboard'))" 
                                        class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                                    <i class="fas fa-redo mr-2"></i>Refresh
                                </button>
                            @endif
                            
                            @if(!request()->routeIs('dashboard'))
                            <button class="px-4 py-2 bg-gray-100 text-gray-600 rounded-lg hover:bg-gray-200">
                                <i class="fas fa-download mr-2"></i>Export
                            </button>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="p-8">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="mt-12 py-6 bg-gradient-to-r from-gray-800 to-gray-900 text-white">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="mb-4 md:mb-0">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-blue-400 to-purple-500 flex items-center justify-center">
                            <i class="fas fa-home"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold">CJS Accommodation</h3>
                            <p class="text-gray-400 text-sm">Professional Accommodation Management System</p>
                        </div>
                    </div>
                </div>
                <div class="text-center md:text-right">
                    <p class="text-gray-400">
                        <i class="fas fa-code text-blue-400"></i>
                        Powered by L.B
                    </p>
                    <p class="text-sm text-gray-500 mt-1">
                        &copy; {{ date('Y') }} CJS Accommodation. All rights reserved.
                        <span class="block mt-1">v1.0.0</span>
                    </p>
                </div>
            </div>
        </div>
    </footer>

    @livewireScripts
    
    <script>
        // Update date in real-time
        function updateDateTime() {
            const now = new Date();
            const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            document.getElementById('current-date').textContent = now.toLocaleDateString('en-US', options);
        }
        
        // Update every minute
        updateDateTime();
        setInterval(updateDateTime, 60000);
        
        // Add scroll effect to navbar
        window.addEventListener('scroll', function() {
            const nav = document.querySelector('.fixed-nav');
            if (window.scrollY > 10) {
                nav.classList.add('nav-scrolled');
            } else {
                nav.classList.remove('nav-scrolled');
            }
        });
        
        // Add hover effects to cards
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.card-hover');
            cards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-5px)';
                });
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });
            
            // Close dropdown when clicking outside
            document.addEventListener('click', function(event) {
                const dropdowns = document.querySelectorAll('.group');
                dropdowns.forEach(dropdown => {
                    if (!dropdown.contains(event.target)) {
                        const menu = dropdown.querySelector('.absolute');
                        if (menu) {
                            menu.classList.add('opacity-0', 'invisible');
                            menu.classList.remove('opacity-100', 'visible');
                        }
                    }
                });
            });
            
            // Initialize charts if they exist
            if (typeof Chart !== 'undefined') {
                initializeCharts();
            }
        });
        
        // Function to initialize charts
        function initializeCharts() {
            // Room Status Chart
            const roomStatusCtx = document.getElementById('roomStatusChart');
            if (roomStatusCtx) {
                const roomStatusData = @json(isset($roomStatusData) ? $roomStatusData : []);
                if (roomStatusData.labels) {
                    new Chart(roomStatusCtx, {
                        type: 'doughnut',
                        data: roomStatusData,
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    position: 'bottom',
                                }
                            }
                        }
                    });
                }
            }
            
            // Revenue Trend Chart
            const revenueTrendCtx = document.getElementById('revenueTrendChart');
            if (revenueTrendCtx) {
                const revenueTrendData = @json(isset($revenueTrendData) ? $revenueTrendData : []);
                if (revenueTrendData.labels) {
                    new Chart(revenueTrendCtx, {
                        type: 'line',
                        data: revenueTrendData,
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
                            }
                        }
                    });
                }
            }
        }
        
        // Auto-refresh dashboard every 60 seconds
        if (window.location.pathname === '/dashboard') {
            setInterval(() => {
                Livewire.dispatch('refreshDashboard');
            }, 60000);
        }
        
        // Listen for Livewire events
        document.addEventListener('livewire:init', () => {
            Livewire.on('refreshCharts', () => {
                setTimeout(initializeCharts, 100);
            });
            
            Livewire.on('showNotification', (data) => {
                showNotification(data.type, data.message);
            });
            
            // New events for billing pages
            Livewire.on('preBillingMarked', (data) => {
                showNotification('success', data.message || 'Tenant marked for pre-billing');
                // Refresh any notification counts
                setTimeout(() => {
                    Livewire.dispatch('refresh');
                }, 1000);
            });
            
            Livewire.on('invoiceGenerated', (data) => {
                showNotification('success', data.message || 'Invoice generated successfully');
                setTimeout(() => {
                    Livewire.dispatch('refresh');
                }, 1000);
            });
            
            // Listen for custom events from action buttons
            document.addEventListener('refreshPreBilling', () => {
                if (Livewire.find('tenant-pre-billing')) {
                    Livewire.find('tenant-pre-billing').refresh();
                }
            });
            
            document.addEventListener('refreshBilling', () => {
                if (Livewire.find('finance-billing')) {
                    Livewire.find('finance-billing').refresh();
                }
            });
        });
        
        // Function to show notification
        function showNotification(type, message) {
            const notification = document.createElement('div');
            notification.className = `fixed top-20 right-4 z-50 px-6 py-4 rounded-xl shadow-xl border-l-4 ${getNotificationClass(type)}`;
            notification.innerHTML = `
                <div class="flex items-center">
                    <i class="fas ${getNotificationIcon(type)} text-xl mr-3"></i>
                    <div>
                        <p class="font-semibold">${getNotificationTitle(type)}</p>
                        <p class="text-sm opacity-90">${message}</p>
                    </div>
                    <button onclick="this.parentElement.parentElement.remove()" class="ml-4 text-gray-500 hover:text-gray-700">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            `;
            
            document.body.appendChild(notification);
            
            // Remove after 5 seconds
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.style.opacity = '0';
                    notification.style.transform = 'translateX(100%)';
                    setTimeout(() => {
                        if (notification.parentNode) {
                            notification.parentNode.removeChild(notification);
                        }
                    }, 300);
                }
            }, 5000);
        }
        
        function getNotificationClass(type) {
            switch(type) {
                case 'success': return 'bg-green-50 border-green-500 text-green-800';
                case 'error': return 'bg-red-50 border-red-500 text-red-800';
                case 'warning': return 'bg-yellow-50 border-yellow-500 text-yellow-800';
                case 'info': return 'bg-blue-50 border-blue-500 text-blue-800';
                default: return 'bg-gray-50 border-gray-500 text-gray-800';
            }
        }
        
        function getNotificationIcon(type) {
            switch(type) {
                case 'success': return 'fa-check-circle';
                case 'error': return 'fa-exclamation-triangle';
                case 'warning': return 'fa-exclamation-circle';
                case 'info': return 'fa-info-circle';
                default: return 'fa-bell';
            }
        }
        
        function getNotificationTitle(type) {
            switch(type) {
                case 'success': return 'Success';
                case 'error': return 'Error';
                case 'warning': return 'Warning';
                case 'info': return 'Information';
                default: return 'Notification';
            }
        }
    </script>
</body>
</html>