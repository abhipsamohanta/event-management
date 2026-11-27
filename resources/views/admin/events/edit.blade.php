@extends('layouts.admin')

@section('title', 'Edit Event: ' . $event->title)
@section('page_title', 'Edit Event')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.events.index') }}" class="inline-flex items-center space-x-2 text-xs font-bold text-slate-500 hover:text-slate-900 transition">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Back to Events List</span>
        </a>

        <a href="{{ route('events.show', $event->slug) }}" target="_blank" class="inline-flex items-center space-x-1.5 text-xs font-bold text-indigo-600 hover:text-indigo-800">
            <span>View Live Event</span>
            <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
        </a>
    </div>

    <div class="bg-white p-6 sm:p-10 rounded-3xl border border-slate-200/90 shadow-xs">
        <form action="{{ route('admin.events.update', $event->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Title -->
            <div>
                <label for="title" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Event Title *</label>
                <input type="text" name="title" id="title" value="{{ old('title', $event->title) }}" required 
                       class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>

            <!-- Category & Status Row -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label for="category_id" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Category *</label>
                    <select name="category_id" id="category_id" required 
                            class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 font-medium">
                        @foreach ($categories as $c)
                            <option value="{{ $c->id }}" {{ old('category_id', $event->category_id) == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="status" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Publishing Status *</label>
                    <select name="status" id="status" required 
                            class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 font-medium">
                        <option value="published" {{ old('status', $event->status) === 'published' ? 'selected' : '' }}>Published (Active & Visible)</option>
                        <option value="draft" {{ old('status', $event->status) === 'draft' ? 'selected' : '' }}>Draft (Hidden)</option>
                        <option value="cancelled" {{ old('status', $event->status) === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>
            </div>

            <!-- Description -->
            <div>
                <label for="description" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Event Description *</label>
                <textarea name="description" id="description" rows="5" required 
                          class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">{{ old('description', $event->description) }}</textarea>
            </div>

            <!-- Venue & City Row -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label for="venue" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Venue Location *</label>
                    <input type="text" name="venue" id="venue" value="{{ old('venue', $event->venue) }}" required 
                           class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label for="city" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">City *</label>
                    <input type="text" name="city" id="city" value="{{ old('city', $event->city) }}" required 
                           class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>

            <!-- Date & Time Row -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <div>
                    <label for="event_date" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Date *</label>
                    <input type="date" name="event_date" id="event_date" value="{{ old('event_date', $event->event_date->format('Y-m-d')) }}" required 
                           class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label for="start_time" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Start Time *</label>
                    <input type="time" name="start_time" id="start_time" value="{{ old('start_time', substr($event->start_time, 0, 5)) }}" required 
                           class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label for="end_time" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">End Time *</label>
                    <input type="time" name="end_time" id="end_time" value="{{ old('end_time', substr($event->end_time, 0, 5)) }}" required 
                           class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>

            <!-- Pricing & Capacity Row -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label for="price" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Ticket Price (₹) * (0.00 = Free)</label>
                    <input type="number" step="0.01" min="0" name="price" id="price" value="{{ old('price', $event->price) }}" required 
                           class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label for="total_tickets" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Total Capacity (Available: {{ $event->available_tickets }})</label>
                    <input type="number" min="1" name="total_tickets" id="total_tickets" value="{{ old('total_tickets', $event->total_tickets) }}" required 
                           class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>

            <!-- Banner Image -->
            <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200/80 space-y-4">
                <span class="block text-xs font-bold uppercase tracking-wider text-slate-700">Banner Image</span>
                
                <div class="flex items-center space-x-4 mb-3">
                    <img src="{{ $event->banner_url }}" alt="{{ $event->title }}" class="w-20 h-14 rounded-xl object-cover border border-slate-200">
                    <span class="text-xs text-slate-500">Current Banner Preview</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="banner_image" class="block text-xs text-slate-500 mb-1 font-semibold">Replace with Image File</label>
                        <input type="file" name="banner_image" id="banner_image" accept="image/*" 
                               class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                    </div>

                    <div>
                        <label for="banner_url" class="block text-xs text-slate-500 mb-1 font-semibold">Or Image URL</label>
                        <input type="url" name="banner_url" id="banner_url" value="{{ old('banner_url') }}" 
                               placeholder="https://images.unsplash.com/..." 
                               class="w-full px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                </div>
            </div>

            <!-- Submit CTA -->
            <div class="flex items-center justify-end space-x-4 pt-4 border-t border-slate-100">
                <a href="{{ route('admin.events.index') }}" class="px-5 py-2.5 text-xs font-bold text-slate-600 hover:text-slate-900 transition">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-bold shadow-md shadow-indigo-500/20 transition">
                    Update Event
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
