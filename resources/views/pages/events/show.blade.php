@extends('layouts.app')

@section('title', $event->title . ' — ' . \App\Models\Setting::get('brand_name', 'EventHub'))

@section('content')
<div class="py-10 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Breadcrumbs -->
        <nav class="flex items-center space-x-2 text-xs text-slate-400 mb-6" data-aos="fade-down">
            <a href="{{ route('home') }}" class="hover:text-slate-600">Home</a>
            <i class="fa-solid fa-chevron-right text-[10px]"></i>
            <a href="{{ route('events.index') }}" class="hover:text-slate-600">Events</a>
            <i class="fa-solid fa-chevron-right text-[10px]"></i>
            <a href="{{ route('events.index', ['category' => $event->category->slug]) }}" class="hover:text-slate-600">{{ $event->category->name }}</a>
            <i class="fa-solid fa-chevron-right text-[10px]"></i>
            <span class="text-slate-700 font-bold truncate max-w-xs">{{ $event->title }}</span>
        </nav>

        <x-alert />

        <!-- Cinematic Top Hero Banner Card -->
        <div data-aos="zoom-in" class="relative bg-slate-900 rounded-3xl overflow-hidden shadow-xl mb-10">
            <div class="aspect-[21/9] sm:aspect-[25/9] w-full overflow-hidden relative">
                <img src="{{ $event->banner_url }}" alt="{{ $event->title }}" class="w-full h-full object-cover opacity-80">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/40 to-transparent"></div>

                <!-- Event Title & Category Pill inside Banner -->
                <div class="absolute bottom-6 left-6 right-6 sm:bottom-8 sm:left-8 text-white">
                    <span class="inline-flex items-center space-x-2 px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-white/20 backdrop-blur-md mb-3 border border-white/20">
                        <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                        <span>{{ $event->category->name }}</span>
                    </span>
                    <h1 class="text-2xl sm:text-4xl lg:text-5xl font-black tracking-tight leading-tight max-w-4xl font-display">
                        {{ $event->title }}
                    </h1>
                </div>
            </div>
        </div>

        <!-- 2-Column Content Layout: Left Details, Right Booking Widget -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- Left Column: Details & Schedule -->
            <div class="lg:col-span-8 space-y-8">
                
                <!-- Live Event Countdown Timer -->
                @php
                    $targetTimestamp = $event->event_date->setTimeFromTimeString($event->start_time)->timestamp;
                @endphp
                <div x-data="{
                    target: {{ $targetTimestamp }},
                    now: Math.floor(Date.now() / 1000),
                    get diff() { return Math.max(0, this.target - this.now); },
                    get days() { return Math.floor(this.diff / 86400); },
                    get hours() { return Math.floor((this.diff % 86400) / 3600); },
                    get minutes() { return Math.floor((this.diff % 3600) / 60); },
                    get seconds() { return this.diff % 60; },
                    init() { setInterval(() => { this.now = Math.floor(Date.now() / 1000); }, 1000); }
                }" class="p-6 rounded-3xl bg-gradient-to-r from-purple-950 via-slate-900 to-slate-950 text-white shadow-xl flex flex-col sm:flex-row items-center justify-between gap-4" data-aos="fade-down">
                    <div class="flex items-center space-x-3.5">
                        <div class="w-11 h-11 rounded-2xl bg-white/10 flex items-center justify-center text-amber-400 shrink-0">
                            <i class="fa-solid fa-hourglass-start animate-spin-slow"></i>
                        </div>
                        <div>
                            <span class="text-[10px] uppercase font-bold tracking-widest text-purple-300">Countdown to Doors Open</span>
                            <h4 class="text-sm font-bold text-white">Event Starts In</h4>
                        </div>
                    </div>

                    <!-- Countdown Flip Counter -->
                    <div class="flex items-center space-x-2 text-center">
                        <div class="bg-white/10 backdrop-blur-md px-3.5 py-2 rounded-2xl min-w-[54px] border border-white/10">
                            <span class="text-lg font-black font-display text-white" x-text="days">0</span>
                            <span class="text-[9px] uppercase font-bold text-slate-300 block">Days</span>
                        </div>
                        <span class="text-slate-400 font-bold">:</span>
                        <div class="bg-white/10 backdrop-blur-md px-3.5 py-2 rounded-2xl min-w-[54px] border border-white/10">
                            <span class="text-lg font-black font-display text-white" x-text="hours">0</span>
                            <span class="text-[9px] uppercase font-bold text-slate-300 block">Hours</span>
                        </div>
                        <span class="text-slate-400 font-bold">:</span>
                        <div class="bg-white/10 backdrop-blur-md px-3.5 py-2 rounded-2xl min-w-[54px] border border-white/10">
                            <span class="text-lg font-black font-display text-white" x-text="minutes">0</span>
                            <span class="text-[9px] uppercase font-bold text-slate-300 block">Mins</span>
                        </div>
                        <span class="text-slate-400 font-bold">:</span>
                        <div class="bg-white/10 backdrop-blur-md px-3.5 py-2 rounded-2xl min-w-[54px] border border-white/10">
                            <span class="text-lg font-black font-display text-purple-300" x-text="seconds">0</span>
                            <span class="text-[9px] uppercase font-bold text-slate-300 block">Secs</span>
                        </div>
                    </div>
                </div>

                <!-- Key Quick Info Bar -->
                <div class="bg-white p-6 rounded-3xl border border-slate-200/90 shadow-xs grid grid-cols-1 sm:grid-cols-3 gap-6" data-aos="fade-up">
                    <div class="flex items-center space-x-3.5">
                        <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-xl shrink-0">
                            <i class="fa-regular fa-calendar-check"></i>
                        </div>
                        <div>
                            <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider block">Event Date</span>
                            <span class="text-sm font-bold text-slate-900">
                                {{ $event->event_date->format('l, F j, Y') }}
                            </span>
                        </div>
                    </div>

                    <div class="flex items-center space-x-3.5">
                        <div class="w-12 h-12 rounded-2xl bg-violet-50 text-violet-600 flex items-center justify-center text-xl shrink-0">
                            <i class="fa-regular fa-clock"></i>
                        </div>
                        <div>
                            <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider block">Timing</span>
                            <span class="text-sm font-bold text-slate-900">
                                {{ \Carbon\Carbon::parse($event->start_time)->format('g:i A') }} - {{ \Carbon\Carbon::parse($event->end_time)->format('g:i A') }}
                            </span>
                        </div>
                    </div>

                    <div class="flex items-center space-x-3.5">
                        <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl shrink-0">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <div>
                            <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider block">City & Venue</span>
                            <span class="text-sm font-bold text-slate-900 truncate block">
                                {{ $event->city }}, {{ $event->venue }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Full Description Section -->
                <div class="bg-white p-8 rounded-3xl border border-slate-200/90 shadow-xs" data-aos="fade-up" data-aos-delay="100">
                    <h2 class="text-xl font-black text-slate-900 tracking-tight mb-4 flex items-center space-x-2.5 font-display">
                        <i class="fa-solid fa-align-left text-indigo-600 text-sm"></i>
                        <span>About This Event</span>
                    </h2>
                    <div class="prose max-w-none text-slate-600 text-sm leading-relaxed whitespace-pre-line font-medium">
                        {{ $event->description }}
                    </div>
                </div>

                <!-- Venue & Location Pin Card -->
                <div class="bg-white p-8 rounded-3xl border border-slate-200/90 shadow-xs" data-aos="fade-up" data-aos-delay="200">
                    <h2 class="text-xl font-black text-slate-900 tracking-tight mb-4 flex items-center space-x-2.5 font-display">
                        <i class="fa-solid fa-map-location-dot text-indigo-600 text-sm"></i>
                        <span>Venue & Directions</span>
                    </h2>
                    
                    <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200/80 flex items-start space-x-3 mb-5">
                        <i class="fa-solid fa-building text-indigo-600 mt-1"></i>
                        <div>
                            <p class="text-sm font-bold text-slate-900">{{ $event->venue }}</p>
                            <p class="text-xs text-slate-500">{{ $event->city }} &bull; Gate Entry Open 45 mins early</p>
                        </div>
                    </div>

                    <!-- Stylized venue pin simulation box in Light Theme -->
                    <div class="w-full h-44 bg-gradient-to-tr from-slate-100 via-indigo-50/40 to-slate-100 rounded-2xl border border-slate-200 overflow-hidden relative flex items-center justify-center">
                        <div class="text-center p-4">
                            <div class="w-12 h-12 rounded-2xl bg-[#6342e8] text-white flex items-center justify-center mx-auto mb-2 shadow-lg shadow-[#6342e8]/25 animate-bounce">
                                <i class="fa-solid fa-location-pin text-xl"></i>
                            </div>
                            <span class="text-sm font-black text-slate-900 font-display">{{ $event->venue }}, {{ $event->city }}</span>
                            <p class="text-xs text-slate-400 mt-0.5">Please carry your digital pass on mobile for QR scan.</p>
                        </div>
                    </div>
                </div>

                <!-- NEW SECTION: Venue Amenities & Perks -->
                <div class="bg-white p-6 rounded-3xl border border-slate-200/90 shadow-xs" data-aos="fade-up">
                    <h3 class="text-base font-bold text-slate-900 font-display mb-4 flex items-center space-x-2">
                        <i class="fa-solid fa-certificate text-[#6342e8]"></i>
                        <span>Venue Amenities & Experience</span>
                    </h3>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                        <div class="p-3 rounded-2xl bg-slate-50 border border-slate-200/80 flex items-center space-x-2.5 text-xs font-semibold text-slate-700 hover-lift transition">
                            <i class="fa-solid fa-square-parking text-[#6342e8]"></i>
                            <span>Parking Available</span>
                        </div>
                        <div class="p-3 rounded-2xl bg-slate-50 border border-slate-200/80 flex items-center space-x-2.5 text-xs font-semibold text-slate-700 hover-lift transition">
                            <i class="fa-solid fa-train-subway text-emerald-600"></i>
                            <span>Metro Station 500m</span>
                        </div>
                        <div class="p-3 rounded-2xl bg-slate-50 border border-slate-200/80 flex items-center space-x-2.5 text-xs font-semibold text-slate-700 hover-lift transition">
                            <i class="fa-solid fa-wheelchair text-blue-600"></i>
                            <span>Wheelchair Access</span>
                        </div>
                        <div class="p-3 rounded-2xl bg-slate-50 border border-slate-200/80 flex items-center space-x-2.5 text-xs font-semibold text-slate-700 hover-lift transition">
                            <i class="fa-solid fa-snowflake text-cyan-600"></i>
                            <span>Air Conditioned</span>
                        </div>
                        <div class="p-3 rounded-2xl bg-slate-50 border border-slate-200/80 flex items-center space-x-2.5 text-xs font-semibold text-slate-700 hover-lift transition">
                            <i class="fa-solid fa-utensils text-amber-600"></i>
                            <span>Food & Drink Stalls</span>
                        </div>
                        <div class="p-3 rounded-2xl bg-slate-50 border border-slate-200/80 flex items-center space-x-2.5 text-xs font-semibold text-slate-700 hover-lift transition">
                            <i class="fa-solid fa-shield-halved text-emerald-600"></i>
                            <span>Guaranteed Entry</span>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Right Column: Interactive Booking Card with Razorpay, Tiers & Promo Codes (₹) -->
            @php
                $rawPhone = auth()->check() ? (auth()->user()->phone ?? '') : '';
                $digits = preg_replace('/\D/', '', $rawPhone);
                if (strlen($digits) === 12 && str_starts_with($digits, '91')) {
                    $digits = substr($digits, 2);
                }
                if (preg_match('/^[6-9]\d{9}$/', $digits)) {
                    $prefillContact = '+91' . $digits;
                } else {
                    $prefillContact = '+919876501928';
                }
            @endphp
            <div class="lg:col-span-4 sticky top-24" data-aos="fade-left">
                <div x-data="{
                        tiers: {{ $event->ticketTiers->isNotEmpty() ? $event->ticketTiers->toJson() : '[]' }},
                        selectedTierId: '{{ $event->ticketTiers->first()?->id ?? '' }}',
                        basePrice: {{ (float)$event->price }},
                        quantity: 1,
                        maxAvailable: {{ $event->available_tickets }},
                        isSoldOut: {{ $event->isSoldOut() ? 'true' : 'false' }},
                        couponInput: '',
                        appliedCouponCode: '',
                        discountAmount: 0,
                        couponMessage: '',
                        couponError: '',
                        verifyingCoupon: false,
                        razorpayEnabled: {{ \App\Models\Setting::get('razorpay_enabled', '0') === '1' ? 'true' : 'false' }},
                        razorpayKey: '{{ \App\Models\Setting::get('razorpay_key_id', '') }}',

                        get currentUnitPrice() {
                            if (this.tiers.length > 0 && this.selectedTierId) {
                                const t = this.tiers.find(item => item.id == this.selectedTierId);
                                if (t) return parseFloat(t.price);
                            }
                            return this.basePrice;
                        },
                        get grossSubtotal() {
                            return (this.currentUnitPrice * this.quantity);
                        },
                        get finalPayable() {
                            return Math.max(0, this.grossSubtotal - this.discountAmount).toFixed(2);
                        },
                        selectTier(tier) {
                            this.selectedTierId = tier.id;
                            this.maxAvailable = tier.available_tickets;
                            if (this.quantity > this.maxAvailable) {
                                this.quantity = Math.max(1, this.maxAvailable);
                            }
                            // Revalidate coupon if already applied
                            if (this.appliedCouponCode) {
                                this.applyCoupon();
                            }
                        },
                        increment() {
                            if (this.quantity < Math.min(10, this.maxAvailable)) {
                                this.quantity++;
                                if (this.appliedCouponCode) this.applyCoupon();
                            }
                        },
                        decrement() {
                            if (this.quantity > 1) {
                                this.quantity--;
                                if (this.appliedCouponCode) this.applyCoupon();
                            }
                        },
                        applyCoupon() {
                            const code = this.couponInput.trim().toUpperCase();
                            if (!code) return;

                            this.verifyingCoupon = true;
                            this.couponMessage = '';
                            this.couponError = '';

                            fetch('{{ route('coupons.apply') }}', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name=\'csrf-token\']').getAttribute('content'),
                                    'Accept': 'application/json'
                                },
                                body: JSON.stringify({
                                    coupon_code: code,
                                    amount: this.grossSubtotal
                                })
                            })
                            .then(res => res.json().then(data => ({ status: res.status, body: data })))
                            .then(({ status, body }) => {
                                this.verifyingCoupon = false;
                                if (status === 200 && body.valid) {
                                    this.appliedCouponCode = body.code;
                                    this.discountAmount = parseFloat(body.discount);
                                    this.couponMessage = body.message;
                                    this.couponError = '';
                                } else {
                                    this.appliedCouponCode = '';
                                    this.discountAmount = 0;
                                    this.couponError = body.message || 'Invalid coupon code';
                                }
                            })
                            .catch(err => {
                                this.verifyingCoupon = false;
                                this.couponError = 'Failed to validate promo code';
                            });
                        },
                        handleCheckout(e) {
                            if (this.razorpayEnabled && parseFloat(this.finalPayable) > 0 && typeof Razorpay !== 'undefined') {
                                e.preventDefault();
                                const form = document.getElementById('bookingForm');
                                const totalPaise = Math.round(parseFloat(this.finalPayable) * 100);

                                const options = {
                                    key: this.razorpayKey,
                                    amount: totalPaise,
                                    currency: 'INR',
                                    name: '{{ addslashes(\App\Models\Setting::get('brand_name', 'EventHub')) }}',
                                    description: 'Passes for {{ addslashes($event->title) }}',
                                    image: '{{ asset(\App\Models\Setting::get('site_logo') ?: 'favicon.ico') }}',
                                    handler: function (response) {
                                        document.getElementById('razorpay_payment_id').value = response.razorpay_payment_id;
                                        form.submit();
                                    },
                                    prefill: {
                                        name: '{{ addslashes(auth()->user()->name ?? "") }}',
                                        email: '{{ auth()->user()->email ?? "" }}',
                                        contact: '{{ $prefillContact }}'
                                    },
                                    theme: {
                                        color: '#6342e8'
                                    },
                                    modal: {
                                        ondismiss: function() {
                                            console.log('Razorpay modal closed.');
                                        }
                                    }
                                };
                                const rzp = new Razorpay(options);
                                rzp.open();
                            }
                        }
                     }" 
                     class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-2xl shadow-indigo-500/5">
                    
                    <!-- Pricing Header in Indian Rupees (₹) -->
                    <div class="flex items-center justify-between pb-5 border-b border-slate-100">
                        <div>
                            <span class="text-[10px] uppercase font-black tracking-wider text-slate-400 block">Pricing from</span>
                            <span class="text-3xl font-black text-slate-900 font-display" 
                                  x-text="currentUnitPrice > 0 ? '₹' + currentUnitPrice.toFixed(2) : 'Free'">
                            </span>
                            <span class="text-xs text-slate-400" x-show="currentUnitPrice > 0">/ pass</span>
                        </div>

                        <!-- Capacity badge -->
                        <div>
                            @if($event->isSoldOut())
                                <span class="px-3.5 py-1.5 bg-rose-100 text-rose-700 text-xs font-bold rounded-full">
                                    Sold Out
                                </span>
                            @else
                                <span class="px-3.5 py-1.5 bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-bold rounded-full flex items-center space-x-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                    <span x-text="maxAvailable + ' Left'"></span>
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Multi-Tier Passes Selector if Event has Tiers -->
                    <template x-if="tiers.length > 0">
                        <div class="pt-5 pb-2">
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2.5">
                                Select Pass Tier
                            </label>
                            <div class="space-y-2">
                                <template x-for="tier in tiers" :key="tier.id">
                                    <div @click="selectTier(tier)" 
                                         class="p-3.5 rounded-2xl border cursor-pointer transition flex items-center justify-between"
                                         :class="selectedTierId == tier.id ? 'border-[#6342e8] bg-[#f4f0ff]/50 shadow-xs' : 'border-slate-200 hover:border-slate-300'">
                                        <div class="flex items-center space-x-2.5">
                                            <div class="w-4 h-4 rounded-full border flex items-center justify-center"
                                                 :class="selectedTierId == tier.id ? 'border-[#6342e8] bg-[#6342e8]' : 'border-slate-300'">
                                                <div x-show="selectedTierId == tier.id" class="w-1.5 h-1.5 rounded-full bg-white"></div>
                                            </div>
                                            <div>
                                                <span class="text-xs font-bold text-slate-900 block" x-text="tier.name"></span>
                                                <span class="text-[10px] text-slate-400" x-text="tier.available_tickets + ' remaining'"></span>
                                            </div>
                                        </div>
                                        <span class="text-xs font-black text-[#6342e8] font-display" 
                                              x-text="tier.price > 0 ? '₹' + parseFloat(tier.price).toFixed(2) : 'Free'"></span>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </template>

                    <!-- Booking Form -->
                    @if($event->isSoldOut())
                        <div class="py-8 text-center">
                            <i class="fa-solid fa-ban text-4xl text-rose-400 mb-3"></i>
                            <h3 class="text-base font-bold text-slate-800">Registration Closed</h3>
                            <p class="text-xs text-slate-500 mt-1">This event has reached full capacity. No tickets are currently available.</p>
                        </div>
                    @else
                        <form id="bookingForm" action="{{ route('bookings.store', $event->id) }}" method="POST" @submit="handleCheckout($event)" class="pt-5 space-y-4">
                            @csrf
                            <input type="hidden" name="ticket_tier_id" :value="selectedTierId">
                            <input type="hidden" name="coupon_code" :value="appliedCouponCode">
                            <input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id" value="">

                            <!-- Quantity Selector -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                                    Quantity (Max 10 per order)
                                </label>
                                <div class="flex items-center space-x-3">
                                    <button type="button" @click="decrement()" :disabled="quantity <= 1"
                                            class="w-11 h-11 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold flex items-center justify-center transition disabled:opacity-40">
                                        <i class="fa-solid fa-minus text-xs"></i>
                                    </button>

                                    <input type="number" name="ticket_quantity" x-model="quantity" min="1" :max="Math.min(10, maxAvailable)"
                                           class="w-20 text-center py-2.5 bg-slate-50 font-black text-slate-900 border border-slate-200 rounded-2xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#6342e8] text-base">

                                    <button type="button" @click="increment()" :disabled="quantity >= Math.min(10, maxAvailable)"
                                            class="w-11 h-11 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold flex items-center justify-center transition disabled:opacity-40">
                                        <i class="fa-solid fa-plus text-xs"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Promo Code Input (Phase 3) -->
                            <div class="pt-2">
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                    Apply Promo Code (₹)
                                </label>
                                <div class="flex items-center space-x-2">
                                    <input type="text" x-model="couponInput" placeholder="Enter coupon (e.g. FESTIVAL20)" uppercase
                                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-mono font-bold text-slate-900 focus:bg-white focus:border-[#6342e8] focus:outline-none uppercase">
                                    <button type="button" @click="applyCoupon()" :disabled="verifyingCoupon || !couponInput"
                                            class="px-4 py-2.5 bg-slate-900 hover:bg-[#6342e8] text-white rounded-xl text-xs font-bold transition disabled:opacity-40 shrink-0">
                                        <span x-show="!verifyingCoupon">Apply</span>
                                        <span x-show="verifyingCoupon"><i class="fa-solid fa-spinner fa-spin"></i></span>
                                    </button>
                                </div>
                                <div x-show="couponMessage" class="text-[11px] font-bold text-emerald-600 mt-1" x-text="couponMessage"></div>
                                <div x-show="couponError" class="text-[11px] font-bold text-rose-500 mt-1" x-text="couponError"></div>
                            </div>

                            <!-- Real-time Cost Calculation Box in INR (₹) -->
                            <div class="bg-slate-50/80 p-4 rounded-2xl border border-slate-200/80 space-y-2 text-xs">
                                <div class="flex justify-between text-slate-500 font-medium">
                                    <span>Tickets</span>
                                    <span class="font-bold text-slate-800" x-text="quantity + ' &times; ' + (currentUnitPrice > 0 ? '₹' + currentUnitPrice.toFixed(2) : 'Free')"></span>
                                </div>

                                <div class="flex justify-between text-slate-500 font-medium" x-show="discountAmount > 0">
                                    <span class="text-emerald-700 font-bold">Promo Discount</span>
                                    <span class="font-bold text-emerald-600" x-text="'-₹' + discountAmount.toFixed(2)"></span>
                                </div>

                                <div class="flex justify-between text-slate-500 font-medium">
                                    <span>Platform Fee</span>
                                    <span class="font-bold text-emerald-600">₹0.00 (Free)</span>
                                </div>

                                <div class="pt-2 border-t border-slate-200 flex justify-between text-sm font-black text-slate-900">
                                    <span>Total Payable</span>
                                    <span class="text-[#6342e8] text-xl font-display" x-text="finalPayable > 0 ? '₹' + finalPayable : 'Free'"></span>
                                </div>
                            </div>

                            <!-- Submit Button with Razorpay / Instant Confirmation -->
                            @auth
                                <button type="submit" 
                                        class="w-full py-4 px-6 bg-gradient-to-r from-[#6342e8] to-purple-600 hover:from-[#5534dc] hover:to-purple-700 text-white rounded-2xl text-sm font-black tracking-wide shadow-lg shadow-[#6342e8]/25 transition duration-200 flex items-center justify-center space-x-2 transform hover:-translate-y-0.5">
                                    <i class="fa-solid fa-lock"></i>
                                    <span x-text="razorpayEnabled && parseFloat(finalPayable) > 0 ? 'Pay ₹' + finalPayable + ' via Razorpay / UPI' : 'Confirm & Book Tickets'"></span>
                                </button>

                                @if(\App\Models\Setting::get('razorpay_enabled', '0') === '1' && str_starts_with(\App\Models\Setting::get('razorpay_key_id', ''), 'rzp_test_'))
                                    <div class="mt-2.5 p-2.5 rounded-xl bg-purple-50/70 border border-purple-100 text-[11px] text-purple-900 flex items-center justify-between">
                                        <div class="flex items-center space-x-1.5">
                                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span>
                                            <span class="font-bold">Razorpay Test Gateway (INR ₹)</span>
                                        </div>
                                        <span class="text-[10px] text-purple-700 font-semibold">UPI / Test NetBanking</span>
                                    </div>
                                @endif
                            @else
                                <a href="{{ route('login', ['redirect' => route('events.show', $event->slug)]) }}" 
                                   class="w-full py-4 px-6 bg-gradient-to-r from-[#6342e8] to-purple-600 hover:from-[#5534dc] hover:to-purple-700 text-white rounded-2xl text-sm font-black tracking-wide shadow-lg shadow-[#6342e8]/25 transition duration-200 flex items-center justify-center space-x-2 transform hover:-translate-y-0.5">
                                    <i class="fa-solid fa-arrow-right-to-bracket"></i>
                                    <span>Sign In to Book Tickets</span>
                                </a>
                                <p class="text-[11px] text-center text-slate-400 font-medium">Auto redirected back after sign in.</p>
                            @endauth
                        </form>
                    @endif

                    <!-- Guarantees list -->
                    <div class="mt-6 pt-5 border-t border-slate-100 space-y-2.5 text-xs text-slate-500 font-medium">
                        <div class="flex items-center space-x-2">
                            <i class="fa-solid fa-shield-check text-emerald-600"></i>
                            <span>100% Guaranteed Official Tickets in INR (₹)</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <i class="fa-solid fa-qrcode text-[#6342e8]"></i>
                            <span>Instant Digital QR Pass + PDF Download</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <i class="fa-solid fa-paper-plane text-purple-600"></i>
                            <span>Instant E-Ticket Email Delivery</span>
                        </div>
                    </div>

                </div>
            </div>

        </div>

    </div>
</div>
@endsection

@push('scripts')
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
@endpush
