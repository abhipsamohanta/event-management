@extends('layouts.app')

@section('title', 'About Us — ' . \App\Models\Setting::get('brand_name', 'EventHub') . ' | India\'s Premier Live Event Platform')

@section('content')
<!-- About Hero -->
<section class="relative pt-12 pb-20 overflow-hidden bg-gradient-to-b from-purple-50/50 via-white to-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        
        <div data-aos="fade-down" class="inline-flex items-center space-x-2 px-3.5 py-1.5 rounded-full bg-[#f4f0ff] text-[#6342e8] text-xs font-bold tracking-wide mb-6">
            <span class="w-2 h-2 rounded-full bg-[#6342e8] animate-pulse"></span>
            <span>OUR MISSION & STORY</span>
        </div>

        <h1 data-aos="fade-up" data-aos-delay="100" class="text-4xl sm:text-6xl font-black text-slate-900 tracking-tight leading-[1.12] max-w-4xl mx-auto font-display">
            Bringing People Together Through <span class="bg-gradient-to-r from-[#6342e8] via-purple-600 to-pink-500 bg-clip-text text-transparent">Unforgettable Moments</span>
        </h1>

        <p data-aos="fade-up" data-aos-delay="200" class="mt-6 text-base sm:text-lg text-slate-600 max-w-2xl mx-auto leading-relaxed">
            EventHub was built to transform how India discovers, books, and experiences live events. From stadium concerts and tech summits to intimate workshops and cultural festivals.
        </p>

    </div>
</section>

<!-- Live Platform Numbers Strip -->
<section class="py-12 bg-white border-y border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-6">
            
            <div data-aos="fade-up" data-aos-delay="100" class="p-6 rounded-3xl bg-slate-50/70 border border-slate-200/70 text-center">
                <span class="text-3xl sm:text-4xl font-black text-slate-900 font-display block">{{ $stats['total_events'] }}+</span>
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider mt-1 block">Live & Past Events</span>
            </div>

            <div data-aos="fade-up" data-aos-delay="200" class="p-6 rounded-3xl bg-purple-50/70 border border-purple-100 text-center">
                <span class="text-3xl sm:text-4xl font-black text-[#6342e8] font-display block">{{ $stats['total_attendees'] }}+</span>
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider mt-1 block">Passes Issued in ₹</span>
            </div>

            <div data-aos="fade-up" data-aos-delay="300" class="p-6 rounded-3xl bg-emerald-50/70 border border-emerald-100 text-center">
                <span class="text-3xl sm:text-4xl font-black text-emerald-600 font-display block">100%</span>
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider mt-1 block">Verified QR Entry</span>
            </div>

            <div data-aos="fade-up" data-aos-delay="400" class="p-6 rounded-3xl bg-amber-50/70 border border-amber-100 text-center">
                <span class="text-3xl sm:text-4xl font-black text-amber-500 font-display block">{{ $stats['total_cities'] }}+</span>
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider mt-1 block">Indian Hub Cities</span>
            </div>

        </div>
    </div>
</section>

<!-- Company Vision & Core Values -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            
            <div class="lg:col-span-6 space-y-6" data-aos="fade-right">
                <span class="inline-block px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-widest bg-brand-50 text-[#6342e8]">
                    Why EventHub Exists
                </span>
                <h2 class="text-3xl sm:text-4xl font-black text-slate-900 font-display tracking-tight leading-tight">
                    Ticketing Designed for Transparency, Speed, and Zero Friction
                </h2>
                <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                    {{ \App\Models\Setting::get('about_description', 'EventHub is your ultimate gateway to concerts, technology summits, festive carnivals, and hands-on workshops across India. Book verified digital passes in Indian Rupees (₹) with instant QR codes.') }}
                </p>
                <p class="text-sm text-slate-500 leading-relaxed">
                    We eliminated exorbitant convenience surcharges, clunky booking steps, and confusing exchange rates. Every ticket is priced transparently in Indian Rupees (₹), verified on arrival with instant camera QR scanning, and backed by automated concurrency safety.
                </p>

                <div class="pt-2 flex flex-wrap gap-3">
                    <a href="{{ route('events.index') }}" class="px-6 py-3 bg-[#6342e8] hover:bg-[#5534dc] text-white rounded-full text-xs font-bold shadow-md shadow-[#6342e8]/20 transition">
                        Explore Live Events →
                    </a>
                    <a href="{{ route('features') }}" class="px-6 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-full text-xs font-bold transition">
                        Platform Features
                    </a>
                </div>
            </div>

            <div class="lg:col-span-6" data-aos="fade-left">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="p-6 rounded-3xl bg-slate-50 border border-slate-200/80 shadow-xs space-y-3">
                        <div class="w-12 h-12 rounded-2xl bg-[#f4f0ff] text-[#6342e8] flex items-center justify-center text-xl">
                            <i class="fa-solid fa-bolt"></i>
                        </div>
                        <h4 class="text-sm font-bold text-slate-900">Instant Booking</h4>
                        <p class="text-xs text-slate-500 leading-relaxed">Book seats in 3 clicks with Razorpay UPI, GPay, PhonePe, or cards.</p>
                    </div>

                    <div class="p-6 rounded-3xl bg-slate-50 border border-slate-200/80 shadow-xs space-y-3">
                        <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl">
                            <i class="fa-solid fa-qrcode"></i>
                        </div>
                        <h4 class="text-sm font-bold text-slate-900">Digital Pass & PDF</h4>
                        <p class="text-xs text-slate-500 leading-relaxed">Instant QR pass, email dispatch via Brevo, and official printable PDF tickets.</p>
                    </div>

                    <div class="p-6 rounded-3xl bg-slate-50 border border-slate-200/80 shadow-xs space-y-3">
                        <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl">
                            <i class="fa-solid fa-shield-halved"></i>
                        </div>
                        <h4 class="text-sm font-bold text-slate-900">Zero Overselling</h4>
                        <p class="text-xs text-slate-500 leading-relaxed">Database row-locking ensures fair allocation even during viral event rushes.</p>
                    </div>

                    <div class="p-6 rounded-3xl bg-slate-50 border border-slate-200/80 shadow-xs space-y-3">
                        <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl">
                            <i class="fa-solid fa-store"></i>
                        </div>
                        <h4 class="text-sm font-bold text-slate-900">Multi-Vendor Hub</h4>
                        <p class="text-xs text-slate-500 leading-relaxed">Independent creators host events and withdraw earnings directly to UPI.</p>
                    </div>
                </div>
            </div>

        </div>

    </div>
</section>

<!-- NEW SECTION: Platform Milestones & Journey Timeline -->
<section class="py-20 bg-slate-50/70 border-t border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center max-w-2xl mx-auto mb-16">
            <span class="inline-flex items-center space-x-2 px-3.5 py-1.5 rounded-full bg-[#f4f0ff] text-[#6342e8] text-xs font-bold tracking-wide mb-3">
                <i class="fa-solid fa-clock-rotate-left"></i>
                <span>OUR EVOLUTION</span>
            </span>
            <h2 class="text-3xl sm:text-4xl font-black text-slate-900 font-display">
                Building India's Modern Live Event Engine
            </h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-2">
                How we engineered a high-throughput, fraud-proof ticketing system tailored for Indian payments.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div data-aos="fade-up" data-aos-delay="100" class="p-8 rounded-3xl bg-white border border-slate-200/80 shadow-xs hover-lift transition">
                <span class="text-xs font-black text-[#6342e8] uppercase tracking-wider block mb-2">Phase 1 &bull; 2024</span>
                <h4 class="text-lg font-bold text-slate-900 font-display mb-2">Rupee (₹) Architecture & Razorpay</h4>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Built the zero-surcharge engine natively supporting Indian UPI, GPay, PhonePe, NetBanking, and DomPDF printable boarding passes.
                </p>
            </div>

            <div data-aos="fade-up" data-aos-delay="200" class="p-8 rounded-3xl bg-white border border-slate-200/80 shadow-xs hover-lift transition">
                <span class="text-xs font-black text-emerald-600 uppercase tracking-wider block mb-2">Phase 2 &bull; 2025</span>
                <h4 class="text-lg font-bold text-slate-900 font-display mb-2">Browser Camera Gate Scanner</h4>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Engineered browser-based QR camera check-ins with duplicate prevention and audio feedback, eliminating expensive gate hardware rentals.
                </p>
            </div>

            <div data-aos="fade-up" data-aos-delay="300" class="p-8 rounded-3xl bg-white border border-slate-200/80 shadow-xs hover-lift transition">
                <span class="text-xs font-black text-purple-600 uppercase tracking-wider block mb-2">Phase 3 & 4 &bull; 2026</span>
                <h4 class="text-lg font-bold text-slate-900 font-display mb-2">Brevo Emails & Multi-Vendor Hub</h4>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Integrated real-time transactional email delivery via Brevo REST API, multi-tier passes, dynamic coupons, and direct UPI creator payouts.
                </p>
            </div>
        </div>

    </div>
</section>

<!-- NEW SECTION: Core Values Grid -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="p-6 rounded-3xl bg-purple-50/50 border border-purple-100 space-y-3">
                <div class="w-10 h-10 rounded-xl bg-[#6342e8] text-white flex items-center justify-center text-sm shadow-xs">
                    <i class="fa-solid fa-eye"></i>
                </div>
                <h4 class="text-sm font-bold text-slate-900">Radical Pricing</h4>
                <p class="text-xs text-slate-500 leading-relaxed">What you see is what you pay in Indian Rupees (₹). Zero mystery charges at checkout.</p>
            </div>

            <div class="p-6 rounded-3xl bg-emerald-50/50 border border-emerald-100 space-y-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center text-sm shadow-xs">
                    <i class="fa-solid fa-lock"></i>
                </div>
                <h4 class="text-sm font-bold text-slate-900">Anti-Scalping QR</h4>
                <p class="text-xs text-slate-500 leading-relaxed">Every digital pass is tied to a cryptographically validated QR token with single-use verification.</p>
            </div>

            <div class="p-6 rounded-3xl bg-blue-50/50 border border-blue-100 space-y-3">
                <div class="w-10 h-10 rounded-xl bg-blue-600 text-white flex items-center justify-center text-sm shadow-xs">
                    <i class="fa-solid fa-bolt"></i>
                </div>
                <h4 class="text-sm font-bold text-slate-900">Creator UPI Payouts</h4>
                <p class="text-xs text-slate-500 leading-relaxed">Organizers withdraw proceeds directly to their verified UPI handles with 24-hour settlements.</p>
            </div>

            <div class="p-6 rounded-3xl bg-amber-50/50 border border-amber-100 space-y-3">
                <div class="w-10 h-10 rounded-xl bg-amber-500 text-white flex items-center justify-center text-sm shadow-xs">
                    <i class="fa-solid fa-leaf"></i>
                </div>
                <h4 class="text-sm font-bold text-slate-900">100% Paperless</h4>
                <p class="text-xs text-slate-500 leading-relaxed">Digital wallet passes, SMS alerts, and email dispatches saving paper at thousands of venue doors.</p>
            </div>
        </div>
    </div>
</section>

<!-- Call to action banner -->
<section class="py-16 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-gradient-to-r from-[#6342e8] via-purple-700 to-[#5534dc] rounded-3xl p-8 sm:p-14 text-white shadow-xl shadow-[#6342e8]/20 text-center relative overflow-hidden" data-aos="zoom-in">
            <h3 class="text-2xl sm:text-4xl font-black font-display tracking-tight">Ready to Experience Live Events in India?</h3>
            <p class="text-sm text-purple-100 max-w-xl mx-auto mt-3">
                Join thousands of music lovers, developers, and festival goers. Browse our calendar of upcoming events today.
            </p>
            <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
                <a href="{{ route('events.index') }}" class="px-8 py-3.5 bg-white text-[#6342e8] hover:bg-slate-50 rounded-full text-xs font-bold shadow-md transition">
                    Browse All Events
                </a>
                <a href="{{ route('contact') }}" class="px-8 py-3.5 bg-white/10 hover:bg-white/20 text-white rounded-full text-xs font-bold border border-white/20 transition">
                    Contact Us
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
