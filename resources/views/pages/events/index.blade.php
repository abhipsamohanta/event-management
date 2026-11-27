@extends('layouts.app')

@section('title', 'Browse Events — ' . \App\Models\Setting::get('brand_name', 'EventHub') . ' | Live Indian Events & Passes')

@section('content')
<div class="py-10 min-h-screen bg-slate-50/50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header & Breadcrumbs -->
        <div class="mb-8" data-aos="fade-down">
            <nav class="flex items-center space-x-2 text-xs text-slate-400 mb-2">
                <a href="{{ route('home') }}" class="hover:text-slate-600">Home</a>
                <i class="fa-solid fa-chevron-right text-[10px]"></i>
                <span class="text-slate-700 font-bold">All Events</span>
            </nav>
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tight font-display">
                        Discover & Explore Events
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-500 mt-1">
                        Verified concerts, tech summits, festive carnivals, and workshops across India in Indian Rupees (₹).
                    </p>
                </div>
                <div class="flex items-center space-x-2">
                    <span class="text-xs font-bold text-slate-500 bg-white px-3 py-1.5 rounded-full border border-slate-200">
                        {{ $events->total() }} Events Found
                    </span>
                </div>
            </div>
        </div>

        <!-- Filter Controls Bar in Modern Light Theme -->
        <div data-aos="fade-up" class="bg-white p-5 sm:p-6 rounded-3xl shadow-sm border border-slate-200/90 mb-10">
            <form action="{{ route('events.index') }}" method="GET" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-center">
                    
                    <!-- Search input -->
                    <div class="md:col-span-5 relative">
                        <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-3.5 text-[#6342e8] text-sm"></i>
                        <input type="text" name="search" value="{{ $searchQuery }}" 
                               placeholder="Search title, artist, venue..." 
                               class="w-full pl-10 pr-4 py-2.5 bg-slate-50 rounded-2xl text-xs font-medium border border-slate-200 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#6342e8]/20 focus:border-[#6342e8] transition">
                    </div>

                    <!-- Category Select -->
                    <div class="md:col-span-3">
                        <select name="category" class="w-full py-2.5 px-3 bg-slate-50 rounded-2xl text-xs border border-slate-200 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#6342e8]/20 focus:border-[#6342e8] font-bold text-slate-700 transition cursor-pointer">
                            <option value="">All Categories</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->slug }}" {{ $selectedCategory == $cat->slug ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- City Select -->
                    <div class="md:col-span-2">
                        <select name="city" class="w-full py-2.5 px-3 bg-slate-50 rounded-2xl text-xs border border-slate-200 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#6342e8]/20 focus:border-[#6342e8] font-bold text-slate-700 transition cursor-pointer">
                            <option value="">All Cities</option>
                            @foreach ($cities as $c)
                                <option value="{{ $c }}" {{ $selectedCity == $c ? 'selected' : '' }}>
                                    {{ $c }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Submit & Reset Buttons -->
                    <div class="md:col-span-2 flex items-center space-x-2">
                        <button type="submit" class="flex-1 py-2.5 px-4 bg-[#6342e8] hover:bg-[#5534dc] text-white rounded-2xl text-xs font-bold transition shadow-xs flex items-center justify-center space-x-1.5">
                            <i class="fa-solid fa-filter text-xs"></i>
                            <span>Filter</span>
                        </button>
                        @if($searchQuery || $selectedCategory || $selectedCity || $selectedType)
                            <a href="{{ route('events.index') }}" title="Clear filters" class="p-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-2xl text-xs font-bold transition">
                                <i class="fa-solid fa-rotate-left"></i>
                            </a>
                        @endif
                    </div>
                </div>

                <!-- Category Quick Pills & Price Filter -->
                <div class="flex flex-wrap items-center justify-between gap-3 pt-3 border-t border-slate-100 text-xs">
                    <!-- Category Pills -->
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-slate-400 font-bold mr-1">Categories:</span>
                        <a href="{{ route('events.index') }}" 
                           class="px-3 py-1 rounded-full font-bold transition {{ empty($selectedCategory) ? 'bg-[#6342e8] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                            All
                        </a>
                        @foreach ($categories as $cat)
                            <a href="{{ route('events.index', array_merge(request()->query(), ['category' => $cat->slug])) }}" 
                               class="px-3 py-1 rounded-full font-bold transition {{ $selectedCategory == $cat->slug ? 'bg-[#6342e8] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                                {{ $cat->name }}
                            </a>
                        @endforeach
                    </div>

                    <!-- Price Filter Chips -->
                    <div class="flex items-center gap-2">
                        <span class="text-slate-400 font-bold mr-1">Pricing:</span>
                        <a href="{{ request()->fullUrlWithQuery(['type' => null]) }}" 
                           class="px-3 py-1 rounded-full font-bold transition {{ empty($selectedType) ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                            All
                        </a>
                        <a href="{{ request()->fullUrlWithQuery(['type' => 'free']) }}" 
                           class="px-3 py-1 rounded-full font-bold transition {{ $selectedType === 'free' ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                            Free (₹0)
                        </a>
                        <a href="{{ request()->fullUrlWithQuery(['type' => 'paid']) }}" 
                           class="px-3 py-1 rounded-full font-bold transition {{ $selectedType === 'paid' ? 'bg-[#6342e8] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                            Paid (₹)
                        </a>
                    </div>
                </div>
            </form>
        </div>

        <!-- Events Grid (4 columns on lg, 2 on md, 1 on sm) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse ($events as $event)
                <div data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 50 }}">
                    <x-event-card :event="$event" />
                </div>
            @empty
                <div class="col-span-4 text-center py-24 bg-white rounded-3xl border border-dashed border-slate-200">
                    <div class="w-16 h-16 rounded-2xl bg-purple-50 text-[#6342e8] mx-auto flex items-center justify-center text-2xl mb-4">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </div>
                    <h3 class="text-lg font-black text-slate-800 font-display">No events found matching your criteria</h3>
                    <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">Try clearing search terms or selecting another city to see upcoming events.</p>
                    <a href="{{ route('events.index') }}" class="inline-block mt-4 px-6 py-2.5 bg-[#6342e8] text-white text-xs font-bold rounded-full shadow-md shadow-[#6342e8]/20 hover:bg-[#5534dc] transition">
                        Reset Filters
                    </a>
                </div>
            @endforelse
        </div>

        <!-- Pagination Links -->
        <div class="mt-14">
            {{ $events->links() }}
        </div>

        <!-- NEW SECTION: Why Book on EventHub Guarantees -->
        <div class="mt-20 pt-16 border-t border-slate-200/80" data-aos="fade-up">
            <div class="text-center max-w-xl mx-auto mb-10">
                <span class="inline-flex items-center space-x-2 px-3.5 py-1.5 rounded-full bg-[#f4f0ff] text-[#6342e8] text-xs font-bold tracking-wide mb-2">
                    <i class="fa-solid fa-shield-halved"></i>
                    <span>TICKETING GUARANTEE</span>
                </span>
                <h3 class="text-xl sm:text-2xl font-black text-slate-900 font-display">Zero Friction, 100% Genuine Passes</h3>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="p-5 rounded-3xl bg-white border border-slate-200/80 shadow-xs hover-lift transition">
                    <div class="w-10 h-10 rounded-xl bg-purple-50 text-[#6342e8] flex items-center justify-center text-base mb-3">
                        <i class="fa-solid fa-indian-rupee-sign"></i>
                    </div>
                    <h4 class="text-xs font-bold text-slate-900">100% Transparent INR (₹)</h4>
                    <p class="text-[11px] text-slate-500 mt-1">Zero hidden booking surcharges or unexpected checkout platform fees.</p>
                </div>

                <div class="p-5 rounded-3xl bg-white border border-slate-200/80 shadow-xs hover-lift transition">
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-base mb-3">
                        <i class="fa-solid fa-qrcode"></i>
                    </div>
                    <h4 class="text-xs font-bold text-slate-900">Instant Gate QR Entry</h4>
                    <p class="text-[11px] text-slate-500 mt-1">Scanned in 2 seconds at the venue door with live chime verification.</p>
                </div>

                <div class="p-5 rounded-3xl bg-white border border-slate-200/80 shadow-xs hover-lift transition">
                    <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-base mb-3">
                        <i class="fa-solid fa-file-pdf"></i>
                    </div>
                    <h4 class="text-xs font-bold text-slate-900">Official PDF Boarding Pass</h4>
                    <p class="text-[11px] text-slate-500 mt-1">Download printable tickets with venue directions and barcode security.</p>
                </div>

                <div class="p-5 rounded-3xl bg-white border border-slate-200/80 shadow-xs hover-lift transition">
                    <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-base mb-3">
                        <i class="fa-solid fa-paper-plane"></i>
                    </div>
                    <h4 class="text-xs font-bold text-slate-900">Brevo Email Delivery</h4>
                    <p class="text-[11px] text-slate-500 mt-1">Instant confirmation and QR pass dispatched straight to your inbox.</p>
                </div>
            </div>
        </div>

        <!-- NEW SECTION: Creator Spotlight Banner -->
        <div class="mt-14 rounded-3xl bg-gradient-to-r from-[#6342e8] via-purple-700 to-[#5534dc] p-8 sm:p-12 text-white shadow-xl shadow-[#6342e8]/15 flex flex-col sm:flex-row sm:items-center justify-between gap-6" data-aos="zoom-in">
            <div class="space-y-2 max-w-xl">
                <span class="inline-block px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-widest bg-white/20">
                    Host on {{ \App\Models\Setting::get('brand_name', 'EventHub') }}
                </span>
                <h3 class="text-2xl sm:text-3xl font-black font-display tracking-tight">Are You Hosting a Concert, Conf or Workshop?</h3>
                <p class="text-xs sm:text-sm text-purple-100">
                    Publish passes in 3 clicks, configure multi-tier ticket quotas, and withdraw your earnings directly to UPI.
                </p>
            </div>
            <div class="shrink-0 flex items-center gap-3">
                <a href="{{ route('register') }}" class="px-7 py-3.5 bg-white text-[#6342e8] hover:bg-slate-50 rounded-full text-xs font-bold shadow-md transition hover:scale-105">
                    Start Hosting Free →
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
