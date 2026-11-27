@extends('layouts.app')

@section('title', 'Contact Us — ' . \App\Models\Setting::get('brand_name', 'EventHub') . ' | 24/7 Support Desk')

@section('content')
<!-- Contact Hero -->
<section class="relative pt-12 pb-16 overflow-hidden bg-gradient-to-b from-purple-50/50 via-white to-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        
        <div data-aos="fade-down" class="inline-flex items-center space-x-2.5 px-4 py-1.5 rounded-full bg-[#f4f0ff] border border-purple-100 text-[#6342e8] text-xs font-bold tracking-wide mb-6 shadow-xs animate-bounce-gentle">
            <span class="relative flex h-2 w-2">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
            </span>
            <span>SUPPORT DESK ONLINE &bull; AVG REPLY: 12 MINS</span>
        </div>

        <h1 data-aos="fade-up" data-aos-delay="100" class="text-4xl sm:text-6xl font-black text-slate-900 tracking-tight leading-[1.12] max-w-4xl mx-auto font-display">
            We're Here to Help You <span class="bg-gradient-to-r from-[#6342e8] via-purple-600 to-pink-500 bg-clip-text text-transparent">Every Step of the Way</span>
        </h1>

        <p data-aos="fade-up" data-aos-delay="200" class="mt-4 text-base sm:text-lg text-slate-600 max-w-xl mx-auto leading-relaxed">
            Have questions about booking tickets, QR verification, hosting an event, or withdrawal payouts? Reach out to our team in New Delhi.
        </p>

    </div>
</section>

<!-- Interactive Support Hub & Form Grid -->
<section class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <x-alert />

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
            
            <!-- Left Column: Contact Channels & Office Details (5 Cols) -->
            <div class="lg:col-span-5 space-y-4" data-aos="fade-right">
                
                <!-- Email Support Card -->
                <a href="mailto:{{ \App\Models\Setting::get('contact_email', 'support@eventhub.com') }}" 
                   class="group block p-6 rounded-3xl bg-slate-50/80 hover:bg-white border border-slate-200/80 hover:border-purple-300 hover:shadow-xl hover:shadow-[#6342e8]/10 transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 rounded-2xl bg-[#f4f0ff] group-hover:bg-[#6342e8] text-[#6342e8] group-hover:text-white flex items-center justify-center text-xl transition duration-300 shadow-xs">
                                <i class="fa-solid fa-envelope"></i>
                            </div>
                            <div>
                                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Direct Support</span>
                                <h4 class="text-sm font-bold text-slate-900 group-hover:text-[#6342e8] transition">Email Our Desk</h4>
                                <p class="text-xs text-slate-600 font-medium mt-0.5">
                                    {{ \App\Models\Setting::get('contact_email', 'support@eventhub.com') }}
                                </p>
                            </div>
                        </div>
                        <i class="fa-solid fa-arrow-right text-slate-400 group-hover:text-[#6342e8] group-hover:translate-x-1 transition transform text-xs"></i>
                    </div>
                </a>

                <!-- Phone Support Card -->
                <a href="tel:{{ \App\Models\Setting::get('contact_phone', '+91 98765 43210') }}" 
                   class="group block p-6 rounded-3xl bg-slate-50/80 hover:bg-white border border-slate-200/80 hover:border-emerald-300 hover:shadow-xl hover:shadow-emerald-500/10 transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 rounded-2xl bg-emerald-50 group-hover:bg-emerald-600 text-emerald-600 group-hover:text-white flex items-center justify-center text-xl transition duration-300 shadow-xs">
                                <i class="fa-solid fa-phone"></i>
                            </div>
                            <div>
                                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Toll-Free Helpline</span>
                                <h4 class="text-sm font-bold text-slate-900 group-hover:text-emerald-700 transition">Phone & WhatsApp</h4>
                                <p class="text-xs text-slate-600 font-medium mt-0.5">
                                    {{ \App\Models\Setting::get('contact_phone', '+91 98765 43210') }}
                                </p>
                            </div>
                        </div>
                        <i class="fa-solid fa-arrow-right text-slate-400 group-hover:text-emerald-600 group-hover:translate-x-1 transition transform text-xs"></i>
                    </div>
                </a>

                <!-- HQ Office Location Card -->
                <div class="p-6 rounded-3xl bg-slate-50/80 border border-slate-200/80 shadow-xs">
                    <div class="flex items-center space-x-4 mb-3">
                        <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl shrink-0">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Headquarters</span>
                            <h4 class="text-sm font-bold text-slate-900">New Delhi Campus</h4>
                        </div>
                    </div>
                    <p class="text-xs text-slate-600 leading-relaxed pl-16">
                        {{ \App\Models\Setting::get('contact_address', 'Connaught Place, New Delhi, India') }}
                    </p>
                </div>

                <!-- Live Hours Banner -->
                <div class="p-4 rounded-2xl bg-[#f4f0ff]/70 border border-brand-100 flex items-center space-x-3 text-xs text-[#6342e8]">
                    <i class="fa-regular fa-clock text-base"></i>
                    <p class="font-medium">
                        Support desk operates <strong>Monday – Saturday, 9:00 AM – 8:00 PM IST</strong> with 24/7 automated ticket assistance.
                    </p>
                </div>

            </div>

            <!-- Right Column: Interactive Contact Form (7 Cols) -->
            <div class="lg:col-span-7" data-aos="fade-left">
                <div class="bg-white rounded-3xl p-6 sm:p-10 border border-slate-200/90 shadow-xl shadow-slate-200/50 relative overflow-hidden">
                    
                    <div class="mb-6">
                        <h3 class="text-xl font-black text-slate-900 font-display">Send Our Support Desk a Message</h3>
                        <p class="text-xs text-slate-500 mt-1">Our executive desk responds to all messages within 2 hours.</p>
                    </div>

                    <form action="{{ route('contact.submit') }}" method="POST" class="space-y-4">
                        @csrf

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Your Name *</label>
                                <input type="text" name="name" required placeholder="e.g. Rahul Sharma" 
                                       value="{{ old('name', auth()->user()->name ?? '') }}"
                                       class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-900 focus:bg-white focus:border-[#6342e8] focus:outline-none">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Email Address *</label>
                                <input type="email" name="email" required placeholder="rahul@example.com" 
                                       value="{{ old('email', auth()->user()->email ?? '') }}"
                                       class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-900 focus:bg-white focus:border-[#6342e8] focus:outline-none">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Subject *</label>
                            <select name="subject" required class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-900 focus:bg-white focus:border-[#6342e8] focus:outline-none cursor-pointer">
                                <option value="Ticket Booking & QR Pass Inquiry">Ticket Booking & QR Pass Inquiry</option>
                                <option value="Host or List an Event on EventHub">Host or List an Event on EventHub</option>
                                <option value="Cancellation or Rescheduling Question">Cancellation or Rescheduling Question</option>
                                <option value="Corporate Sponsorship & Partnerships">Corporate Sponsorship & Partnerships</option>
                                <option value="Other Assistance">Other Assistance</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Your Message *</label>
                            <textarea rows="4" name="message" required placeholder="Describe your question, booking reference, or event requirements..." 
                                      class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-900 focus:bg-white focus:border-[#6342e8] focus:outline-none">{{ old('message') }}</textarea>
                        </div>

                        <div class="pt-2">
                            <button type="submit" 
                                    class="w-full sm:w-auto px-8 py-3.5 rounded-full text-xs font-bold text-white bg-[#6342e8] hover:bg-[#5534dc] shadow-md shadow-[#6342e8]/25 transition duration-200 flex items-center justify-center space-x-2">
                                <span>Send Direct Message</span>
                                <i class="fa-solid fa-paper-plane text-[10px]"></i>
                            </button>
                        </div>
                    </form>

                </div>
            </div>

        </div>

    </div>
</section>

<!-- Frequently Asked Questions Accordion -->
<section class="py-16 bg-slate-50 border-t border-slate-100" x-data="{ active: null }">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center mb-12">
            <span class="inline-block px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-widest bg-brand-50 text-[#6342e8]">
                Common Questions
            </span>
            <h3 class="text-2xl sm:text-3xl font-black font-display text-slate-900 mt-2">Frequently Asked Questions</h3>
        </div>

        <div class="space-y-3">
            <!-- FAQ 1 -->
            <div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-xs">
                <button type="button" @click="active = (active === 1 ? null : 1)" 
                        class="w-full px-6 py-4 text-left flex items-center justify-between text-xs font-bold text-slate-900 focus:outline-none">
                    <span>How do I present my ticket at the venue?</span>
                    <i class="fa-solid text-slate-400 transition transform" :class="active === 1 ? 'fa-minus' : 'fa-plus'"></i>
                </button>
                <div x-show="active === 1" x-collapse class="px-6 pb-4 text-xs text-slate-500 leading-relaxed border-t border-slate-100 pt-3">
                    You can show your digital pass directly on your mobile screen from your EventHub account or download the official printable PDF ticket. The venue gate staff will scan your unique QR code using the EventHub live camera scanner for immediate entry.
                </div>
            </div>

            <!-- FAQ 2 -->
            <div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-xs">
                <button type="button" @click="active = (active === 2 ? null : 2)" 
                        class="w-full px-6 py-4 text-left flex items-center justify-between text-xs font-bold text-slate-900 focus:outline-none">
                    <span>What payment methods are supported in India?</span>
                    <i class="fa-solid text-slate-400 transition transform" :class="active === 2 ? 'fa-minus' : 'fa-plus'"></i>
                </button>
                <div x-show="active === 2" x-collapse class="px-6 pb-4 text-xs text-slate-500 leading-relaxed border-t border-slate-100 pt-3">
                    We accept all major Indian payment methods powered by Razorpay: UPI (Google Pay, PhonePe, Paytm, BHIM), NetBanking across 50+ Indian banks, Credit/Debit Cards (Visa, MasterCard, RuPay), and corporate credit lines.
                </div>
            </div>

            <!-- FAQ 3 -->
            <div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-xs">
                <button type="button" @click="active = (active === 3 ? null : 3)" 
                        class="w-full px-6 py-4 text-left flex items-center justify-between text-xs font-bold text-slate-900 focus:outline-none">
                    <span>Can I cancel a booking and receive a refund?</span>
                    <i class="fa-solid text-slate-400 transition transform" :class="active === 3 ? 'fa-minus' : 'fa-plus'"></i>
                </button>
                <div x-show="active === 3" x-collapse class="px-6 pb-4 text-xs text-slate-500 leading-relaxed border-t border-slate-100 pt-3">
                    Yes! You can cancel any confirmed booking prior to the event check-in directly from your "My Passes" dashboard with 1-click. Tickets already scanned at the venue gate cannot be cancelled.
                </div>
            </div>

            <!-- FAQ 4 -->
            <div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-xs">
                <button type="button" @click="active = (active === 4 ? null : 4)" 
                        class="w-full px-6 py-4 text-left flex items-center justify-between text-xs font-bold text-slate-900 focus:outline-none">
                    <span>How can I become an organizer and sell tickets?</span>
                    <i class="fa-solid text-slate-400 transition transform" :class="active === 4 ? 'fa-minus' : 'fa-plus'"></i>
                </button>
                <div x-show="active === 4" x-collapse class="px-6 pb-4 text-xs text-slate-500 leading-relaxed border-t border-slate-100 pt-3">
                    Register an organizer account or log into your dashboard to access the Organizer Hub. You can configure multi-tier passes, track sales in real-time, view attendee rosters, and request direct UPI payouts.
                </div>
            </div>
        </div>

    </div>
</section>

<!-- NEW SECTION: Regional Office Hubs & Campus Locations -->
<section class="py-16 bg-white border-t border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-xl mx-auto mb-12">
            <span class="inline-flex items-center space-x-2 px-3.5 py-1.5 rounded-full bg-slate-100 text-slate-700 text-xs font-bold tracking-wide mb-2">
                <i class="fa-solid fa-building text-[#6342e8]"></i>
                <span>REGIONAL CAMPUSES</span>
            </span>
            <h3 class="text-2xl font-black text-slate-900 font-display">Visit Us in Top Indian Metro Hubs</h3>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Delhi -->
            <div class="p-6 rounded-3xl bg-slate-50 border border-slate-200/80 hover-lift transition">
                <div class="w-10 h-10 rounded-xl bg-purple-50 text-[#6342e8] flex items-center justify-center text-lg mb-3">
                    <i class="fa-solid fa-location-dot"></i>
                </div>
                <h4 class="text-sm font-bold text-slate-900">New Delhi Headquarters</h4>
                <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                    Connaught Place, Central Delhi &bull; Open Mon-Sat 9AM - 8PM
                </p>
                <span class="inline-block mt-3 text-[10px] font-bold text-[#6342e8] uppercase">Core Corporate & Legal</span>
            </div>

            <!-- Mumbai -->
            <div class="p-6 rounded-3xl bg-slate-50 border border-slate-200/80 hover-lift transition">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg mb-3">
                    <i class="fa-solid fa-city"></i>
                </div>
                <h4 class="text-sm font-bold text-slate-900">Mumbai Operations Hub</h4>
                <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                    BKC, Bandra East, Mumbai &bull; Open Mon-Sat 9AM - 8PM
                </p>
                <span class="inline-block mt-3 text-[10px] font-bold text-emerald-600 uppercase">Creator Partnerships & Gigs</span>
            </div>

            <!-- Bengaluru -->
            <div class="p-6 rounded-3xl bg-slate-50 border border-slate-200/80 hover-lift transition">
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-lg mb-3">
                    <i class="fa-solid fa-code"></i>
                </div>
                <h4 class="text-sm font-bold text-slate-900">Bengaluru Tech Campus</h4>
                <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                    100 Feet Rd, Indiranagar, Bengaluru &bull; Open 24/7
                </p>
                <span class="inline-block mt-3 text-[10px] font-bold text-blue-600 uppercase">Engineering & Gate Hardware</span>
            </div>
        </div>
    </div>
</section>
@endsection
