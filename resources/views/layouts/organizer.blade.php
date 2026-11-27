<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Organizer Portal — ' . \App\Models\Setting::get('brand_name', 'EventHub'))</title>

    <!-- Dynamic Browser Favicon -->
    @if(\App\Models\Setting::get('site_favicon') && file_exists(public_path(\App\Models\Setting::get('site_favicon'))))
        <link rel="icon" href="{{ asset(\App\Models\Setting::get('site_favicon')) }}">
    @else
        <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%236342e8'><rect x='3' y='4' width='18' height='18' rx='4' fill='%236342e8'/><polygon points='12 9 13.09 11.5 15.5 11.8 13.7 13.4 14.2 15.8 12 14.5 9.8 15.8 10.3 13.4 8.5 11.8 10.91 11.5 12 9' fill='white'/></svg>">
    @endif

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        h1, h2, h3, .font-display { font-family: 'Outfit', sans-serif; }
    </style>
    @stack('styles')
</head>
<body class="h-full flex flex-col md:flex-row antialiased selection:bg-[#6342e8] selection:text-white">

    <!-- Organizer Sidebar Navigation -->
    <aside class="w-full md:w-64 bg-white border-r border-slate-200/90 flex flex-col shrink-0 z-20">
        <div class="h-20 flex items-center px-6 border-b border-slate-100">
            <a href="{{ route('home') }}" class="flex items-center space-x-3 group">
                @if(\App\Models\Setting::get('site_logo') && file_exists(public_path(\App\Models\Setting::get('site_logo'))))
                    <img src="{{ asset(\App\Models\Setting::get('site_logo')) }}" 
                         alt="{{ \App\Models\Setting::get('brand_name', 'EventHub') }}" 
                         class="h-9 max-w-[120px] object-contain">
                @else
                    <div class="w-9 h-9 rounded-xl bg-[#6342e8] flex items-center justify-center text-white shadow-md shadow-[#6342e8]/20 group-hover:scale-105 transition">
                        <svg class="w-4 h-4 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="18" rx="3" ry="3"></rect>
                            <line x1="16" y1="2" x2="16" y2="6"></line>
                            <line x1="8" y1="2" x2="8" y2="6"></line>
                            <line x1="3" y1="10" x2="21" y2="10"></line>
                            <polygon points="12 13 13.09 14.85 15.2 15.1 13.6 16.5 14.05 18.5 12 17.3 9.95 18.5 10.4 16.5 8.8 15.1 10.91 14.85 12 13" fill="white" stroke="none"></polygon>
                        </svg>
                    </div>
                @endif
                <div>
                    <span class="text-xl font-black text-slate-900 font-display">{{ \App\Models\Setting::get('brand_name', 'EventHub') }}</span>
                    <span class="text-[9px] font-bold uppercase tracking-wider text-purple-600 block -mt-1">Organizer Hub</span>
                </div>
            </a>
        </div>

        <div class="flex-1 overflow-y-auto px-4 py-6 space-y-1.5 text-xs">
            <div class="px-3 pb-2 text-[10px] font-black uppercase tracking-wider text-slate-400">Management</div>

            <a href="{{ route('organizer.dashboard') }}" 
               class="flex items-center space-x-3 px-3.5 py-2.5 rounded-2xl font-bold transition {{ request()->routeIs('organizer.dashboard') ? 'bg-[#f4f0ff] text-[#6342e8]' : 'text-slate-600 hover:bg-slate-50' }}">
                <i class="fa-solid fa-chart-pie w-4 text-center"></i>
                <span>Sales & Overview</span>
            </a>

            <a href="{{ route('organizer.events.index') }}" 
               class="flex items-center space-x-3 px-3.5 py-2.5 rounded-2xl font-bold transition {{ request()->routeIs('organizer.events.*') ? 'bg-[#f4f0ff] text-[#6342e8]' : 'text-slate-600 hover:bg-slate-50' }}">
                <i class="fa-solid fa-calendar-days w-4 text-center"></i>
                <span>My Events</span>
            </a>

            <a href="{{ route('organizer.events.create') }}" 
               class="flex items-center space-x-3 px-3.5 py-2.5 rounded-2xl font-bold transition {{ request()->routeIs('organizer.events.create') ? 'bg-[#f4f0ff] text-[#6342e8]' : 'text-slate-600 hover:bg-slate-50' }}">
                <i class="fa-solid fa-plus-circle w-4 text-center text-emerald-600"></i>
                <span>Host New Event</span>
            </a>

            <a href="{{ route('admin.bookings.scanner') }}" 
               class="flex items-center space-x-3 px-3.5 py-2.5 rounded-2xl font-bold transition text-slate-600 hover:bg-slate-50">
                <i class="fa-solid fa-qrcode w-4 text-center text-[#6342e8]"></i>
                <span>Gate QR Scanner</span>
            </a>

            <div class="pt-6 px-3 pb-2 text-[10px] font-black uppercase tracking-wider text-slate-400">Finance & Portal</div>

            <a href="{{ route('organizer.payouts.index') }}" 
               class="flex items-center space-x-3 px-3.5 py-2.5 rounded-2xl font-bold transition {{ request()->routeIs('organizer.payouts.*') ? 'bg-[#f4f0ff] text-[#6342e8]' : 'text-slate-600 hover:bg-slate-50' }}">
                <i class="fa-solid fa-wallet w-4 text-center text-emerald-600"></i>
                <span>Payouts & Earnings (₹)</span>
            </a>

            <a href="{{ route('home') }}" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-2xl font-bold transition text-slate-500 hover:bg-slate-100">
                <i class="fa-solid fa-arrow-up-right-from-square w-4 text-center"></i>
                <span>Public Marketplace</span>
            </a>
        </div>

        <div class="p-4 border-t border-slate-100 bg-slate-50/50">
            <div class="flex items-center justify-between p-2 rounded-2xl bg-white border border-slate-200 text-xs">
                <div class="truncate mr-2">
                    <p class="font-bold text-slate-900 truncate">{{ auth()->user()->name }}</p>
                    <p class="text-[10px] text-purple-600 font-semibold">Verified Creator</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-rose-500 hover:text-rose-700 p-1">
                        <i class="fa-solid fa-power-off"></i>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0 overflow-y-auto">
        <header class="h-20 bg-white border-b border-slate-200/80 px-6 sm:px-8 flex items-center justify-between sticky top-0 z-10">
            <h2 class="text-xl font-bold text-slate-900 font-display">@yield('page-title', 'Organizer Portal')</h2>
            <div class="flex items-center space-x-3">
                <a href="{{ route('organizer.events.create') }}" class="px-4 py-2 bg-[#6342e8] hover:bg-[#5534dc] text-white rounded-full text-xs font-bold shadow-xs transition">
                    <i class="fa-solid fa-plus mr-1"></i> New Event
                </a>
            </div>
        </header>

        <main class="p-6 sm:p-8 flex-1">
            <x-alert />
            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>
