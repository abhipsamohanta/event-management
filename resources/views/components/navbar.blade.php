<nav x-data="{ mobileOpen: false, eventsDropdown: false, searchOpen: false }" 
     class="sticky top-0 z-50 bg-white/95 backdrop-blur-md border-b border-slate-100 transition-all duration-300">
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">
            
            <!-- Brand Logo (Custom Uploaded Image or Default Vector Calendar Star) -->
            <div class="flex items-center space-x-3">
                <a href="{{ route('home') }}" class="flex items-center space-x-3 group">
                    @if(\App\Models\Setting::get('site_logo') && file_exists(public_path(\App\Models\Setting::get('site_logo'))))
                        <img src="{{ asset(\App\Models\Setting::get('site_logo')) }}" 
                             alt="{{ \App\Models\Setting::get('brand_name', 'EventHub') }}" 
                             class="h-10 max-w-[160px] object-contain group-hover:scale-105 transition duration-300">
                    @else
                        <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-[#6342e8] to-[#7952f5] flex items-center justify-center text-white shadow-md shadow-[#6342e8]/25 group-hover:scale-105 transition duration-300">
                            <svg class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="4" width="18" height="18" rx="3" ry="3"></rect>
                                <line x1="16" y1="2" x2="16" y2="6"></line>
                                <line x1="8" y1="2" x2="8" y2="6"></line>
                                <line x1="3" y1="10" x2="21" y2="10"></line>
                                <polygon points="12 13 13.09 14.85 15.2 15.1 13.6 16.5 14.05 18.5 12 17.3 9.95 18.5 10.4 16.5 8.8 15.1 10.91 14.85 12 13" fill="white" stroke="none"></polygon>
                            </svg>
                        </div>
                    @endif
                    <div class="flex flex-col">
                        <span class="text-2xl font-black tracking-tight text-slate-900 font-display">
                            {{ \App\Models\Setting::get('brand_name', 'EventHub') }}
                        </span>
                        <span class="text-[10px] text-slate-400 font-bold -mt-1 tracking-wider">
                            {{ \App\Models\Setting::get('brand_slogan', 'Plan • Book • Enjoy') }}
                        </span>
                    </div>
                </a>
            </div>

            <!-- Desktop Navigation Links with Active Route Highlighting -->
            <div class="hidden md:flex items-center space-x-8">
                <!-- Home Link -->
                <a href="{{ route('home') }}" 
                   class="relative py-2 text-sm font-bold transition duration-200 {{ request()->routeIs('home') ? 'text-[#6342e8]' : 'text-slate-600 hover:text-slate-900' }}">
                    <span>Home</span>
                    @if(request()->routeIs('home'))
                        <span class="absolute bottom-0 left-0 w-full h-[2.5px] bg-[#6342e8] rounded-full"></span>
                    @endif
                </a>

                <!-- Events with Dropdown -->
                <div class="relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                    <a href="{{ route('events.index') }}" 
                       class="relative py-2 inline-flex items-center space-x-1.5 text-sm font-semibold transition duration-200 {{ request()->routeIs('events.*') ? 'text-[#6342e8] font-bold' : 'text-slate-600 hover:text-slate-900' }}">
                        <span>Events</span>
                        <i class="fa-solid fa-chevron-down text-[10px] text-slate-400"></i>
                        @if(request()->routeIs('events.*'))
                            <span class="absolute bottom-0 left-0 w-full h-[2.5px] bg-[#6342e8] rounded-full"></span>
                        @endif
                    </a>

                    <div x-show="open" 
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 translate-y-1"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-100"
                         x-transition:leave-start="opacity-100 translate-y-0"
                         x-transition:leave-end="opacity-0 translate-y-1"
                         class="absolute left-0 mt-1 w-52 bg-white rounded-2xl shadow-xl border border-slate-100 py-2 z-50">
                        <a href="{{ route('events.index') }}" class="block px-4 py-2 text-xs font-bold text-slate-800 hover:bg-brand-50 hover:text-[#6342e8]">
                            All Events
                        </a>
                        <a href="{{ route('events.index', ['category' => 'concert']) }}" class="block px-4 py-2 text-xs font-medium text-slate-600 hover:bg-brand-50 hover:text-[#6342e8]">
                            Concerts
                        </a>
                        <a href="{{ route('events.index', ['category' => 'conference']) }}" class="block px-4 py-2 text-xs font-medium text-slate-600 hover:bg-brand-50 hover:text-[#6342e8]">
                            Conferences
                        </a>
                        <a href="{{ route('events.index', ['category' => 'festival']) }}" class="block px-4 py-2 text-xs font-medium text-slate-600 hover:bg-brand-50 hover:text-[#6342e8]">
                            Festivals
                        </a>
                        <a href="{{ route('events.index', ['category' => 'workshop']) }}" class="block px-4 py-2 text-xs font-medium text-slate-600 hover:bg-brand-50 hover:text-[#6342e8]">
                            Workshops
                        </a>
                    </div>
                </div>

                <!-- About -->
                <a href="{{ route('about') }}" 
                   class="relative py-2 text-sm font-semibold transition duration-200 {{ request()->routeIs('about') ? 'text-[#6342e8] font-bold' : 'text-slate-600 hover:text-slate-900' }}">
                    <span>About</span>
                    @if(request()->routeIs('about'))
                        <span class="absolute bottom-0 left-0 w-full h-[2.5px] bg-[#6342e8] rounded-full"></span>
                    @endif
                </a>

                <!-- Features -->
                <a href="{{ route('features') }}" 
                   class="relative py-2 text-sm font-semibold transition duration-200 {{ request()->routeIs('features') ? 'text-[#6342e8] font-bold' : 'text-slate-600 hover:text-slate-900' }}">
                    <span>Features</span>
                    @if(request()->routeIs('features'))
                        <span class="absolute bottom-0 left-0 w-full h-[2.5px] bg-[#6342e8] rounded-full"></span>
                    @endif
                </a>

                <!-- Contact -->
                <a href="{{ route('contact') }}" 
                   class="relative py-2 text-sm font-semibold transition duration-200 {{ request()->routeIs('contact*') ? 'text-[#6342e8] font-bold' : 'text-slate-600 hover:text-slate-900' }}">
                    <span>Contact</span>
                    @if(request()->routeIs('contact*'))
                        <span class="absolute bottom-0 left-0 w-full h-[2.5px] bg-[#6342e8] rounded-full"></span>
                    @endif
                </a>
            </div>

            <!-- Right Side CTA / Auth (Search Icon, Login Pill, Register Solid Purple Pill) -->
            <div class="hidden md:flex items-center space-x-4">
                <!-- Search Icon -->
                <a href="{{ route('events.index') }}" 
                   title="Search Events"
                   class="w-9 h-9 rounded-full flex items-center justify-center text-slate-600 hover:text-[#6342e8] hover:bg-slate-50 transition">
                    <i class="fa-solid fa-magnifying-glass text-sm"></i>
                </a>

                @auth
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" 
                           class="inline-flex items-center space-x-1.5 px-3.5 py-2 text-xs font-bold rounded-full bg-brand-50 text-[#6342e8] hover:bg-brand-100 transition duration-200">
                            <i class="fa-solid fa-shield-halved text-xs"></i>
                            <span>Admin</span>
                        </a>
                    @elseif (auth()->user()->isOrganizer())
                        <a href="{{ route('organizer.dashboard') }}" 
                           class="inline-flex items-center space-x-1.5 px-3.5 py-2 text-xs font-bold rounded-full bg-purple-50 text-purple-700 hover:bg-purple-100 transition duration-200">
                            <i class="fa-solid fa-store text-xs"></i>
                            <span>Organizer</span>
                        </a>
                    @endif

                    <a href="{{ route('user.bookings') }}" 
                       class="px-4 py-2 text-xs font-bold rounded-full text-slate-700 hover:text-[#6342e8] hover:bg-slate-50 transition">
                        My Passes (₹)
                    </a>

                    <!-- User Profile Dropdown -->
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" 
                                class="flex items-center space-x-2 p-1 pl-2 pr-3 bg-white rounded-full border border-slate-200 shadow-xs hover:border-[#6342e8] transition focus:outline-none">
                            <div class="w-7 h-7 rounded-full bg-[#6342e8] text-white font-bold text-xs flex items-center justify-center">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                            <span class="text-xs font-bold text-slate-800 max-w-[90px] truncate">{{ auth()->user()->name }}</span>
                            <i class="fa-solid fa-chevron-down text-[9px] text-slate-400"></i>
                        </button>

                        <div x-show="open" 
                             @click.outside="open = false" 
                             x-transition 
                             class="absolute right-0 mt-2 w-56 bg-white rounded-2xl shadow-xl border border-slate-100 py-2 z-50">
                            <div class="px-4 py-2 border-b border-slate-100 mb-1">
                                <p class="text-xs font-bold text-slate-900 truncate">{{ auth()->user()->name }}</p>
                                <p class="text-[11px] text-slate-400 truncate">{{ auth()->user()->email }}</p>
                            </div>
                            <a href="{{ route('user.bookings') }}" class="block px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 hover:text-[#6342e8]">
                                My Bookings
                            </a>
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-xs font-semibold text-[#6342e8] hover:bg-brand-50">
                                    Admin Dashboard
                                </a>
                                <a href="{{ route('admin.settings.index') }}" class="block px-4 py-2 text-xs font-semibold text-[#6342e8] hover:bg-brand-50">
                                    Site Settings & Content
                                </a>
                            @endif
                            @if(auth()->user()->isOrganizer())
                                <a href="{{ route('organizer.dashboard') }}" class="block px-4 py-2 text-xs font-semibold text-purple-700 hover:bg-purple-50">
                                    Organizer Portal
                                </a>
                            @endif
                            <form method="POST" action="{{ route('logout') }}" class="border-t border-slate-100 mt-1 pt-1">
                                <csrf />
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-xs font-semibold text-rose-600 hover:bg-rose-50">
                                    Log Out
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <!-- Login Pill Button -->
                    <a href="{{ route('login') }}" 
                       class="px-5 py-2 text-xs font-bold text-slate-700 bg-white hover:bg-slate-50 border border-slate-200/90 rounded-full transition duration-200">
                        Login
                    </a>

                    <!-- Register Solid Purple Pill Button -->
                    <a href="{{ route('register') }}" 
                       class="px-6 py-2 text-xs font-bold text-white bg-[#6342e8] hover:bg-[#5534dc] rounded-full shadow-md shadow-[#6342e8]/20 transition transform hover:-translate-y-0.5 duration-200">
                        Register
                    </a>
                @endauth
            </div>

            <!-- Mobile Menu Toggle Button -->
            <div class="md:hidden flex items-center">
                <button @click="mobileOpen = !mobileOpen" class="p-2 text-slate-600 hover:text-slate-900 rounded-xl bg-slate-100 focus:outline-none">
                    <i class="fa-solid text-base" :class="mobileOpen ? 'fa-xmark' : 'fa-bars'"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Drawer -->
    <div x-show="mobileOpen" 
         x-transition 
         class="md:hidden border-t border-slate-200 bg-white px-5 pt-4 pb-6 space-y-3 shadow-xl">
        <a href="{{ route('home') }}" class="block px-3 py-2 text-sm font-bold {{ request()->routeIs('home') ? 'text-[#6342e8] bg-brand-50' : 'text-slate-800' }} rounded-xl">Home</a>
        <a href="{{ route('events.index') }}" class="block px-3 py-2 text-sm font-semibold {{ request()->routeIs('events.*') ? 'text-[#6342e8] bg-brand-50' : 'text-slate-700' }} rounded-xl">All Events</a>
        <a href="{{ route('about') }}" class="block px-3 py-2 text-sm font-semibold {{ request()->routeIs('about') ? 'text-[#6342e8] bg-brand-50' : 'text-slate-700' }} rounded-xl">About</a>
        <a href="{{ route('features') }}" class="block px-3 py-2 text-sm font-semibold {{ request()->routeIs('features') ? 'text-[#6342e8] bg-brand-50' : 'text-slate-700' }} rounded-xl">Features</a>
        <a href="{{ route('contact') }}" class="block px-3 py-2 text-sm font-semibold {{ request()->routeIs('contact*') ? 'text-[#6342e8] bg-brand-50' : 'text-slate-700' }} rounded-xl">Contact</a>

        @auth
            <div class="pt-3 border-t border-slate-100">
                <a href="{{ route('user.bookings') }}" class="block px-3 py-2 text-sm font-bold text-[#6342e8]">My Passes (₹)</a>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 text-sm font-bold text-[#6342e8]">Admin Dashboard</a>
                @endif
                @if(auth()->user()->isOrganizer())
                    <a href="{{ route('organizer.dashboard') }}" class="block px-3 py-2 text-sm font-bold text-purple-700">Organizer Portal</a>
                @endif
                <form method="POST" action="{{ route('logout') }}" class="mt-2">
                    @csrf
                    <button type="submit" class="w-full text-left px-3 py-2 text-sm font-bold text-rose-600">Log Out</button>
                </form>
            </div>
        @else
            <div class="pt-3 border-t border-slate-100 flex items-center space-x-3">
                <a href="{{ route('login') }}" class="w-1/2 text-center py-2.5 text-xs font-bold text-slate-700 bg-slate-100 rounded-full">Login</a>
                <a href="{{ route('register') }}" class="w-1/2 text-center py-2.5 text-xs font-bold text-white bg-[#6342e8] rounded-full">Register</a>
            </div>
        @endauth
    </div>
</nav>
