@extends('layouts.app')

@section('title', 'Platform Features — ' . \App\Models\Setting::get('brand_name', 'EventHub') . ' | Cutting-Edge Ticketing')

@section('content')
<!-- Features Hero -->
<section class="relative pt-12 pb-20 overflow-hidden bg-gradient-to-b from-purple-50/50 via-white to-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        
        <div data-aos="fade-down" class="inline-flex items-center space-x-2 px-3.5 py-1.5 rounded-full bg-[#f4f0ff] text-[#6342e8] text-xs font-bold tracking-wide mb-6">
            <span class="w-2 h-2 rounded-full bg-[#6342e8] animate-pulse"></span>
            <span>POWERFUL EVENT INFRASTRUCTURE</span>
        </div>

        <h1 data-aos="fade-up" data-aos-delay="100" class="text-4xl sm:text-6xl font-black text-slate-900 tracking-tight leading-[1.12] max-w-4xl mx-auto font-display">
            Built for Attendees, Creators, and <span class="bg-gradient-to-r from-[#6342e8] via-purple-600 to-pink-500 bg-clip-text text-transparent">Event Organizers</span>
        </h1>

        <p data-aos="fade-up" data-aos-delay="200" class="mt-6 text-base sm:text-lg text-slate-600 max-w-2xl mx-auto leading-relaxed">
            Discover all the high-performance features that make EventHub India's most modern and reliable ticketing platform.
        </p>

    </div>
</section>

<!-- 8 Core Architectural Features Grid -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            
            <!-- 1. Gate QR Scanner -->
            <div data-aos="fade-up" data-aos-delay="100" class="p-6 rounded-3xl bg-slate-50/80 hover:bg-white border border-slate-200/90 hover:border-purple-300 hover:shadow-xl hover:shadow-[#6342e8]/10 transition-all duration-300 flex flex-col justify-between">
                <div>
                    <div class="w-12 h-12 rounded-2xl bg-[#f4f0ff] text-[#6342e8] flex items-center justify-center text-xl mb-4 shadow-xs">
                        <i class="fa-solid fa-qrcode"></i>
                    </div>
                    <h3 class="text-base font-bold text-slate-900 font-display">Live Gate QR Scanner</h3>
                    <p class="text-xs text-slate-500 mt-2 leading-relaxed">
                        Camera-based mobile scanner for organizers with audio chime feedback, duplicate entry prevention, and real-time check-in logging.
                    </p>
                </div>
                <div class="pt-4 border-t border-slate-100 mt-4 text-[11px] font-bold text-[#6342e8]">
                    Phase 2 Verified &bull; Zero App Install
                </div>
            </div>

            <!-- 2. Razorpay & UPI Checkout -->
            <div data-aos="fade-up" data-aos-delay="150" class="p-6 rounded-3xl bg-slate-50/80 hover:bg-white border border-slate-200/90 hover:border-purple-300 hover:shadow-xl hover:shadow-[#6342e8]/10 transition-all duration-300 flex flex-col justify-between">
                <div>
                    <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl mb-4 shadow-xs">
                        <i class="fa-solid fa-indian-rupee-sign"></i>
                    </div>
                    <h3 class="text-base font-bold text-slate-900 font-display">Indian UPI & Razorpay</h3>
                    <p class="text-xs text-slate-500 mt-2 leading-relaxed">
                        Seamless payment processing in Indian Rupees (₹) supporting Google Pay, PhonePe, Paytm, BHIM UPI, NetBanking, and credit/debit cards.
                    </p>
                </div>
                <div class="pt-4 border-t border-slate-100 mt-4 text-[11px] font-bold text-blue-600">
                    Phase 1 Verified &bull; Instant Settlement
                </div>
            </div>

            <!-- 3. Brevo Transactional Email -->
            <div data-aos="fade-up" data-aos-delay="200" class="p-6 rounded-3xl bg-slate-50/80 hover:bg-white border border-slate-200/90 hover:border-purple-300 hover:shadow-xl hover:shadow-[#6342e8]/10 transition-all duration-300 flex flex-col justify-between">
                <div>
                    <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center text-xl mb-4 shadow-xs">
                        <i class="fa-solid fa-paper-plane"></i>
                    </div>
                    <h3 class="text-base font-bold text-slate-900 font-display">Brevo Transactional Email</h3>
                    <p class="text-xs text-slate-500 mt-2 leading-relaxed">
                        Dynamic Brevo API integration automatically dispatches branded confirmation emails with admission QR codes and venue guidance.
                    </p>
                </div>
                <div class="pt-4 border-t border-slate-100 mt-4 text-[11px] font-bold text-purple-600">
                    Phase 3 Verified &bull; REST API Powered
                </div>
            </div>

            <!-- 4. Multi-Tier Passes -->
            <div data-aos="fade-up" data-aos-delay="250" class="p-6 rounded-3xl bg-slate-50/80 hover:bg-white border border-slate-200/90 hover:border-purple-300 hover:shadow-xl hover:shadow-[#6342e8]/10 transition-all duration-300 flex flex-col justify-between">
                <div>
                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl mb-4 shadow-xs">
                        <i class="fa-solid fa-layer-group"></i>
                    </div>
                    <h3 class="text-base font-bold text-slate-900 font-display">Multi-Tier Event Passes</h3>
                    <p class="text-xs text-slate-500 mt-2 leading-relaxed">
                        Creators can configure Early Bird, VIP Lounge, Student, and General Admission tiers with separate pricing and quota allocations.
                    </p>
                </div>
                <div class="pt-4 border-t border-slate-100 mt-4 text-[11px] font-bold text-emerald-600">
                    Phase 3 Verified &bull; Tier Allocations
                </div>
            </div>

            <!-- 5. Promo Codes & Vouchers -->
            <div data-aos="fade-up" data-aos-delay="300" class="p-6 rounded-3xl bg-slate-50/80 hover:bg-white border border-slate-200/90 hover:border-purple-300 hover:shadow-xl hover:shadow-[#6342e8]/10 transition-all duration-300 flex flex-col justify-between">
                <div>
                    <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl mb-4 shadow-xs">
                        <i class="fa-solid fa-tag"></i>
                    </div>
                    <h3 class="text-base font-bold text-slate-900 font-display">Promo Codes & Discounts</h3>
                    <p class="text-xs text-slate-500 mt-2 leading-relaxed">
                        Real-time coupon validation engine supporting percentage or flat rupee discounts with usage limits and minimum order thresholds.
                    </p>
                </div>
                <div class="pt-4 border-t border-slate-100 mt-4 text-[11px] font-bold text-amber-600">
                    Phase 3 Verified &bull; Live AJAX Calculation
                </div>
            </div>

            <!-- 6. Multi-Vendor Creator Portal -->
            <div data-aos="fade-up" data-aos-delay="350" class="p-6 rounded-3xl bg-slate-50/80 hover:bg-white border border-slate-200/90 hover:border-purple-300 hover:shadow-xl hover:shadow-[#6342e8]/10 transition-all duration-300 flex flex-col justify-between">
                <div>
                    <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center text-xl mb-4 shadow-xs">
                        <i class="fa-solid fa-store"></i>
                    </div>
                    <h3 class="text-base font-bold text-slate-900 font-display">Creator Hub & UPI Payouts</h3>
                    <p class="text-xs text-slate-500 mt-2 leading-relaxed">
                        Third-party organizers host independent events, track sales, view attendee manifests, and request earnings withdrawals to their UPI ID.
                    </p>
                </div>
                <div class="pt-4 border-t border-slate-100 mt-4 text-[11px] font-bold text-rose-600">
                    Phase 4 Verified &bull; Automated Platform Commission
                </div>
            </div>

            <!-- 7. Printable PDF Boarding Pass -->
            <div data-aos="fade-up" data-aos-delay="400" class="p-6 rounded-3xl bg-slate-50/80 hover:bg-white border border-slate-200/90 hover:border-purple-300 hover:shadow-xl hover:shadow-[#6342e8]/10 transition-all duration-300 flex flex-col justify-between">
                <div>
                    <div class="w-12 h-12 rounded-2xl bg-teal-50 text-teal-600 flex items-center justify-center text-xl mb-4 shadow-xs">
                        <i class="fa-solid fa-file-pdf"></i>
                    </div>
                    <h3 class="text-base font-bold text-slate-900 font-display">Official PDF Boarding Pass</h3>
                    <p class="text-xs text-slate-500 mt-2 leading-relaxed">
                        High-resolution downloadable PDF ticket pass formatted for mobile storage or physical printing with embedded verification barcode.
                    </p>
                </div>
                <div class="pt-4 border-t border-slate-100 mt-4 text-[11px] font-bold text-teal-600">
                    Phase 1 Verified &bull; DomPDF Powered
                </div>
            </div>

            <!-- 8. Concurrency-Safe Row Locking -->
            <div data-aos="fade-up" data-aos-delay="450" class="p-6 rounded-3xl bg-slate-50/80 hover:bg-white border border-slate-200/90 hover:border-purple-300 hover:shadow-xl hover:shadow-[#6342e8]/10 transition-all duration-300 flex flex-col justify-between">
                <div>
                    <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-xl mb-4 shadow-xs">
                        <i class="fa-solid fa-lock"></i>
                    </div>
                    <h3 class="text-base font-bold text-slate-900 font-display">Concurrency-Safe Engine</h3>
                    <p class="text-xs text-slate-500 mt-2 leading-relaxed">
                        Strict database row-level locking (`SELECT FOR UPDATE`) prevents race conditions and ensures zero overselling during flash ticket sales.
                    </p>
                </div>
                <div class="pt-4 border-t border-slate-100 mt-4 text-[11px] font-bold text-indigo-600">
                    Core Verified &bull; Concurrency Protected
                </div>
            </div>

        </div>

    </div>
</section>

<!-- NEW SECTION: Interactive Organizer Earnings & UPI Payout Simulator -->
<section class="py-20 bg-slate-50/70 border-t border-slate-100" x-data="{
    ticketPrice: 999,
    ticketCount: 150,
    platformFeePercent: {{ (float)\App\Models\Setting::get('platform_fee_percent', '5.0') }},
    get grossRevenue() {
        return this.ticketPrice * this.ticketCount;
    },
    get platformFee() {
        return (this.grossRevenue * (this.platformFeePercent / 100));
    },
    get netPayout() {
        return Math.max(0, this.grossRevenue - this.platformFee);
    }
}">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center max-w-xl mx-auto mb-12">
            <span class="inline-flex items-center space-x-2 px-3.5 py-1.5 rounded-full bg-[#f4f0ff] text-[#6342e8] text-xs font-bold tracking-wide mb-3">
                <i class="fa-solid fa-calculator"></i>
                <span>COMMISSION & EARNINGS SIMULATOR</span>
            </span>
            <h2 class="text-3xl font-black text-slate-900 font-display">Calculate Your Event Payout</h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Transparent breakdown with zero hidden processing charges. Earnings transferred directly to UPI.</p>
        </div>

        <div class="bg-white rounded-3xl p-6 sm:p-10 border border-slate-200/90 shadow-xl shadow-purple-900/5 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center" data-aos="zoom-in">
            
            <!-- Left Slider Controls -->
            <div class="lg:col-span-7 space-y-6">
                <!-- Ticket Price Slider -->
                <div>
                    <div class="flex justify-between items-center text-xs font-bold mb-2">
                        <span class="text-slate-700 uppercase tracking-wider">Ticket Price (₹)</span>
                        <span class="text-base font-black text-[#6342e8]" x-text="'₹' + Number(ticketPrice).toLocaleString('en-IN')"></span>
                    </div>
                    <input type="range" min="100" max="10000" step="50" x-model="ticketPrice" 
                           class="w-full h-2 bg-slate-200 rounded-lg appearance-none cursor-pointer accent-[#6342e8]">
                    <div class="flex justify-between text-[10px] text-slate-400 mt-1 font-bold">
                        <span>₹100</span>
                        <span>₹5,000</span>
                        <span>₹10,000</span>
                    </div>
                </div>

                <!-- Ticket Count Slider -->
                <div>
                    <div class="flex justify-between items-center text-xs font-bold mb-2">
                        <span class="text-slate-700 uppercase tracking-wider">Estimated Attendees</span>
                        <span class="text-base font-black text-[#6342e8]" x-text="Number(ticketCount).toLocaleString('en-IN') + ' Passes'"></span>
                    </div>
                    <input type="range" min="10" max="2000" step="10" x-model="ticketCount" 
                           class="w-full h-2 bg-slate-200 rounded-lg appearance-none cursor-pointer accent-[#6342e8]">
                    <div class="flex justify-between text-[10px] text-slate-400 mt-1 font-bold">
                        <span>10 Passes</span>
                        <span>1,000 Passes</span>
                        <span>2,000 Passes</span>
                    </div>
                </div>

                <div class="p-3.5 rounded-2xl bg-purple-50/70 border border-purple-100 flex items-center space-x-2.5 text-xs text-[#6342e8]">
                    <i class="fa-solid fa-circle-info"></i>
                    <span>Platform commission is fixed at only <strong x-text="platformFeePercent + '%'"></strong> with zero per-transaction convenience penalties.</span>
                </div>
            </div>

            <!-- Right Earnings Summary Card -->
            <div class="lg:col-span-5 p-6 rounded-2xl bg-slate-900 text-white space-y-4">
                <span class="text-[10px] uppercase font-bold tracking-widest text-slate-400">Net Estimated Earnings</span>
                <div class="text-3xl sm:text-4xl font-black font-display text-emerald-400" x-text="'₹' + Number(netPayout.toFixed(0)).toLocaleString('en-IN')"></div>

                <div class="space-y-2 pt-3 border-t border-slate-800 text-xs text-slate-300">
                    <div class="flex justify-between">
                        <span>Gross Sales:</span>
                        <span class="font-bold text-white" x-text="'₹' + Number(grossRevenue.toFixed(0)).toLocaleString('en-IN')"></span>
                    </div>
                    <div class="flex justify-between">
                        <span>Platform Fee (<span x-text="platformFeePercent + '%'"></span>):</span>
                        <span class="text-rose-400" x-text="'-₹' + Number(platformFee.toFixed(0)).toLocaleString('en-IN')"></span>
                    </div>
                    <div class="flex justify-between pt-2 border-t border-slate-800 font-bold text-white">
                        <span>Direct UPI Payout:</span>
                        <span class="text-emerald-400">Within 24 Hours</span>
                    </div>
                </div>

                <a href="{{ route('register') }}" class="block w-full text-center py-3 bg-[#6342e8] hover:bg-[#5534dc] text-white rounded-full text-xs font-black shadow-md transition hover:scale-105">
                    Start Hosting Now →
                </a>
            </div>

        </div>

    </div>
</section>

<!-- NEW SECTION: Modern Technology Stack & Security Pillars -->
<section class="py-16 bg-white border-t border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-xl mx-auto mb-12">
            <span class="inline-flex items-center space-x-2 px-3.5 py-1.5 rounded-full bg-slate-100 text-slate-700 text-xs font-bold tracking-wide mb-2">
                <i class="fa-solid fa-layer-group text-[#6342e8]"></i>
                <span>ENTERPRISE ARCHITECTURE</span>
            </span>
            <h3 class="text-2xl font-black text-slate-900 font-display">Engineered with Production-Grade Tools</h3>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 text-center hover-lift transition">
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-lg mx-auto mb-2">
                    <i class="fa-solid fa-credit-card"></i>
                </div>
                <h4 class="text-xs font-bold text-slate-900">Razorpay UPI</h4>
                <p class="text-[10px] text-slate-400 mt-0.5">Automated webhooks & 256-bit encryption</p>
            </div>

            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 text-center hover-lift transition">
                <div class="w-10 h-10 rounded-xl bg-purple-50 text-[#6342e8] flex items-center justify-center text-lg mx-auto mb-2">
                    <i class="fa-solid fa-envelope"></i>
                </div>
                <h4 class="text-xs font-bold text-slate-900">Brevo REST API</h4>
                <p class="text-[10px] text-slate-400 mt-0.5">Sub-second transactional ticket delivery</p>
            </div>

            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 text-center hover-lift transition">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg mx-auto mb-2">
                    <i class="fa-solid fa-camera"></i>
                </div>
                <h4 class="text-xs font-bold text-slate-900">HTML5 QR Engine</h4>
                <p class="text-[10px] text-slate-400 mt-0.5">Zero-app camera admission with chime</p>
            </div>

            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 text-center hover-lift transition">
                <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-lg mx-auto mb-2">
                    <i class="fa-solid fa-database"></i>
                </div>
                <h4 class="text-xs font-bold text-slate-900">MySQL 8 Row Locking</h4>
                <p class="text-[10px] text-slate-400 mt-0.5">ACID guarantees prevent overselling</p>
            </div>
        </div>
    </div>
</section>

<!-- Call to action banner -->
<section class="py-16 bg-slate-50 border-t border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center" data-aos="zoom-in">
        <h3 class="text-2xl sm:text-3xl font-black font-display text-slate-900">Experience the Difference with EventHub</h3>
        <p class="text-xs sm:text-sm text-slate-500 max-w-lg mx-auto mt-2">
            Whether attending your favorite concert or hosting an international tech conference, we have you covered.
        </p>
        <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
            <a href="{{ route('events.index') }}" class="px-7 py-3 bg-[#6342e8] hover:bg-[#5534dc] text-white rounded-full text-xs font-bold shadow-md shadow-[#6342e8]/20 transition">
                Explore Events Calendar
            </a>
            <a href="{{ route('organizer.dashboard') }}" class="px-7 py-3 bg-white hover:bg-slate-100 text-slate-800 border border-slate-200 rounded-full text-xs font-bold transition">
                Organizer Portal
            </a>
        </div>
    </div>
</section>
@endsection
