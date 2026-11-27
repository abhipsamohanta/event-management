@extends('layouts.admin')

@section('title', 'Bookings & Attendee Management — Admin Portal')
@section('page_title', 'Attendee & Booking Management')

@section('content')
<div class="space-y-6">
    
    <!-- Top Bar with Export CTA in Light Theme -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-black text-slate-900 tracking-tight font-display">Bookings & Attendees</h2>
            <p class="text-xs text-slate-500 mt-0.5">Search registrations, mark attendance check-in, and export official attendee logs in ₹</p>
        </div>
        <a href="{{ route('admin.bookings.export', request()->query()) }}" 
           class="inline-flex items-center space-x-2 px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-2xl text-xs font-bold shadow-md shadow-emerald-500/20 transition self-start sm:self-auto hover:scale-105">
            <i class="fa-solid fa-file-csv text-sm"></i>
            <span>Export Attendees (CSV)</span>
        </a>
    </div>

    <!-- Search & Filters -->
    <div class="bg-white p-4 sm:p-5 rounded-3xl border border-slate-200/90 shadow-xs">
        <form action="{{ route('admin.bookings.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center text-xs">
            <!-- Search -->
            <div class="sm:col-span-5 relative">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-3.5 text-indigo-500"></i>
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="Search reference code, attendee name, email, event..." 
                       class="w-full pl-10 pr-3 py-2.5 bg-slate-50 rounded-2xl border border-slate-200 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 font-medium">
            </div>

            <!-- Event Filter -->
            <div class="sm:col-span-3">
                <select name="event_id" class="w-full py-2.5 px-3 bg-slate-50 rounded-2xl border border-slate-200 font-bold text-slate-700 cursor-pointer">
                    <option value="">All Events</option>
                    @foreach ($events as $e)
                        <option value="{{ $e->id }}" {{ request('event_id') == $e->id ? 'selected' : '' }}>{{ $e->title }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Status Filter -->
            <div class="sm:col-span-2">
                <select name="status" class="w-full py-2.5 px-3 bg-slate-50 rounded-2xl border border-slate-200 font-bold text-slate-700 cursor-pointer">
                    <option value="">All Statuses</option>
                    <option value="confirmed" {{ request('status') === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                    <option value="attended" {{ request('status') === 'attended' ? 'selected' : '' }}>Attended</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>

            <!-- Actions -->
            <div class="sm:col-span-2 flex items-center space-x-2">
                <button type="submit" class="flex-1 py-2.5 px-3 bg-slate-900 hover:bg-indigo-600 text-white rounded-2xl font-bold shadow-xs transition">
                    Filter
                </button>
                @if(request()->hasAny(['search', 'event_id', 'status']))
                    <a href="{{ route('admin.bookings.index') }}" class="p-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-2xl font-bold transition" title="Clear">
                        <i class="fa-solid fa-rotate-left"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Table Card in Light Theme -->
    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50/80 text-slate-400 uppercase font-black text-[10px] tracking-wider border-b border-slate-100">
                    <tr>
                        <th class="py-4 px-6">Reference Code</th>
                        <th class="py-4 px-6">Attendee</th>
                        <th class="py-4 px-6">Event</th>
                        <th class="py-4 px-6">Passes</th>
                        <th class="py-4 px-6">Paid (₹)</th>
                        <th class="py-4 px-6">Status</th>
                        <th class="py-4 px-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($bookings as $b)
                        <tr class="hover:bg-slate-50/80 transition duration-150">
                            <td class="py-4 px-6 font-mono font-bold text-slate-900">
                                <a href="{{ route('bookings.ticket', $b->booking_reference) }}" target="_blank" 
                                   class="text-indigo-600 hover:underline inline-flex items-center space-x-1">
                                    <i class="fa-solid fa-qrcode text-xs text-indigo-400"></i>
                                    <span>{{ $b->booking_reference }}</span>
                                </a>
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center space-x-2.5">
                                    <div class="w-8 h-8 rounded-full bg-indigo-50 text-indigo-700 font-bold flex items-center justify-center text-xs shrink-0">
                                        {{ strtoupper(substr($b->user ? $b->user->name : 'N', 0, 1)) }}
                                    </div>
                                    <div>
                                        <span class="font-bold text-slate-900 block">{{ $b->user ? $b->user->name : 'N/A' }}</span>
                                        <span class="text-slate-400 text-[11px]">{{ $b->user ? $b->user->email : 'N/A' }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <span class="font-bold text-slate-900 block line-clamp-1 max-w-xs font-display">{{ $b->event ? $b->event->title : 'N/A' }}</span>
                                <span class="text-slate-400 text-[10px]">{{ $b->event ? $b->event->event_date->format('M d, Y') : '' }}</span>
                            </td>
                            <td class="py-4 px-6 font-bold text-slate-700">
                                {{ $b->ticket_quantity }} Passes
                            </td>
                            <td class="py-4 px-6 font-black text-slate-900 font-display text-sm">
                                ₹{{ number_format($b->total_price, 2) }}
                            </td>
                            <td class="py-4 px-6">
                                <span class="inline-flex px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider {{ $b->status === 'confirmed' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : ($b->status === 'attended' ? 'bg-indigo-50 text-indigo-700 border border-indigo-200' : 'bg-rose-50 text-rose-700 border border-rose-200') }}">
                                    {{ $b->status }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-right whitespace-nowrap">
                                <div class="flex items-center justify-end space-x-2">
                                    @if($b->status !== 'cancelled')
                                        <!-- Toggle Attendance Form -->
                                        <form action="{{ route('admin.bookings.attendance', $b->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" 
                                                    class="px-3 py-1.5 rounded-xl text-xs font-bold transition {{ $b->status === 'attended' ? 'bg-indigo-50 text-indigo-700 border border-indigo-200 hover:bg-indigo-100' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                                                <i class="fa-solid fa-clipboard-check mr-1"></i>
                                                <span>{{ $b->status === 'attended' ? 'Attended' : 'Check In' }}</span>
                                            </button>
                                        </form>

                                        <!-- Cancel Booking -->
                                        <form action="{{ route('admin.bookings.cancel', $b->id) }}" method="POST" 
                                              onsubmit="return confirm('Cancel this pass ({{ $b->booking_reference }}) and restore tickets to event capacity?');" class="inline">
                                            @csrf
                                            <button type="submit" title="Cancel Booking" class="p-1.5 text-rose-500 hover:text-rose-700 hover:bg-rose-50 rounded-xl transition">
                                                <i class="fa-solid fa-ban"></i>
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-[11px] text-slate-400 italic">Cancelled</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400 font-medium">No bookings match the filter criteria.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-5 border-t border-slate-100">
            {{ $bookings->links() }}
        </div>
    </div>

</div>
@endsection
