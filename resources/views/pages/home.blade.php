@extends('layouts.app')

@section('title', \App\Models\Setting::get('brand_name', 'EventHub') . ' — ' . \App\Models\Setting::get('brand_slogan', 'Plan • Book • Enjoy'))

@section('content')
<!-- Ambient Glowing Background Accents for Hero -->
<div class="relative overflow-hidden">
    <div class="absolute -top-32 left-1/2 -translate-x-1/2 w-[700px] h-[350px] bg-gradient-to-r from-purple-200/40 via-violet-200/30 to-pink-100/30 rounded-full blur-3xl pointer-events-none -z-10 animate-pulse-glow"></div>
    <div class="absolute top-80 -right-24 w-72 h-72 bg-amber-200/20 rounded-full blur-3xl pointer-events-none -z-10"></div>

    <!-- Hero Section -->
    <section class="relative pt-8 pb-16 sm:pt-12 lg:pt-16 lg:pb-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                
                <!-- Hero Left Column -->
                <div class="lg:col-span-7 z-10" data-aos="fade-right">
                    
                    <!-- Pill Tag: ● Your Ultimate Event Platform with Live Ping Animation -->
                    <div class="inline-flex items-center space-x-2.5 px-4 py-1.5 rounded-full bg-[#f4f0ff] border border-purple-100 text-[#6342e8] text-xs font-bold tracking-wide mb-6 shadow-xs animate-bounce-gentle">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-[#6342e8] opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-[#6342e8]"></span>
                        </span>
                        <span>{{ \App\Models\Setting::get('hero_badge', 'Your Ultimate Event Platform') }}</span>
                    </div>

                    <!-- Big Headline: Discover & Join Amazing Events -->
                    <h1 class="text-4xl sm:text-6xl font-black text-slate-900 tracking-tight leading-[1.12] font-display">
                        {{ \App\Models\Setting::get('hero_title_prefix', 'Discover & Join') }}<br>
                        <span class="relative inline-block text-[#6342e8] mt-1">
                            {{ \App\Models\Setting::get('hero_title_highlight', 'Amazing Events') }}
                            <!-- Curved Yellow Underline Stroke Under "Events" -->
                            <svg class="absolute -bottom-3 left-0 w-full h-4 overflow-visible" viewBox="0 0 200 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M2 13C60 3 140 3 198 13" stroke="#f59e0b" stroke-width="4.5" stroke-linecap="round"/>
                            </svg>
                        </span>
                    </h1>

                    <!-- Subtitle -->
                    <p class="mt-6 text-sm sm:text-base text-slate-500 max-w-xl leading-relaxed">
                        {{ \App\Models\Setting::get('hero_subtitle', 'From conferences to concerts, workshops to webinars – find and book the best events near you in Indian Rupees (₹).') }}
                    </p>

                    <!-- Search Bar Pill Container Matching Reference -->
                    <div class="mt-8 max-w-2xl" data-aos="zoom-in" data-aos-delay="150">
                        <form action="{{ route('events.index') }}" method="GET" 
                              class="bg-white rounded-full sm:rounded-full p-2 pl-5 shadow-xl shadow-purple-900/5 border border-slate-200/90 hover:border-[#6342e8]/40 hover:shadow-2xl hover:shadow-[#6342e8]/10 transition-all duration-300 flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                            
                            <!-- Search Input with Calendar Icon -->
                            <div class="flex-1 flex items-center space-x-2.5 py-2 sm:py-0">
                                <i class="fa-regular fa-calendar text-slate-400 text-sm"></i>
                                <input type="text" name="search" placeholder="Search events, artists, venues..." 
                                       class="w-full text-xs sm:text-sm text-slate-800 placeholder-slate-400 bg-transparent focus:outline-none">
                            </div>

                            <!-- Divider -->
                            <div class="hidden sm:block w-px h-6 bg-slate-200"></div>

                            <!-- Location Select with Pin Icon -->
                            <div class="flex items-center space-x-2 py-2 sm:py-0 px-1">
                                <i class="fa-solid fa-location-dot text-slate-400 text-sm"></i>
                                <select name="city" class="text-xs sm:text-sm font-medium text-slate-700 bg-transparent focus:outline-none cursor-pointer">
                                    <option value="">Location</option>
                                    @foreach ($cities as $city)
                                        <option value="{{ $city }}">{{ $city }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Divider -->
                            <div class="hidden sm:block w-px h-6 bg-slate-200"></div>

                            <!-- Category Select with Grid Icon -->
                            <div class="flex items-center space-x-2 py-2 sm:py-0 px-1">
                                <i class="fa-solid fa-table-cells-large text-slate-400 text-sm"></i>
                                <select name="category" class="text-xs sm:text-sm font-medium text-slate-700 bg-transparent focus:outline-none cursor-pointer">
                                    <option value="">All Categories</option>
                                    @foreach ($categories as $cat)
                                        <option value="{{ $cat->slug }}">{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Solid Purple Search Button with Hover Micro-scale -->
                            <button type="submit" 
                                    class="bg-[#6342e8] hover:bg-[#5534dc] text-white px-7 py-3 rounded-full text-xs font-bold shadow-md shadow-[#6342e8]/25 hover:shadow-lg hover:shadow-[#6342e8]/40 hover:scale-105 transition-all duration-200 flex items-center justify-center space-x-2 shrink-0">
                                <i class="fa-solid fa-magnifying-glass text-xs"></i>
                                <span>Search</span>
                            </button>
                        </form>
                    </div>

                    <!-- Trust Micro-Badges -->
                    <div class="mt-8 flex flex-wrap items-center gap-6 text-xs text-slate-500" data-aos="fade-up" data-aos-delay="200">
                        <div class="flex items-center space-x-2">
                            <i class="fa-solid fa-shield-halved text-emerald-500"></i>
                            <span class="font-semibold">Razorpay 256-Bit SSL</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <i class="fa-solid fa-bolt text-[#6342e8]"></i>
                            <span class="font-semibold">Instant UPI QR Passes</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <i class="fa-solid fa-paper-plane text-blue-500"></i>
                            <span class="font-semibold">Brevo Email Delivery</span>
                        </div>
                    </div>

                </div>

                <!-- Hero Right Column with Animated Chips & Pebble Blob -->
                <div class="lg:col-span-5 relative pt-10 sm:pt-14 lg:pt-0" data-aos="fade-left" data-aos-delay="100">
                    
                    <!-- Organic Smooth Pebble/Blob Mask Image Container -->
                    <div class="relative max-w-[420px] sm:max-w-[480px] mx-auto">
                        
                        <!-- Handwritten Script Note: "Make Memories Together" -->
                        @php
                            $scriptTag = \App\Models\Setting::get('hero_script_tag', 'Make Memories Together');
                            $words = preg_split('/\s+/', trim($scriptTag));
                            if (count($words) >= 2) {
                                $lastWord = array_pop($words);
                                $firstPart = implode(' ', $words);
                            } else {
                                $firstPart = $scriptTag;
                                $lastWord = '';
                            }
                        @endphp
                        <div class="absolute -top-10 -left-2 sm:-top-12 sm:-left-6 z-30 pointer-events-none select-none">
                            <div class="inline-flex flex-col items-start transform -rotate-6">
                                <span class="font-script text-2xl sm:text-3xl lg:text-4xl font-bold text-slate-900 leading-none tracking-wide whitespace-nowrap drop-shadow-xs">
                                    {{ $firstPart }}
                                </span>
                                @if($lastWord)
                                    <div class="relative inline-flex items-center mt-1">
                                        <span class="font-script text-2xl sm:text-3xl lg:text-4xl font-bold text-slate-900 leading-none tracking-wide whitespace-nowrap drop-shadow-xs">
                                            {{ $lastWord }}
                                        </span>
                                        <!-- Yellow Sparks Graphic -->
                                        <div class="text-amber-400 ml-1.5 -mt-3 animate-pulse">
                                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                                                <line x1="12" y1="3" x2="12" y2="7"></line>
                                                <line x1="5" y1="7" x2="8" y2="9.5"></line>
                                                <line x1="19" y1="7" x2="16" y2="9.5"></line>
                                            </svg>
                                        </div>
                                        <!-- Gentle Purple Curve Below Last Word -->
                                        <svg class="absolute -bottom-2.5 left-0 w-24 h-3.5 text-[#6342e8] overflow-visible" viewBox="0 0 100 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M2 10C28 2 68 2 98 10" stroke="#6342e8" stroke-width="3" stroke-linecap="round"/>
                                        </svg>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Floating Micro-Card 1: Top-Right (Ratings badge) -->
                        <div class="absolute -top-4 -right-4 sm:-right-8 bg-white/95 backdrop-blur-md px-3.5 py-2.5 rounded-2xl shadow-xl border border-slate-100 flex items-center space-x-2.5 animate-float-slow z-20">
                            <div class="w-8 h-8 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center text-sm shrink-0 shadow-xs">
                                <i class="fa-solid fa-star"></i>
                            </div>
                            <div>
                                <p class="text-xs font-black text-slate-900 leading-tight">4.9 ★ Rating</p>
                                <p class="text-[10px] text-slate-400 font-semibold">12,000+ Fans</p>
                            </div>
                        </div>

                        <!-- Floating Micro-Card 2: Bottom-Left (Instant QR badge) -->
                        <div class="absolute -bottom-5 -left-4 sm:-left-8 bg-white/95 backdrop-blur-md px-3.5 py-2.5 rounded-2xl shadow-xl border border-slate-100 flex items-center space-x-2.5 animate-float-delayed z-20">
                            <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-sm shrink-0 shadow-xs">
                                <i class="fa-solid fa-bolt"></i>
                            </div>
                            <div>
                                <p class="text-xs font-black text-slate-900 leading-tight">Instant QR Pass</p>
                                <p class="text-[10px] text-emerald-600 font-bold">Ready in 30 Seconds</p>
                            </div>
                        </div>

                        <!-- Floating Micro-Badge 3: Bottom-Right (₹0 Fee) -->
                        <div class="hidden sm:flex absolute -bottom-3 right-6 bg-white/95 backdrop-blur-md px-3 py-1.5 rounded-full shadow-lg border border-slate-100 items-center space-x-2 animate-bounce-gentle z-20">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span>
                            <span class="text-[11px] font-bold text-slate-700">₹0 Convenience Fee</span>
                        </div>

                        <!-- Soft Lavender Wave Backdrop with Slow Blob Morph Animation -->
                        <div class="absolute -inset-4 sm:-inset-6 bg-gradient-to-tr from-[#ebe4ff]/80 to-[#f6f2ff]/60 rounded-[55%_45%_65%_35%/45%_55%_45%_55%] -z-10 transform rotate-3 animate-pulse-glow"></div>

                        <!-- Concert Photo in Smooth Pebble Blob Mask -->
                        <div class="hero-blob-mask overflow-hidden shadow-2xl shadow-[#6342e8]/20 border-4 border-white aspect-[4/3] w-full bg-slate-900">
                            <img src="{{ \App\Models\Setting::get('hero_image_url', 'https://images.unsplash.com/photo-1470225620780-dba8ba36b745?w=1000&auto=format&fit=crop&q=80') }}" 
                                 alt="Concert Crowd Live Event" 
                                 class="w-full h-full object-cover transform hover:scale-105 transition duration-700 ease-out">
                        </div>

                        <!-- Dot Matrix Pattern on the Far Right Edge -->
                        <div class="hidden sm:block absolute -right-6 top-1/4 w-20 h-32 dot-matrix opacity-35 -z-10"></div>
                    </div>

                </div>

            </div>

        </div>
    </section>
</div>

<!-- 4 Feature Highlights Row -->
<section class="py-10 bg-white border-y border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            
            <!-- Feature 1: Easy Booking -->
            <div data-aos="fade-up" data-aos-delay="100" class="flex items-center space-x-4 group p-2 rounded-2xl hover:bg-slate-50 transition duration-200">
                <div class="w-14 h-14 rounded-full bg-[#f4f0ff] text-[#6342e8] group-hover:scale-110 group-hover:bg-[#6342e8] group-hover:text-white flex items-center justify-center text-xl shrink-0 shadow-xs transition duration-300">
                    <i class="fa-regular fa-calendar-check"></i>
                </div>
                <div>
                    <h4 class="text-sm font-bold text-slate-900 font-display group-hover:text-[#6342e8] transition">
                        {{ \App\Models\Setting::get('feature_1_title', 'Easy Booking') }}
                    </h4>
                    <p class="text-xs text-slate-400 mt-0.5">
                        {{ \App\Models\Setting::get('feature_1_desc', 'Book events in just a few clicks') }}
                    </p>
                </div>
            </div>

            <!-- Feature 2: Secure Payments -->
            <div data-aos="fade-up" data-aos-delay="200" class="flex items-center space-x-4 group p-2 rounded-2xl hover:bg-slate-50 transition duration-200">
                <div class="w-14 h-14 rounded-full bg-[#f4f0ff] text-[#6342e8] group-hover:scale-110 group-hover:bg-[#6342e8] group-hover:text-white flex items-center justify-center text-xl shrink-0 shadow-xs transition duration-300">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <div>
                    <h4 class="text-sm font-bold text-slate-900 font-display group-hover:text-[#6342e8] transition">
                        {{ \App\Models\Setting::get('feature_2_title', 'Secure Payments') }}
                    </h4>
                    <p class="text-xs text-slate-400 mt-0.5">
                        {{ \App\Models\Setting::get('feature_2_desc', 'Your transactions are safe') }}
                    </p>
                </div>
            </div>

            <!-- Feature 3: Exclusive Events -->
            <div data-aos="fade-up" data-aos-delay="300" class="flex items-center space-x-4 group p-2 rounded-2xl hover:bg-slate-50 transition duration-200">
                <div class="w-14 h-14 rounded-full bg-[#f4f0ff] text-[#6342e8] group-hover:scale-110 group-hover:bg-[#6342e8] group-hover:text-white flex items-center justify-center text-xl shrink-0 shadow-xs transition duration-300">
                    <i class="fa-solid fa-users"></i>
                </div>
                <div>
                    <h4 class="text-sm font-bold text-slate-900 font-display group-hover:text-[#6342e8] transition">
                        {{ \App\Models\Setting::get('feature_3_title', 'Exclusive Events') }}
                    </h4>
                    <p class="text-xs text-slate-400 mt-0.5">
                        {{ \App\Models\Setting::get('feature_3_desc', 'Get access to special events') }}
                    </p>
                </div>
            </div>

            <!-- Feature 4: 24/7 Support -->
            <div data-aos="fade-up" data-aos-delay="400" class="flex items-center space-x-4 group p-2 rounded-2xl hover:bg-slate-50 transition duration-200">
                <div class="w-14 h-14 rounded-full bg-[#f4f0ff] text-[#6342e8] group-hover:scale-110 group-hover:bg-[#6342e8] group-hover:text-white flex items-center justify-center text-xl shrink-0 shadow-xs transition duration-300">
                    <i class="fa-solid fa-headset"></i>
                </div>
                <div>
                    <h4 class="text-sm font-bold text-slate-900 font-display group-hover:text-[#6342e8] transition">
                        {{ \App\Models\Setting::get('feature_4_title', '24/7 Support') }}
                    </h4>
                    <p class="text-xs text-slate-400 mt-0.5">
                        {{ \App\Models\Setting::get('feature_4_desc', "We're here to help anytime") }}
                    </p>
                </div>
            </div>

        </div>

    </div>
</section>

<!-- Upcoming Events Section -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header with Purple Indicator Bar | Upcoming Events and View All Events -> -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-10 gap-4">
            <div>
                <div class="flex items-center space-x-3">
                    <div class="w-1.5 h-7 bg-[#6342e8] rounded-full"></div>
                    <h2 class="text-2xl sm:text-3xl font-black text-slate-900 font-display">
                        {{ \App\Models\Setting::get('upcoming_section_title', 'Upcoming Events') }}
                    </h2>
                </div>
                <p class="text-xs text-slate-400 mt-1 pl-4">
                    {{ \App\Models\Setting::get('upcoming_section_subtitle', "Don't miss out on these amazing events!") }}
                </p>
            </div>

            <div>
                <a href="{{ route('events.index') }}" 
                   class="inline-flex items-center space-x-2 px-5 py-2 rounded-full border border-slate-300 hover:border-[#6342e8] text-slate-700 hover:text-[#6342e8] hover:scale-105 text-xs font-bold transition duration-200">
                    <span>View All Events</span>
                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>
            </div>
        </div>

        <!-- 4-Column Card Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse ($featuredEvents as $event)
                <div data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 75 }}">
                    <x-event-card :event="$event" />
                </div>
            @empty
                <div class="col-span-4 text-center py-16 bg-slate-50 rounded-3xl border border-dashed border-slate-200">
                    <i class="fa-regular fa-calendar-xmark text-4xl text-slate-300 mb-2"></i>
                    <p class="text-sm font-bold text-slate-700">No events scheduled right now.</p>
                </div>
            @endforelse
        </div>

    </div>
</section>

<!-- NEW SECTION: How EventHub Works (3-Step Animated Interactive Walkthrough) -->
<section class="py-20 bg-gradient-to-b from-slate-50/60 via-purple-50/20 to-white border-y border-slate-100 relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center max-w-2xl mx-auto mb-16">
            <span class="inline-flex items-center space-x-2 px-3.5 py-1.5 rounded-full bg-[#f4f0ff] text-[#6342e8] text-xs font-bold tracking-wide mb-3">
                <span class="w-2 h-2 rounded-full bg-[#6342e8] animate-ping"></span>
                <span>HOW IT WORKS</span>
            </span>
            <h2 class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tight font-display">
                Book Verified Passes in 3 Simple Steps
            </h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-2">
                Fast, friction-free ticketing built specifically for concerts, tech summits, and carnivals in India.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 relative">
            
            <!-- Step 1 -->
            <div data-aos="fade-up" data-aos-delay="100" class="p-8 rounded-3xl bg-white border border-slate-200/80 shadow-xs hover-lift relative overflow-hidden group">
                <div class="w-14 h-14 rounded-2xl bg-purple-50 text-[#6342e8] flex items-center justify-center text-xl mb-6 shadow-xs group-hover:bg-[#6342e8] group-hover:text-white transition duration-300">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </div>
                <span class="absolute top-6 right-6 text-4xl font-black text-slate-100 group-hover:text-purple-100 transition duration-300 font-display">01</span>
                <h3 class="text-lg font-bold text-slate-900 font-display mb-2">Discover & Choose Tiers</h3>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Filter by city, genre, or dates. Choose from Early Bird, VIP Lounge, Student, or General Admission passes.
                </p>
                <div class="mt-6 flex items-center text-xs font-bold text-[#6342e8]">
                    <span>Multi-Tier Passes</span>
                    <i class="fa-solid fa-check ml-1.5 text-[10px]"></i>
                </div>
            </div>

            <!-- Step 2 -->
            <div data-aos="fade-up" data-aos-delay="200" class="p-8 rounded-3xl bg-white border border-slate-200/80 shadow-xs hover-lift relative overflow-hidden group">
                <div class="w-14 h-14 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl mb-6 shadow-xs group-hover:bg-blue-600 group-hover:text-white transition duration-300">
                    <i class="fa-solid fa-indian-rupee-sign"></i>
                </div>
                <span class="absolute top-6 right-6 text-4xl font-black text-slate-100 group-hover:text-blue-100 transition duration-300 font-display">02</span>
                <h3 class="text-lg font-bold text-slate-900 font-display mb-2">1-Click UPI & Card Pay</h3>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Apply promo vouchers for instant ₹ discounts. Pay with Google Pay, PhonePe, Paytm, BHIM, or credit/debit cards.
                </p>
                <div class="mt-6 flex items-center text-xs font-bold text-blue-600">
                    <span>Razorpay 256-Bit SSL</span>
                    <i class="fa-solid fa-lock ml-1.5 text-[10px]"></i>
                </div>
            </div>

            <!-- Step 3 -->
            <div data-aos="fade-up" data-aos-delay="300" class="p-8 rounded-3xl bg-white border border-slate-200/80 shadow-xs hover-lift relative overflow-hidden group">
                <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl mb-6 shadow-xs group-hover:bg-emerald-600 group-hover:text-white transition duration-300">
                    <i class="fa-solid fa-qrcode"></i>
                </div>
                <span class="absolute top-6 right-6 text-4xl font-black text-slate-100 group-hover:text-emerald-100 transition duration-300 font-display">03</span>
                <h3 class="text-lg font-bold text-slate-900 font-display mb-2">Gate Scan & Boarding Pass</h3>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Receive your digital pass instantly on screen and via Brevo email. Download PDF or scan QR code directly at the gate.
                </p>
                <div class="mt-6 flex items-center text-xs font-bold text-emerald-600">
                    <span>Instant Sound Chime Entry</span>
                    <i class="fa-solid fa-circle-check ml-1.5 text-[10px]"></i>
                </div>
            </div>

        </div>

    </div>
</section>

<!-- Category Showcase Grid -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center max-w-2xl mx-auto mb-12">
            <span class="inline-flex items-center space-x-2 px-3.5 py-1.5 rounded-full bg-[#f4f0ff] text-[#6342e8] text-xs font-bold tracking-wide mb-3">
                <span class="w-2 h-2 rounded-full bg-[#6342e8]"></span>
                <span>CURATED EXPERIENCES</span>
            </span>
            <h2 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight font-display">
                Browse Events by Popular Categories
            </h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-2">
                Find concerts, conferences, cultural festivals, and hands-on masterclasses across India.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Category 1: Concerts -->
            <a href="{{ route('events.index', ['category' => 'concert']) }}" 
               class="group p-6 rounded-3xl bg-white border border-slate-200/80 hover:border-[#6342e8] hover-lift transition-all duration-300 flex flex-col justify-between">
                <div>
                    <div class="w-12 h-12 rounded-2xl bg-purple-50 group-hover:bg-[#6342e8] text-[#6342e8] group-hover:text-white flex items-center justify-center text-xl transition duration-300 mb-4 shadow-xs">
                        <i class="fa-solid fa-music"></i>
                    </div>
                    <h3 class="text-base font-bold text-slate-900 group-hover:text-[#6342e8] transition font-display">Music & Concerts</h3>
                    <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">Stadium tours, EDM nights, indie rock gigs, and acoustic sessions.</p>
                </div>
                <div class="pt-4 mt-4 border-t border-slate-100 flex items-center justify-between text-xs font-bold text-[#6342e8]">
                    <span>Explore Concerts</span>
                    <i class="fa-solid fa-arrow-right text-[10px] group-hover:translate-x-1 transition transform"></i>
                </div>
            </a>

            <!-- Category 2: Conferences -->
            <a href="{{ route('events.index', ['category' => 'conference']) }}" 
               class="group p-6 rounded-3xl bg-white border border-slate-200/80 hover:border-blue-500 hover-lift transition-all duration-300 flex flex-col justify-between">
                <div>
                    <div class="w-12 h-12 rounded-2xl bg-blue-50 group-hover:bg-blue-600 text-blue-600 group-hover:text-white flex items-center justify-center text-xl transition duration-300 mb-4 shadow-xs">
                        <i class="fa-solid fa-briefcase"></i>
                    </div>
                    <h3 class="text-base font-bold text-slate-900 group-hover:text-blue-600 transition font-display">Tech Conferences</h3>
                    <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">Keynotes, startup demos, developer expos, and networking summits.</p>
                </div>
                <div class="pt-4 mt-4 border-t border-slate-100 flex items-center justify-between text-xs font-bold text-blue-600">
                    <span>Explore Summits</span>
                    <i class="fa-solid fa-arrow-right text-[10px] group-hover:translate-x-1 transition transform"></i>
                </div>
            </a>

            <!-- Category 3: Festivals -->
            <a href="{{ route('events.index', ['category' => 'festival']) }}" 
               class="group p-6 rounded-3xl bg-white border border-slate-200/80 hover:border-amber-500 hover-lift transition-all duration-300 flex flex-col justify-between">
                <div>
                    <div class="w-12 h-12 rounded-2xl bg-amber-50 group-hover:bg-amber-500 text-amber-500 group-hover:text-white flex items-center justify-center text-xl transition duration-300 mb-4 shadow-xs">
                        <i class="fa-solid fa-star"></i>
                    </div>
                    <h3 class="text-base font-bold text-slate-900 group-hover:text-amber-600 transition font-display">Festivals & Carnivals</h3>
                    <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">Cultural carnivals, food festivals, holiday fairs, and art celebrations.</p>
                </div>
                <div class="pt-4 mt-4 border-t border-slate-100 flex items-center justify-between text-xs font-bold text-amber-600">
                    <span>Explore Festivals</span>
                    <i class="fa-solid fa-arrow-right text-[10px] group-hover:translate-x-1 transition transform"></i>
                </div>
            </a>

            <!-- Category 4: Workshops -->
            <a href="{{ route('events.index', ['category' => 'workshop']) }}" 
               class="group p-6 rounded-3xl bg-white border border-slate-200/80 hover:border-emerald-500 hover-lift transition-all duration-300 flex flex-col justify-between">
                <div>
                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 group-hover:bg-emerald-600 text-emerald-600 group-hover:text-white flex items-center justify-center text-xl transition duration-300 mb-4 shadow-xs">
                        <i class="fa-solid fa-wrench"></i>
                    </div>
                    <h3 class="text-base font-bold text-slate-900 group-hover:text-emerald-600 transition font-display">Hands-On Workshops</h3>
                    <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">Coding bootcamps, design masterclasses, and certified corporate workshops.</p>
                </div>
                <div class="pt-4 mt-4 border-t border-slate-100 flex items-center justify-between text-xs font-bold text-emerald-600">
                    <span>Explore Workshops</span>
                    <i class="fa-solid fa-arrow-right text-[10px] group-hover:translate-x-1 transition transform"></i>
                </div>
            </a>
        </div>

    </div>
</section>

<!-- NEW SECTION: Trending Metro Hubs (Explore Live Gatherings by City) -->
<section class="py-16 bg-slate-50/70 border-t border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-10 gap-4">
            <div>
                <span class="inline-flex items-center space-x-2 px-3 py-1 rounded-full bg-white text-slate-600 text-[11px] font-bold tracking-wider uppercase border border-slate-200 mb-2">
                    <i class="fa-solid fa-map-pin text-[#6342e8]"></i>
                    <span>Metro Hubs</span>
                </span>
                <h2 class="text-2xl sm:text-3xl font-black text-slate-900 font-display">
                    Explore Events in Top Cities
                </h2>
            </div>
            <a href="{{ route('events.index') }}" class="text-xs font-bold text-[#6342e8] hover:underline flex items-center space-x-1">
                <span>View all locations</span>
                <i class="fa-solid fa-chevron-right text-[10px]"></i>
            </a>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6">
            <!-- Delhi NCR -->
            <a href="{{ route('events.index', ['city' => 'Delhi']) }}" 
               class="group relative rounded-3xl overflow-hidden aspect-[4/5] bg-slate-900 shadow-md hover-lift transition duration-300">
                <img src="https://images.unsplash.com/photo-1587474260584-136574528ed5?w=600&auto=format&fit=crop&q=80" 
                     alt="Delhi Events" class="w-full h-full object-cover opacity-70 group-hover:scale-110 group-hover:opacity-85 transition duration-500">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/20 to-transparent"></div>
                <div class="absolute bottom-4 left-4 right-4 text-white">
                    <h4 class="text-base font-bold font-display group-hover:text-purple-300 transition">Delhi NCR</h4>
                    <p class="text-[11px] text-slate-300 mt-0.5">Stadium Tours & Summits</p>
                </div>
            </a>

            <!-- Mumbai -->
            <a href="{{ route('events.index', ['city' => 'Mumbai']) }}" 
               class="group relative rounded-3xl overflow-hidden aspect-[4/5] bg-slate-900 shadow-md hover-lift transition duration-300">
                <img src="https://images.unsplash.com/photo-1570168007204-dfb528c6958f?w=600&auto=format&fit=crop&q=80" 
                     alt="Mumbai Events" class="w-full h-full object-cover opacity-70 group-hover:scale-110 group-hover:opacity-85 transition duration-500">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/20 to-transparent"></div>
                <div class="absolute bottom-4 left-4 right-4 text-white">
                    <h4 class="text-base font-bold font-display group-hover:text-purple-300 transition">Mumbai</h4>
                    <p class="text-[11px] text-slate-300 mt-0.5">Music Nights & Carnivals</p>
                </div>
            </a>

            <!-- Bengaluru -->
            <a href="{{ route('events.index', ['city' => 'Bengaluru']) }}" 
               class="group relative rounded-3xl overflow-hidden aspect-[4/5] bg-slate-900 shadow-md hover-lift transition duration-300">
                <img src="https://images.unsplash.com/photo-1596176530529-78163a4f7af2?w=600&auto=format&fit=crop&q=80" 
                     alt="Bengaluru Events" class="w-full h-full object-cover opacity-70 group-hover:scale-110 group-hover:opacity-85 transition duration-500">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/20 to-transparent"></div>
                <div class="absolute bottom-4 left-4 right-4 text-white">
                    <h4 class="text-base font-bold font-display group-hover:text-purple-300 transition">Bengaluru</h4>
                    <p class="text-[11px] text-slate-300 mt-0.5">Tech Confs & Workshops</p>
                </div>
            </a>

            <!-- Goa -->
            <a href="{{ route('events.index', ['city' => 'Goa']) }}" 
               class="group relative rounded-3xl overflow-hidden aspect-[4/5] bg-slate-900 shadow-md hover-lift transition duration-300">
                <img src="https://images.unsplash.com/photo-1512343879784-a960bf40e7f2?w=600&auto=format&fit=crop&q=80" 
                     alt="Goa Events" class="w-full h-full object-cover opacity-70 group-hover:scale-110 group-hover:opacity-85 transition duration-500">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/20 to-transparent"></div>
                <div class="absolute bottom-4 left-4 right-4 text-white">
                    <h4 class="text-base font-bold font-display group-hover:text-purple-300 transition">Goa</h4>
                    <p class="text-[11px] text-slate-300 mt-0.5">Beach Festivals & EDM</p>
                </div>
            </a>
        </div>
    </div>
</section>

<!-- NEW SECTION: Verified Attendee Reviews & Testimonials -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center max-w-2xl mx-auto mb-14">
            <span class="inline-flex items-center space-x-2 px-3.5 py-1.5 rounded-full bg-[#f4f0ff] text-[#6342e8] text-xs font-bold tracking-wide mb-3">
                <span class="w-2 h-2 rounded-full bg-[#6342e8]"></span>
                <span>ATTENDEE EXPERIENCES</span>
            </span>
            <h2 class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tight font-display">
                Loved by Live Event Fans Across India
            </h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-2">
                See why 50,000+ attendees choose EventHub for instant booking, verified QR check-ins, and zero surprise surcharges.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            
            <!-- Review 1 -->
            <div data-aos="fade-up" data-aos-delay="100" class="p-6 rounded-3xl bg-slate-50 border border-slate-200/80 hover-lift transition">
                <div class="flex items-center space-x-1 text-amber-400 text-xs mb-3">
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                </div>
                <p class="text-xs sm:text-sm text-slate-700 leading-relaxed font-medium mb-6">
                    "Booked 3 VIP passes for Music Fiesta in Delhi with Google Pay UPI. Took literally 30 seconds. The QR code scanned in 2 seconds at the gate with zero lines!"
                </p>
                <div class="flex items-center space-x-3 pt-4 border-t border-slate-200">
                    <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=100&auto=format&fit=crop&q=80" alt="Ananya" class="w-10 h-10 rounded-full object-cover">
                    <div>
                        <h4 class="text-xs font-bold text-slate-900">Ananya Deshmukh</h4>
                        <span class="text-[10px] text-emerald-600 font-bold flex items-center">
                            <i class="fa-solid fa-circle-check text-[9px] mr-1"></i> Verified Pass Holder &bull; Delhi
                        </span>
                    </div>
                </div>
            </div>

            <!-- Review 2 -->
            <div data-aos="fade-up" data-aos-delay="200" class="p-6 rounded-3xl bg-slate-50 border border-slate-200/80 hover-lift transition">
                <div class="flex items-center space-x-1 text-amber-400 text-xs mb-3">
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                </div>
                <p class="text-xs sm:text-sm text-slate-700 leading-relaxed font-medium mb-6">
                    "Finally an Indian ticketing site that doesn't slap on 25% convenience fees at checkout! The PDF ticket download was clean and Brevo email confirmation was instant."
                </p>
                <div class="flex items-center space-x-3 pt-4 border-t border-slate-200">
                    <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100&auto=format&fit=crop&q=80" alt="Rohan" class="w-10 h-10 rounded-full object-cover">
                    <div>
                        <h4 class="text-xs font-bold text-slate-900">Rohan Kapoor</h4>
                        <span class="text-[10px] text-emerald-600 font-bold flex items-center">
                            <i class="fa-solid fa-circle-check text-[9px] mr-1"></i> Tech Summit Attendee &bull; Bengaluru
                        </span>
                    </div>
                </div>
            </div>

            <!-- Review 3 -->
            <div data-aos="fade-up" data-aos-delay="300" class="p-6 rounded-3xl bg-slate-50 border border-slate-200/80 hover-lift transition">
                <div class="flex items-center space-x-1 text-amber-400 text-xs mb-3">
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                </div>
                <p class="text-xs sm:text-sm text-slate-700 leading-relaxed font-medium mb-6">
                    "As an organizer, the mobile gate scanner works right from our team's phone browsers with audio chimes. And the UPI withdrawal payout landed in 24 hours."
                </p>
                <div class="flex items-center space-x-3 pt-4 border-t border-slate-200">
                    <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=100&auto=format&fit=crop&q=80" alt="Vikram" class="w-10 h-10 rounded-full object-cover">
                    <div>
                        <h4 class="text-xs font-bold text-slate-900">Vikramaditya Sengupta</h4>
                        <span class="text-[10px] text-purple-600 font-bold flex items-center">
                            <i class="fa-solid fa-certificate text-[9px] mr-1"></i> Verified Creator &bull; Mumbai
                        </span>
                    </div>
                </div>
            </div>

        </div>

    </div>
</section>

<!-- Host Your Event / Organizer CTA Banner -->
<section class="py-16 bg-slate-50 border-t border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="rounded-3xl bg-gradient-to-r from-slate-900 via-purple-950 to-slate-900 p-8 sm:p-14 text-white relative overflow-hidden shadow-2xl">
            <!-- Background Decorative Glow -->
            <div class="absolute -right-20 -top-20 w-80 h-80 bg-[#6342e8]/30 rounded-full blur-3xl pointer-events-none animate-pulse-glow"></div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center relative z-10">
                <div class="lg:col-span-8 space-y-4">
                    <div class="inline-flex items-center space-x-2 px-3 py-1 rounded-full bg-white/10 text-white text-[11px] font-bold tracking-wider backdrop-blur-md uppercase">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                        <span>For Event Organizers & Creators</span>
                    </div>
                    <h3 class="text-3xl sm:text-4xl font-black tracking-tight font-display">
                        Host Your Event on {{ \App\Models\Setting::get('brand_name', 'EventHub') }}
                    </h3>
                    <p class="text-sm text-slate-300 max-w-xl leading-relaxed">
                        Publish tickets in Indian Rupees (₹), launch multi-tier passes, scan QR admissions at the door with zero hardware, and receive direct UPI earnings payouts.
                    </p>
                </div>

                <div class="lg:col-span-4 flex flex-col sm:flex-row lg:flex-col gap-3 justify-center lg:items-end">
                    @auth
                        @if(auth()->user()->isOrganizer())
                            <a href="{{ route('organizer.dashboard') }}" 
                               class="px-8 py-3.5 rounded-full bg-[#6342e8] hover:bg-[#5534dc] text-white text-xs font-black shadow-lg shadow-[#6342e8]/40 transition text-center hover:scale-105">
                                Open Organizer Dashboard →
                            </a>
                        @else
                            <a href="{{ route('features') }}" 
                               class="px-8 py-3.5 rounded-full bg-white text-slate-900 hover:bg-slate-100 text-xs font-black shadow-lg transition text-center hover:scale-105">
                                Learn About Organizer Portal →
                            </a>
                        @endif
                    @else
                        <a href="{{ route('register') }}" 
                           class="px-8 py-3.5 rounded-full bg-[#6342e8] hover:bg-[#5534dc] text-white text-xs font-black shadow-lg shadow-[#6342e8]/40 transition text-center hover:scale-105">
                            Start Hosting Today →
                        </a>
                        <a href="{{ route('about') }}" 
                           class="px-6 py-3 rounded-full bg-white/10 hover:bg-white/20 text-white text-xs font-bold backdrop-blur-md transition text-center">
                            Learn More
                        </a>
                    @endauth
                </div>
            </div>
        </div>

    </div>
</section>

<!-- NEW SECTION: VIP Pass Drop Newsletter Box -->
<section class="py-16 bg-white" x-data="{ subscribed: false, email: '' }">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="p-8 sm:p-12 rounded-3xl bg-gradient-to-tr from-purple-50/80 via-white to-purple-50/80 border border-purple-100 shadow-sm relative overflow-hidden">
            <span class="inline-flex items-center space-x-1.5 px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-[#6342e8]/10 text-[#6342e8] mb-3">
                <i class="fa-solid fa-bell"></i>
                <span>VIP Early Bird Alerts</span>
            </span>
            <h3 class="text-2xl sm:text-3xl font-black text-slate-900 font-display">Never Miss a Tour or Secret Drop</h3>
            <p class="text-xs sm:text-sm text-slate-500 mt-2 max-w-lg mx-auto">
                Get notified first when stadium headliners, startup summits, and limited Early Bird tickets go live in your city.
            </p>

            <div x-show="!subscribed" class="mt-6 max-w-md mx-auto">
                <form @submit.prevent="if(email) { subscribed = true; }" class="flex items-center gap-2 bg-white p-2 rounded-full border border-slate-200 shadow-xs focus-within:border-[#6342e8]">
                    <input type="email" x-model="email" required placeholder="Enter your email address..." 
                           class="flex-1 px-4 text-xs font-medium text-slate-800 placeholder-slate-400 bg-transparent focus:outline-none">
                    <button type="submit" class="px-6 py-2.5 rounded-full bg-[#6342e8] hover:bg-[#5534dc] text-white text-xs font-bold shadow-sm transition shrink-0">
                        Subscribe Free
                    </button>
                </form>
            </div>

            <div x-show="subscribed" x-cloak class="mt-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-800 font-bold max-w-md mx-auto">
                🎉 You're on the VIP list! Watch your inbox for upcoming tour drops and exclusive promo codes.
            </div>
        </div>
    </div>
</section>
@endsection
