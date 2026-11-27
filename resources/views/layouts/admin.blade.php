<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Portal') — {{ \App\Models\Setting::get('brand_name', 'EventHub') }}</title>

    <!-- Dynamic Browser Favicon -->
    @if(\App\Models\Setting::get('site_favicon') && file_exists(public_path(\App\Models\Setting::get('site_favicon'))))
        <link rel="icon" href="{{ asset(\App\Models\Setting::get('site_favicon')) }}">
    @else
        <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%236342e8'><rect x='3' y='4' width='18' height='18' rx='4' fill='%236342e8'/><polygon points='12 9 13.09 11.5 15.5 11.8 13.7 13.4 14.2 15.8 12 14.5 9.8 15.8 10.3 13.4 8.5 11.8 10.91 11.5 12 9' fill='white'/></svg>">
    @endif

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        [x-cloak] { display: none !important; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        h1, h2, h3, .font-display { font-family: 'Outfit', sans-serif; }
    </style>
    @stack('styles')
</head>
<body x-data="{ sidebarOpen: false }" class="h-full flex overflow-hidden bg-slate-50/80 text-slate-800 antialiased">

    <!-- Mobile Sidebar Backdrop -->
    <div x-show="sidebarOpen" 
         @click="sidebarOpen = false" 
         x-transition:enter="transition-opacity ease-linear duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-linear duration-300"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-40 bg-slate-900/40 backdrop-blur-sm md:hidden"></div>

    <!-- Crisp Light Sidebar Navigation (Linear / Stripe Light Style) -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" 
           class="fixed inset-y-0 left-0 z-50 w-64 bg-white border-r border-slate-200/90 text-slate-700 flex flex-col transition-transform duration-300 ease-in-out md:static md:translate-x-0 shrink-0 shadow-sm">
        
        <!-- Brand Header in Light Theme -->
        <div class="h-20 flex items-center justify-between px-6 border-b border-slate-100">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 group">
                @if(\App\Models\Setting::get('site_logo') && file_exists(public_path(\App\Models\Setting::get('site_logo'))))
                    <img src="{{ asset(\App\Models\Setting::get('site_logo')) }}" 
                         alt="{{ \App\Models\Setting::get('brand_name', 'EventHub') }}" 
                         class="h-9 max-w-[120px] object-contain">
                @else
                    <div class="w-10 h-10 rounded-2xl bg-[#6342e8] flex items-center justify-center text-white shadow-md shadow-[#6342e8]/20 group-hover:scale-105 transition transform">
                        <i class="fa-solid fa-shield-halved text-base"></i>
                    </div>
                @endif
                <div>
                    <span class="text-xl font-black text-slate-900 tracking-tight font-display">{{ \App\Models\Setting::get('brand_name', 'EventHub') }}</span>
                    <span class="block text-[10px] text-[#6342e8] uppercase tracking-widest font-black">Admin Panel</span>
                </div>
            </a>
            <button @click="sidebarOpen = false" class="md:hidden text-slate-400 hover:text-slate-700">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <!-- Navigation Menu -->
        <div class="flex-1 overflow-y-auto px-4 py-6 space-y-1.5">
            <div class="px-3 pb-2 text-[10px] font-black uppercase tracking-wider text-slate-400">Core Control</div>

            <a href="{{ route('admin.dashboard') }}" 
               class="flex items-center space-x-3 px-3.5 py-2.5 rounded-2xl text-sm font-bold transition duration-150 {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-50 text-indigo-700 shadow-xs border border-indigo-100' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                <div class="w-7 h-7 rounded-lg flex items-center justify-center {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-600 text-white shadow-xs' : 'bg-slate-100 text-slate-500' }}">
                    <i class="fa-solid fa-chart-pie text-xs"></i>
                </div>
                <span>KPI Dashboard</span>
            </a>

            <a href="{{ route('admin.events.index') }}" 
               class="flex items-center space-x-3 px-3.5 py-2.5 rounded-2xl text-sm font-bold transition duration-150 {{ request()->routeIs('admin.events.*') ? 'bg-indigo-50 text-indigo-700 shadow-xs border border-indigo-100' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                <div class="w-7 h-7 rounded-lg flex items-center justify-center {{ request()->routeIs('admin.events.*') ? 'bg-indigo-600 text-white shadow-xs' : 'bg-slate-100 text-slate-500' }}">
                    <i class="fa-solid fa-calendar-days text-xs"></i>
                </div>
                <span>Events Manager</span>
            </a>

            <a href="{{ route('admin.bookings.index') }}" 
               class="flex items-center space-x-3 px-3.5 py-2.5 rounded-2xl text-sm font-bold transition duration-150 {{ request()->routeIs('admin.bookings.*') ? 'bg-indigo-50 text-indigo-700 shadow-xs border border-indigo-100' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                <div class="w-7 h-7 rounded-lg flex items-center justify-center {{ request()->routeIs('admin.bookings.*') ? 'bg-indigo-600 text-white shadow-xs' : 'bg-slate-100 text-slate-500' }}">
                    <i class="fa-solid fa-ticket-simple text-xs"></i>
                </div>
                <span>Attendees & Passes</span>
            </a>

            <a href="{{ route('admin.categories.index') }}" 
               class="flex items-center space-x-3 px-3.5 py-2.5 rounded-2xl text-sm font-bold transition duration-150 {{ request()->routeIs('admin.categories.*') ? 'bg-indigo-50 text-indigo-700 shadow-xs border border-indigo-100' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                <div class="w-7 h-7 rounded-lg flex items-center justify-center {{ request()->routeIs('admin.categories.*') ? 'bg-indigo-600 text-white shadow-xs' : 'bg-slate-100 text-slate-500' }}">
                    <i class="fa-solid fa-layer-group text-xs"></i>
                </div>
                <span>Categories</span>
            </a>

            <a href="{{ route('admin.bookings.scanner') }}" 
               class="flex items-center space-x-3 px-3.5 py-2.5 rounded-2xl text-sm font-bold transition duration-150 {{ request()->routeIs('admin.bookings.scanner') ? 'bg-indigo-50 text-indigo-700 shadow-xs border border-indigo-100' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                <div class="w-7 h-7 rounded-lg flex items-center justify-center {{ request()->routeIs('admin.bookings.scanner') ? 'bg-[#6342e8] text-white shadow-xs' : 'bg-slate-100 text-slate-500' }}">
                    <i class="fa-solid fa-qrcode text-xs"></i>
                </div>
                <span>Gate QR Scanner</span>
            </a>

            <a href="{{ route('admin.coupons.index') }}" 
               class="flex items-center space-x-3 px-3.5 py-2.5 rounded-2xl text-sm font-bold transition duration-150 {{ request()->routeIs('admin.coupons.*') ? 'bg-indigo-50 text-indigo-700 shadow-xs border border-indigo-100' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                <div class="w-7 h-7 rounded-lg flex items-center justify-center {{ request()->routeIs('admin.coupons.*') ? 'bg-[#6342e8] text-white shadow-xs' : 'bg-slate-100 text-slate-500' }}">
                    <i class="fa-solid fa-tag text-xs"></i>
                </div>
                <span>Promo Codes (₹)</span>
            </a>

            <a href="{{ route('admin.payouts.index') }}" 
               class="flex items-center space-x-3 px-3.5 py-2.5 rounded-2xl text-sm font-bold transition duration-150 {{ request()->routeIs('admin.payouts.*') ? 'bg-indigo-50 text-indigo-700 shadow-xs border border-indigo-100' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                <div class="w-7 h-7 rounded-lg flex items-center justify-center {{ request()->routeIs('admin.payouts.*') ? 'bg-[#6342e8] text-white shadow-xs' : 'bg-slate-100 text-slate-500' }}">
                    <i class="fa-solid fa-wallet text-xs"></i>
                </div>
                <span>Organizer Payouts</span>
            </a>

            <a href="{{ route('admin.settings.index') }}" 
               class="flex items-center space-x-3 px-3.5 py-2.5 rounded-2xl text-sm font-bold transition duration-150 {{ request()->routeIs('admin.settings.*') ? 'bg-indigo-50 text-indigo-700 shadow-xs border border-indigo-100' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                <div class="w-7 h-7 rounded-lg flex items-center justify-center {{ request()->routeIs('admin.settings.*') ? 'bg-indigo-600 text-white shadow-xs' : 'bg-slate-100 text-slate-500' }}">
                    <i class="fa-solid fa-sliders text-xs"></i>
                </div>
                <span>Site Settings & UI</span>
            </a>

            <div class="pt-6 px-3 pb-2 text-[10px] font-black uppercase tracking-wider text-slate-400">Shortcuts</div>

            <a href="{{ route('admin.events.create') }}" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-2xl text-sm font-bold text-emerald-700 bg-emerald-50/70 hover:bg-emerald-100/70 border border-emerald-100 transition">
                <i class="fa-solid fa-plus-circle text-emerald-600 w-5 text-center"></i>
                <span>Create New Event</span>
            </a>

            <a href="{{ route('home') }}" target="_blank" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-2xl text-sm font-bold text-slate-600 hover:bg-slate-100 transition">
                <i class="fa-solid fa-arrow-up-right-from-square text-slate-400 w-5 text-center"></i>
                <span>View Public Site</span>
            </a>
        </div>

        <!-- Light Theme Admin Profile Pill -->
        <div class="p-4 border-t border-slate-100 bg-slate-50/50">
            <div class="flex items-center justify-between p-2.5 rounded-2xl bg-white border border-slate-200/80 shadow-xs">
                <div class="flex items-center space-x-3 min-w-0">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-indigo-600 to-violet-600 text-white font-bold flex items-center justify-center shrink-0 shadow-xs">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="truncate">
                        <p class="text-xs font-bold text-slate-900 truncate">{{ auth()->user()->name }}</p>
                        <p class="text-[10px] text-emerald-600 font-semibold truncate flex items-center">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5 animate-pulse"></span>
                            Administrator
                        </p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" title="Logout" class="text-slate-400 hover:text-rose-600 p-1.5 rounded-lg hover:bg-rose-50 transition">
                        <i class="fa-solid fa-power-off text-xs"></i>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main Content Area in Light Theme -->
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
        <!-- Topbar (Pure Light) -->
        <header class="h-20 bg-white/90 backdrop-blur-md border-b border-slate-200/90 px-4 sm:px-8 flex items-center justify-between shrink-0 shadow-xs">
            <div class="flex items-center space-x-3">
                <button @click="sidebarOpen = true" class="md:hidden p-2 text-slate-600 hover:text-slate-900 rounded-xl hover:bg-slate-100">
                    <i class="fa-solid fa-bars text-lg"></i>
                </button>
                <div>
                    <h1 class="text-xl font-black text-slate-900 tracking-tight font-display">@yield('page_title', 'Control Center')</h1>
                    <span class="text-xs text-slate-400 hidden sm:inline-block">{{ \App\Models\Setting::get('brand_name', 'EventHub') }} Live Management Suite &bull; Currency: INR (₹)</span>
                </div>
            </div>

            <div class="flex items-center space-x-3">
                <a href="{{ route('admin.events.create') }}" class="inline-flex items-center space-x-2 px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-xl shadow-md shadow-indigo-500/20 hover:shadow-lg transition">
                    <i class="fa-solid fa-plus"></i>
                    <span>Create Event</span>
                </a>
            </div>
        </header>

        <!-- Main Body Scrollable -->
        <main class="flex-1 overflow-y-auto p-4 sm:p-8 bg-slate-50/70">
            <div class="max-w-7xl mx-auto">
                <x-alert />
                @yield('content')
            </div>
        </main>
    </div>

    @stack('scripts')
</body>
</html>
