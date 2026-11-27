@extends('layouts.app')

@section('title', 'My Passes & E-Tickets — ' . \App\Models\Setting::get('brand_name', 'EventHub'))

@section('content')
<div class="py-10 min-h-screen bg-slate-50/50" x-data="{ tab: 'upcoming' }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8" data-aos="fade-down">
            <div>
                <nav class="flex items-center space-x-2 text-xs text-slate-400 mb-2">
                    <a href="{{ route('home') }}" class="hover:text-slate-600">Home</a>
                    <i class="fa-solid fa-chevron-right text-[10px]"></i>
                    <span class="text-slate-700 font-bold">Attendee Portal</span>
                </nav>
                <h1 class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tight font-display">My Bookings & Passes</h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">Access your verified digital tickets, download PDF boarding passes, or manage cancellations.</p>
            </div>
            
            <a href="{{ route('events.index') }}" 
               class="inline-flex items-center space-x-2 px-6 py-3 bg-[#6342e8] hover:bg-[#5534dc] text-white rounded-full text-xs font-bold shadow-md shadow-[#6342e8]/20 transition self-start sm:self-auto hover:scale-105">
                <i class="fa-solid fa-plus text-xs"></i>
                <span>Explore Events</span>
            </a>
        </div>

        <x-alert />

        <!-- Summary Stats Pills in Light Theme -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-10" data-aos="fade-up">
            <div class="bg-white p-5 rounded-3xl border border-slate-200/90 shadow-xs flex items-center space-x-4">
                <div class="w-12 h-12 rounded-2xl bg-purple-50 text-[#6342e8] flex items-center justify-center text-xl shrink-0">
                    <i class="fa-solid fa-ticket"></i>
                </div>
                <div>
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Upcoming Events</span>
                    <span class="text-2xl font-black text-slate-900 font-display">{{ $upcomingBookings->count() }} Passes</span>
                </div>
            </div>

            <div class="bg-white p-5 rounded-3xl border border-slate-200/90 shadow-xs flex items-center space-x-4">
                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl shrink-0">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
                <div>
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Completed & Attended</span>
                    <span class="text-2xl font-black text-slate-900 font-display">{{ $pastOrAttendedBookings->count() }} Events</span>
                </div>
            </div>

            <div class="bg-white p-5 rounded-3xl border border-slate-200/90 shadow-xs flex items-center space-x-4">
                <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl shrink-0">
                    <i class="fa-solid fa-indian-rupee-sign"></i>
                </div>
                <div>
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Official Currency</span>
                    <span class="text-2xl font-black text-slate-900 font-display">Indian Rupee (₹)</span>
                </div>
            </div>
        </div>

        <!-- Animated Filter Tabs -->
        <div class="flex items-center space-x-3 mb-8" data-aos="fade-up" data-aos-delay="100">
            <button @click="tab = 'upcoming'" 
                    :class="tab === 'upcoming' ? 'bg-[#6342e8] text-white shadow-md shadow-[#6342e8]/25' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200'"
                    class="py-2.5 px-5 rounded-full text-xs font-bold flex items-center space-x-2 transition duration-200">
                <i class="fa-solid fa-calendar-check text-xs"></i>
                <span>Upcoming Passes</span>
                <span class="ml-1.5 px-2 py-0.5 rounded-full text-[10px] font-black" :class="tab === 'upcoming' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600'">
                    {{ $upcomingBookings->count() }}
                </span>
            </button>

            <button @click="tab = 'past'" 
                    :class="tab === 'past' ? 'bg-[#6342e8] text-white shadow-md shadow-[#6342e8]/25' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200'"
                    class="py-2.5 px-5 rounded-full text-xs font-bold flex items-center space-x-2 transition duration-200">
                <i class="fa-solid fa-clock-rotate-left text-xs"></i>
                <span>Past & Attended</span>
                <span class="ml-1.5 px-2 py-0.5 rounded-full text-[10px] font-black" :class="tab === 'past' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600'">
                    {{ $pastOrAttendedBookings->count() }}
                </span>
            </button>
        </div>

        <!-- Upcoming Passes Panel -->
        <div x-show="tab === 'upcoming'" class="space-y-6">
            @forelse ($upcomingBookings as $booking)
                <div data-aos="fade-up" class="bg-white rounded-3xl p-6 sm:p-7 border border-slate-200/90 shadow-sm hover:border-purple-300 hover:shadow-xl hover:shadow-[#6342e8]/5 transition duration-300 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
                    
                    <div class="flex items-start space-x-5">
                        <img src="{{ $booking->event->banner_url }}" alt="{{ $booking->event->title }}" 
                             class="w-28 h-28 rounded-2xl object-cover shrink-0 hidden sm:block border border-slate-100 shadow-2xs">
                        
                        <div>
                            <div class="flex items-center space-x-2.5 mb-2">
                                <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    {{ ucfirst($booking->status) }}
                                </span>
                                <span class="text-xs font-mono font-bold text-slate-500 bg-slate-100 px-2.5 py-0.5 rounded-lg">
                                    {{ $booking->booking_reference }}
                                </span>
                            </div>

                            <h3 class="text-lg sm:text-xl font-black text-slate-900 hover:text-[#6342e8] transition font-display">
                                <a href="{{ route('events.show', $booking->event->slug) }}">
                                    {{ $booking->event->title }}
                                </a>
                            </h3>

                            <div class="flex flex-wrap items-center gap-x-5 gap-y-1 text-xs text-slate-500 mt-2 font-medium">
                                <span><i class="fa-regular fa-calendar text-[#6342e8] mr-1.5"></i>{{ $booking->event->event_date->format('M d, Y') }}</span>
                                <span><i class="fa-regular fa-clock text-[#6342e8] mr-1.5"></i>{{ \Carbon\Carbon::parse($booking->event->start_time)->format('g:i A') }}</span>
                                <span><i class="fa-solid fa-location-dot text-[#6342e8] mr-1.5"></i>{{ $booking->event->city }}, {{ $booking->event->venue }}</span>
                            </div>

                            <div class="mt-3.5 flex items-center space-x-3 text-xs">
                                <span class="font-bold text-slate-700">{{ $booking->ticket_quantity }} &times; Passes</span>
                                <span class="text-slate-300">&bull;</span>
                                <span class="font-black text-slate-900 text-sm">₹{{ number_format($booking->total_price, 2) }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Actions Bar -->
                    <div class="flex flex-wrap items-center gap-2.5 w-full md:w-auto justify-end pt-4 md:pt-0 border-t md:border-t-0 border-slate-100">
                        <a href="{{ route('bookings.ticket', $booking->booking_reference) }}" 
                           class="inline-flex items-center space-x-2 px-5 py-2.5 bg-[#6342e8] hover:bg-[#5534dc] text-white rounded-full text-xs font-bold shadow-md shadow-[#6342e8]/20 transition">
                            <i class="fa-solid fa-qrcode"></i>
                            <span>View Pass</span>
                        </a>

                        <a href="{{ route('bookings.pdf', $booking->booking_reference) }}" 
                           class="inline-flex items-center space-x-2 px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-full text-xs font-bold transition">
                            <i class="fa-solid fa-file-pdf text-rose-500"></i>
                            <span>PDF Ticket</span>
                        </a>

                        @if($booking->status === 'confirmed')
                            <form action="{{ route('bookings.cancel', $booking->id) }}" method="POST" 
                                  onsubmit="return confirm('Cancel this pass ({{ $booking->booking_reference }})? The seats will be released.');">
                                @csrf
                                <button type="submit" class="px-4 py-2.5 text-rose-600 hover:bg-rose-50 border border-rose-200 rounded-full text-xs font-bold transition">
                                    Cancel
                                </button>
                            </form>
                        @endif
                    </div>

                </div>
            @empty
                <div class="text-center py-20 bg-white rounded-3xl border border-dashed border-slate-200" data-aos="zoom-in">
                    <div class="w-16 h-16 rounded-2xl bg-purple-50 text-[#6342e8] mx-auto flex items-center justify-center text-2xl mb-4">
                        <i class="fa-solid fa-ticket"></i>
                    </div>
                    <h3 class="text-lg font-black text-slate-800 font-display">No upcoming passes found</h3>
                    <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">You don't have any active bookings right now. Explore our live calendar to book your next gathering!</p>
                    <a href="{{ route('events.index') }}" class="inline-block mt-4 px-6 py-2.5 bg-[#6342e8] text-white text-xs font-bold rounded-full shadow-md hover:bg-[#5534dc] transition">
                        Find Events
                    </a>
                </div>
            @endforelse
        </div>

        <!-- Past Passes Panel -->
        <div x-show="tab === 'past'" class="space-y-6" x-cloak>
            @forelse ($pastOrAttendedBookings as $booking)
                <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-sm opacity-90 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
                    <div class="flex items-start space-x-4">
                        <img src="{{ $booking->event->banner_url }}" alt="{{ $booking->event->title }}" 
                             class="w-20 h-20 rounded-2xl object-cover shrink-0 grayscale hidden sm:block border border-slate-100">
                        <div>
                            <div class="flex items-center space-x-2.5 mb-1.5">
                                <span class="px-3 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider {{ $booking->status === 'attended' ? 'bg-purple-50 text-[#6342e8] border border-purple-200' : ($booking->status === 'cancelled' ? 'bg-rose-50 text-rose-800 border border-rose-200' : 'bg-slate-100 text-slate-700') }}">
                                    {{ ucfirst($booking->status) }}
                                </span>
                                <span class="text-xs font-mono font-bold text-slate-400">
                                    {{ $booking->booking_reference }}
                                </span>
                            </div>

                            <h3 class="text-base font-bold text-slate-900 font-display">
                                {{ $booking->event->title }}
                            </h3>

                            <p class="text-xs text-slate-500 mt-1">
                                {{ $booking->event->event_date->format('M d, Y') }} &bull; {{ $booking->event->city }} &bull; Paid: ₹{{ number_format($booking->total_price, 2) }}
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center space-x-2">
                        <a href="{{ route('bookings.ticket', $booking->booking_reference) }}" 
                           class="inline-flex items-center space-x-1.5 px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-full text-xs font-bold transition">
                            <i class="fa-solid fa-receipt"></i>
                            <span>View Pass</span>
                        </a>
                        <a href="{{ route('bookings.pdf', $booking->booking_reference) }}" 
                           class="inline-flex items-center space-x-1.5 px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-full text-xs font-bold transition">
                            <i class="fa-solid fa-file-pdf text-rose-500"></i>
                            <span>PDF</span>
                        </a>
                    </div>
                </div>
            @empty
                <div class="text-center py-16 bg-white rounded-3xl border border-dashed border-slate-200">
                    <p class="text-sm font-bold text-slate-600">No past bookings found.</p>
                </div>
            @endforelse
        </div>

    </div>
</div>
@endsection
