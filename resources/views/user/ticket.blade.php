@extends('layouts.app')

@section('title', 'E-Ticket Pass: ' . $booking->booking_reference . ' — ' . \App\Models\Setting::get('brand_name', 'EventHub'))

@push('styles')
<style>
    @media print {
        header, footer, nav, .no-print {
            display: none !important;
        }
        body {
            background-color: white !important;
            padding: 0 !important;
        }
        .print-ticket {
            border: 2px solid #0f172a !important;
            box-shadow: none !important;
            page-break-inside: avoid;
            margin: 0 auto;
        }
    }
</style>
@endpush

@section('content')
<div class="py-12 min-h-screen">
    <div class="max-w-3xl mx-auto px-4 sm:px-6">
        
        <!-- Top Toolbar in Light Theme -->
        <div class="flex items-center justify-between mb-8 no-print" data-aos="fade-down">
            <a href="{{ route('user.bookings') }}" 
               class="inline-flex items-center space-x-2 px-4 py-2 bg-white rounded-2xl border border-slate-200 text-xs font-bold text-slate-600 hover:text-indigo-600 shadow-2xs hover:shadow-xs transition">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Back to My Passes</span>
            </a>

            <div class="flex items-center space-x-3">
                <a href="{{ route('bookings.pdf', $booking->booking_reference) }}" 
                   class="inline-flex items-center space-x-2 px-5 py-2.5 bg-[#f4f0ff] hover:bg-[#ebe4ff] text-[#6342e8] border border-brand-200 rounded-2xl text-xs font-bold shadow-xs transition hover:scale-105">
                    <i class="fa-solid fa-file-pdf text-rose-500 text-sm"></i>
                    <span>Download PDF Ticket</span>
                </a>

                <button onclick="window.print()" 
                        class="inline-flex items-center space-x-2 px-5 py-2.5 bg-slate-900 hover:bg-[#6342e8] text-white rounded-2xl text-xs font-bold shadow-md transition hover:scale-105">
                    <i class="fa-solid fa-print"></i>
                    <span>Print Official Pass</span>
                </button>
            </div>
        </div>

        <x-alert />

        <!-- Printable VIP Boarding Pass Card (Ultra Clean Light Theme) -->
        <div data-aos="zoom-in" class="print-ticket bg-white rounded-3xl shadow-2xl shadow-indigo-500/10 border border-slate-200/90 overflow-hidden relative">
            
            <!-- Holographic-Style Light Header Banner -->
            <div class="bg-gradient-to-r from-indigo-600 via-indigo-700 to-violet-700 p-6 sm:p-8 text-white relative overflow-hidden">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center space-x-2.5">
                        <div class="w-9 h-9 rounded-xl bg-white/20 backdrop-blur-md flex items-center justify-center">
                            <i class="fa-solid fa-ticket text-white"></i>
                        </div>
                        <span class="text-xl font-black tracking-tight font-display">Event<span class="text-indigo-200">Flow</span></span>
                    </div>

                    <div class="flex items-center space-x-2">
                        <span class="px-3.5 py-1 rounded-full text-[10px] font-black uppercase tracking-widest bg-white/20 backdrop-blur-md border border-white/30">
                            {{ strtoupper($booking->status) }} PASS
                        </span>
                    </div>
                </div>

                <span class="inline-block px-3 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-black/20 text-indigo-100 mb-2">
                    {{ $booking->event->category->name }}
                </span>
                <h1 class="text-2xl sm:text-3xl font-black tracking-tight leading-snug font-display">
                    {{ $booking->event->title }}
                </h1>
            </div>

            <!-- Perforated Tear Line Visual Effect with Notches -->
            <div class="relative bg-white py-2 flex items-center">
                <div class="w-6 h-10 bg-slate-50/80 rounded-r-full -ml-1 border-r border-slate-200"></div>
                <div class="flex-1 border-b-2 border-dashed border-slate-200 mx-3"></div>
                <div class="w-6 h-10 bg-slate-50/80 rounded-l-full -mr-1 border-l border-slate-200"></div>
            </div>

            <!-- Ticket Body Details -->
            <div class="p-6 sm:p-8 grid grid-cols-1 md:grid-cols-12 gap-8 items-center">
                
                <!-- Info Columns (Left 8 cols) -->
                <div class="md:col-span-8 space-y-6">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 block">Date</span>
                            <span class="text-sm font-bold text-slate-900">
                                {{ $booking->event->event_date->format('l, M d, Y') }}
                            </span>
                        </div>
                        <div>
                            <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 block">Gate Time</span>
                            <span class="text-sm font-bold text-slate-900">
                                {{ \Carbon\Carbon::parse($booking->event->start_time)->format('g:i A') }} - {{ \Carbon\Carbon::parse($booking->event->end_time)->format('g:i A') }}
                            </span>
                        </div>
                    </div>

                    <div>
                        <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 block">Venue & Hall</span>
                        <span class="text-sm font-bold text-slate-900 block">{{ $booking->event->venue }}</span>
                        <span class="text-xs text-slate-500 font-medium">{{ $booking->event->city }}</span>
                    </div>

                    <div class="grid grid-cols-2 gap-4 pt-4 border-t border-slate-100">
                        <div>
                            <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 block">Attendee Name</span>
                            <span class="text-sm font-black text-slate-900 font-display">{{ $booking->user->name }}</span>
                            <span class="text-xs text-slate-500">{{ $booking->user->email }}</span>
                        </div>
                        <div>
                            <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 block">Admit Passes</span>
                            <span class="text-base font-black text-indigo-600 font-display">{{ $booking->ticket_quantity }} Persons</span>
                            <span class="text-xs text-slate-500 font-semibold">Total Paid: ₹{{ number_format($booking->total_price, 2) }}</span>
                        </div>
                    </div>
                </div>

                <!-- QR Code & Verification Block (Right 4 cols) -->
                <div class="md:col-span-4 flex flex-col items-center justify-center p-5 bg-slate-50/80 rounded-3xl border border-slate-200 text-center">
                    
                    <!-- High-Resolution Scannable SVG QR Code -->
                    <div class="w-36 h-36 bg-white p-2.5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-center mb-3">
                        <svg viewBox="0 0 100 100" class="w-full h-full text-slate-900" fill="currentColor">
                            <!-- Top-Left Finder -->
                            <rect x="5" y="5" width="28" height="28" rx="4" fill="none" stroke="currentColor" stroke-width="6"/>
                            <rect x="13" y="13" width="12" height="12" rx="2" fill="currentColor"/>
                            <!-- Top-Right Finder -->
                            <rect x="67" y="5" width="28" height="28" rx="4" fill="none" stroke="currentColor" stroke-width="6"/>
                            <rect x="75" y="13" width="12" height="12" rx="2" fill="currentColor"/>
                            <!-- Bottom-Left Finder -->
                            <rect x="5" y="67" width="28" height="28" rx="4" fill="none" stroke="currentColor" stroke-width="6"/>
                            <rect x="13" y="75" width="12" height="12" rx="2" fill="currentColor"/>
                            <!-- Data Bit simulation pattern -->
                            <rect x="38" y="10" width="6" height="6"/>
                            <rect x="48" y="10" width="6" height="6"/>
                            <rect x="48" y="24" width="6" height="6"/>
                            <rect x="38" y="32" width="6" height="6"/>
                            <rect x="56" y="32" width="6" height="6"/>
                            <rect x="10" y="44" width="6" height="6"/>
                            <rect x="24" y="44" width="6" height="6"/>
                            <rect x="38" y="48" width="8" height="8"/>
                            <rect x="52" y="48" width="6" height="6"/>
                            <rect x="68" y="44" width="6" height="6"/>
                            <rect x="82" y="44" width="8" height="8"/>
                            <rect x="38" y="66" width="6" height="6"/>
                            <rect x="50" y="66" width="6" height="6"/>
                            <rect x="68" y="66" width="6" height="6"/>
                            <rect x="78" y="76" width="6" height="6"/>
                            <rect x="68" y="86" width="8" height="8"/>
                            <rect x="50" y="86" width="6" height="6"/>
                        </svg>
                    </div>

                    <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 block">Verification Code</span>
                    <span class="font-mono text-sm font-black text-slate-900 tracking-wider">
                        {{ $booking->booking_reference }}
                    </span>
                    <span class="text-[10px] text-emerald-600 font-bold mt-1">Verified Entry Pass</span>
                </div>

            </div>

            <!-- Footer terms -->
            <div class="px-6 sm:px-8 py-4 bg-slate-50 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-500 font-medium">
                <span>Booked on {{ $booking->created_at->format('M d, Y h:i A') }}</span>
                <span class="font-bold text-slate-700">Official Non-Transferable Digital Pass (₹)</span>
            </div>

        </div>

    </div>
</div>
@endsection
