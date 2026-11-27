@extends('layouts.organizer')

@section('title', 'My Events — Organizer Hub')
@section('page-title', 'My Organized Events')

@section('content')
<div class="space-y-6 max-w-6xl">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <p class="text-xs text-slate-500">Manage your published events, view live attendee rosters, and monitor ticket capacity.</p>
        <a href="{{ route('organizer.events.create') }}" class="px-5 py-2.5 bg-[#6342e8] hover:bg-[#5534dc] text-white rounded-full text-xs font-bold shadow-xs transition inline-flex items-center space-x-1.5 self-start sm:self-auto">
            <i class="fa-solid fa-plus text-xs"></i>
            <span>Host New Event</span>
        </a>
    </div>

    <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-slate-100 text-slate-400 font-bold uppercase tracking-wider">
                        <th class="pb-3 pl-2">Event</th>
                        <th class="pb-3">Date & Time</th>
                        <th class="pb-3">Location</th>
                        <th class="pb-3">Base Price</th>
                        <th class="pb-3">Booked / Total</th>
                        <th class="pb-3 text-right pr-2">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($events as $event)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-4 pl-2">
                                <div class="flex items-center space-x-3">
                                    <img src="{{ $event->banner_url }}" class="w-12 h-10 object-cover rounded-xl border border-slate-200">
                                    <div>
                                        <a href="{{ route('events.show', $event->slug) }}" target="_blank" class="font-bold text-slate-900 hover:text-[#6342e8] transition">
                                            {{ $event->title }}
                                        </a>
                                        <span class="text-[10px] text-slate-400 block">{{ $event->category->name }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 font-medium text-slate-700">
                                {{ $event->event_date->format('M d, Y') }}<br>
                                <span class="text-[10px] text-slate-400">{{ \Carbon\Carbon::parse($event->start_time)->format('g:i A') }}</span>
                            </td>
                            <td class="py-4 text-slate-600 font-medium">
                                {{ $event->city }}
                            </td>
                            <td class="py-4 font-black font-display text-slate-900">
                                {{ $event->formatted_price }}
                            </td>
                            <td class="py-4">
                                <span class="font-bold text-slate-900">{{ $event->total_tickets - $event->available_tickets }}</span> / {{ $event->total_tickets }}
                                <div class="w-24 bg-slate-100 rounded-full h-1.5 mt-1 overflow-hidden">
                                    <div class="bg-[#6342e8] h-full" style="width: {{ $event->total_tickets > 0 ? min(100, round((($event->total_tickets - $event->available_tickets) / $event->total_tickets) * 100)) : 0 }}%"></div>
                                </div>
                            </td>
                            <td class="py-4 text-right pr-2 space-x-2">
                                <a href="{{ route('organizer.events.attendees', $event->id) }}" class="px-3 py-1.5 bg-brand-50 hover:bg-brand-100 text-[#6342e8] rounded-xl text-[11px] font-bold transition">
                                    <i class="fa-solid fa-users mr-1"></i> Attendees
                                </a>
                                <a href="{{ route('events.show', $event->slug) }}" target="_blank" class="p-2 text-slate-400 hover:text-slate-600 transition">
                                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-10 text-slate-400 italic">
                                You haven't hosted any events yet. Click "Host New Event" to start.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $events->links() }}
        </div>
    </div>

</div>
@endsection
