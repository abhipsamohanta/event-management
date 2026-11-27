@extends('layouts.organizer')

@section('title', 'Attendee List — ' . $event->title)
@section('page-title', 'Attendee Roster: ' . $event->title)

@section('content')
<div class="space-y-6 max-w-6xl">

    <div class="flex items-center justify-between">
        <a href="{{ route('organizer.events.index') }}" class="text-xs font-bold text-slate-600 hover:text-[#6342e8] flex items-center space-x-1.5">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Back to My Events</span>
        </a>
        <span class="text-xs font-bold text-slate-500">
            Total Attendees: {{ $bookings->total() }}
        </span>
    </div>

    <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-slate-100 text-slate-400 font-bold uppercase tracking-wider">
                        <th class="pb-3 pl-2">Reference</th>
                        <th class="pb-3">Attendee Name</th>
                        <th class="pb-3">Email & Phone</th>
                        <th class="pb-3">Passes</th>
                        <th class="pb-3">Tier</th>
                        <th class="pb-3">Amount (₹)</th>
                        <th class="pb-3">Gate Status</th>
                        <th class="pb-3 text-right pr-2">Booked Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($bookings as $booking)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3.5 pl-2 font-mono font-bold text-[#6342e8]">
                                {{ $booking->booking_reference }}
                            </td>
                            <td class="py-3.5 font-bold text-slate-900">
                                {{ $booking->user->name }}
                            </td>
                            <td class="py-3.5 text-slate-600">
                                {{ $booking->user->email }}<br>
                                <span class="text-[10px] text-slate-400">{{ $booking->user->phone ?: 'No phone' }}</span>
                            </td>
                            <td class="py-3.5 font-bold text-slate-800">
                                {{ $booking->ticket_quantity }}
                            </td>
                            <td class="py-3.5 text-slate-600">
                                {{ $booking->ticketTier ? $booking->ticketTier->name : 'General' }}
                            </td>
                            <td class="py-3.5 font-black text-emerald-600 font-display">
                                {{ $booking->total_price <= 0 ? 'Free' : '₹' . number_format($booking->total_price, 2) }}
                            </td>
                            <td class="py-3.5">
                                @if($booking->isCheckedIn())
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">Checked In</span>
                                @elseif($booking->status === 'cancelled')
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-800">Cancelled</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">Confirmed</span>
                                @endif
                            </td>
                            <td class="py-3.5 text-right pr-2 text-slate-400">
                                {{ $booking->created_at->format('M d, Y') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-8 text-slate-400 italic">
                                No attendees have registered for this event yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $bookings->links() }}
        </div>
    </div>

</div>
@endsection
