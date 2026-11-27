@extends('layouts.organizer')

@section('title', 'Organizer Sales & Earnings — EventHub')
@section('page-title', 'Creator Dashboard & Sales')

@section('content')
<div class="space-y-8 max-w-6xl">

    <!-- KPI Metric Cards Row -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        
        <!-- Total Gross Ticket Sales -->
        <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs flex items-center space-x-4">
            <div class="w-12 h-12 rounded-2xl bg-purple-50 text-[#6342e8] flex items-center justify-center text-xl shrink-0">
                <i class="fa-solid fa-indian-rupee-sign"></i>
            </div>
            <div>
                <span class="text-2xl font-black text-slate-900 font-display block">₹{{ number_format($grossSales, 2) }}</span>
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Gross Sales</span>
            </div>
        </div>

        <!-- Net Earnings after platform fee -->
        <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs flex items-center space-x-4">
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl shrink-0">
                <i class="fa-solid fa-chart-line"></i>
            </div>
            <div>
                <span class="text-2xl font-black text-emerald-600 font-display block">₹{{ number_format($netEarnings, 2) }}</span>
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Net Earnings (-{{ $platformFeePercent }}%)</span>
            </div>
        </div>

        <!-- Available Balance -->
        <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs flex items-center space-x-4">
            <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl shrink-0">
                <i class="fa-solid fa-wallet"></i>
            </div>
            <div>
                <span class="text-2xl font-black text-slate-900 font-display block">₹{{ number_format($availableBalance, 2) }}</span>
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Available for Payout</span>
            </div>
        </div>

        <!-- Total Passes Sold -->
        <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs flex items-center space-x-4">
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl shrink-0">
                <i class="fa-solid fa-ticket"></i>
            </div>
            <div>
                <span class="text-2xl font-black text-slate-900 font-display block">{{ $totalTicketsSold }}</span>
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Passes Sold</span>
            </div>
        </div>

    </div>

    <!-- Payout Prompt & Quick Actions -->
    <div class="p-6 rounded-3xl bg-gradient-to-r from-purple-50 via-indigo-50 to-white border border-brand-100 flex flex-col sm:flex-row items-center justify-between gap-4">
        <div class="flex items-center space-x-4">
            <div class="w-12 h-12 rounded-2xl bg-[#6342e8] text-white flex items-center justify-center text-xl shrink-0 shadow-md shadow-[#6342e8]/20">
                <i class="fa-solid fa-money-bill-transfer"></i>
            </div>
            <div>
                <h3 class="text-sm font-bold text-slate-900">Instant UPI & Bank Withdrawals Available</h3>
                <p class="text-xs text-slate-500 mt-0.5">
                    Your current withdrawable balance is <strong>₹{{ number_format($availableBalance, 2) }}</strong>. Withdraw directly to your GPay / PhonePe UPI ID.
                </p>
            </div>
        </div>

        <div class="shrink-0">
            <a href="{{ route('organizer.payouts.index') }}" class="px-6 py-2.5 bg-[#6342e8] hover:bg-[#5534dc] text-white rounded-full text-xs font-bold shadow-xs transition">
                Request Payout Now
            </a>
        </div>
    </div>

    <!-- Recent Sales Table -->
    <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-sm">
        <div class="flex items-center justify-between pb-4 mb-4 border-b border-slate-100">
            <h3 class="text-base font-bold text-slate-900 font-display">Recent Ticket Sales for Your Events</h3>
            <a href="{{ route('organizer.events.index') }}" class="text-xs font-bold text-[#6342e8] hover:underline">
                View My Events →
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-slate-100 text-slate-400 font-bold uppercase tracking-wider">
                        <th class="pb-3">Reference</th>
                        <th class="pb-3">Event</th>
                        <th class="pb-3">Attendee</th>
                        <th class="pb-3">Quantity</th>
                        <th class="pb-3">Amount Paid (₹)</th>
                        <th class="pb-3">Gate Status</th>
                        <th class="pb-3">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($recentBookings as $booking)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3 font-mono font-bold text-[#6342e8]">{{ $booking->booking_reference }}</td>
                            <td class="py-3 font-bold text-slate-900">{{ $booking->event->title }}</td>
                            <td class="py-3 text-slate-700">{{ $booking->user->name }}</td>
                            <td class="py-3 font-bold text-slate-800">{{ $booking->ticket_quantity }}</td>
                            <td class="py-3 font-black text-emerald-600 font-display">
                                {{ $booking->total_price <= 0 ? 'Free' : '₹' . number_format($booking->total_price, 2) }}
                            </td>
                            <td class="py-3">
                                @if($booking->isCheckedIn())
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">Attended</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600">Pending</span>
                                @endif
                            </td>
                            <td class="py-3 text-slate-400">{{ $booking->created_at->format('M d, H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-8 text-slate-400 italic">
                                No ticket sales yet. Create and share your event to start earning!
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
