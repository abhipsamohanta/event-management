@extends('layouts.admin')

@section('title', 'Events Manager — Admin Portal')
@section('page_title', 'Events Management')

@section('content')
<div class="space-y-6">
    
    <!-- Top Actions & Filter Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-black text-slate-900 tracking-tight font-display">All Event Listings</h2>
            <p class="text-xs text-slate-500 mt-0.5">Manage event listings, schedules, capacity, and pricing in Indian Rupees (₹)</p>
        </div>
        <a href="{{ route('admin.events.create') }}" 
           class="inline-flex items-center space-x-2 px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl text-xs font-bold shadow-md shadow-indigo-500/20 transition self-start sm:self-auto hover:scale-105">
            <i class="fa-solid fa-plus text-xs"></i>
            <span>Create New Event</span>
        </a>
    </div>

    <!-- Search & Filters Card in Light Theme -->
    <div class="bg-white p-4 sm:p-5 rounded-3xl border border-slate-200/90 shadow-xs">
        <form action="{{ route('admin.events.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center text-xs">
            <!-- Search -->
            <div class="sm:col-span-5 relative">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-3.5 text-indigo-500"></i>
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="Search title, venue, city..." 
                       class="w-full pl-10 pr-3 py-2.5 bg-slate-50 rounded-2xl border border-slate-200 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 font-medium">
            </div>

            <!-- Category -->
            <div class="sm:col-span-3">
                <select name="category" class="w-full py-2.5 px-3 bg-slate-50 rounded-2xl border border-slate-200 font-bold text-slate-700 cursor-pointer">
                    <option value="">All Categories</option>
                    @foreach ($categories as $c)
                        <option value="{{ $c->id }}" {{ request('category') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Status -->
            <div class="sm:col-span-2">
                <select name="status" class="w-full py-2.5 px-3 bg-slate-50 rounded-2xl border border-slate-200 font-bold text-slate-700 cursor-pointer">
                    <option value="">All Statuses</option>
                    <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Published</option>
                    <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>

            <!-- Submit -->
            <div class="sm:col-span-2 flex items-center space-x-2">
                <button type="submit" class="flex-1 py-2.5 px-3 bg-slate-900 hover:bg-indigo-600 text-white rounded-2xl font-bold shadow-xs transition">
                    Filter
                </button>
                @if(request()->hasAny(['search', 'category', 'status']))
                    <a href="{{ route('admin.events.index') }}" class="p-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-2xl font-bold transition" title="Clear">
                        <i class="fa-solid fa-rotate-left"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Events Table Card in Light Theme -->
    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50/80 text-slate-400 uppercase font-black text-[10px] tracking-wider border-b border-slate-100">
                    <tr>
                        <th class="py-4 px-6">Event Title</th>
                        <th class="py-4 px-6">Category</th>
                        <th class="py-4 px-6">Date & City</th>
                        <th class="py-4 px-6">Price</th>
                        <th class="py-4 px-6">Seats Left</th>
                        <th class="py-4 px-6">Status</th>
                        <th class="py-4 px-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($events as $event)
                        <tr class="hover:bg-slate-50/80 transition duration-150">
                            <td class="py-4 px-6">
                                <div class="flex items-center space-x-3.5">
                                    <img src="{{ $event->banner_url }}" alt="{{ $event->title }}" 
                                         class="w-12 h-12 rounded-2xl object-cover shrink-0 border border-slate-100 shadow-2xs">
                                    <div>
                                        <a href="{{ route('events.show', $event->slug) }}" target="_blank" 
                                           class="font-black text-slate-900 hover:text-indigo-600 transition block line-clamp-1 max-w-xs font-display">
                                            {{ $event->title }}
                                        </a>
                                        <span class="text-slate-400 text-[10px]">{{ $event->venue }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6 font-bold text-slate-700">
                                <span class="px-2.5 py-1 rounded-xl bg-slate-100 text-slate-700 text-[11px]">
                                    {{ $event->category->name }}
                                </span>
                            </td>
                            <td class="py-4 px-6">
                                <span class="font-bold text-slate-900 block">{{ $event->event_date->format('M d, Y') }}</span>
                                <span class="text-slate-400 text-[11px]">{{ $event->city }}</span>
                            </td>
                            <td class="py-4 px-6 font-black {{ $event->isFree() ? 'text-emerald-600' : 'text-slate-900' }} text-sm font-display">
                                {{ $event->formatted_price }}
                            </td>
                            <td class="py-4 px-6">
                                <span class="font-bold {{ $event->available_tickets == 0 ? 'text-rose-600' : 'text-slate-900' }}">
                                    {{ $event->available_tickets }}
                                </span>
                                <span class="text-slate-400">/ {{ $event->total_tickets }}</span>
                            </td>
                            <td class="py-4 px-6">
                                <span class="inline-flex px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider {{ $event->status === 'published' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : ($event->status === 'draft' ? 'bg-amber-50 text-amber-700 border border-amber-200' : 'bg-rose-50 text-rose-700 border border-rose-200') }}">
                                    {{ $event->status }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-right whitespace-nowrap">
                                <div class="flex items-center justify-end space-x-2">
                                    <a href="{{ route('events.show', $event->slug) }}" target="_blank" title="View Public Page" 
                                       class="p-2 text-slate-400 hover:text-indigo-600 rounded-xl hover:bg-slate-100 transition">
                                        <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                    </a>
                                    <a href="{{ route('admin.events.edit', $event->id) }}" title="Edit Event" 
                                       class="p-2 text-indigo-600 hover:text-indigo-800 rounded-xl hover:bg-indigo-50 transition">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <form action="{{ route('admin.events.destroy', $event->id) }}" method="POST" 
                                          onsubmit="return confirm('Are you sure you want to delete event \'{{ addslashes($event->title) }}\'?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Delete Event" 
                                                class="p-2 text-rose-500 hover:text-rose-700 rounded-xl hover:bg-rose-50 transition">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400 font-medium">No events found matching your criteria.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-5 border-t border-slate-100">
            {{ $events->links() }}
        </div>
    </div>

</div>
@endsection
