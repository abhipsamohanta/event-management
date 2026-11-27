@extends('layouts.organizer')

@section('title', 'Host New Event — Organizer Hub')
@section('page-title', 'Host a New Event')

@section('content')
<div class="max-w-4xl space-y-6" x-data="{
    tiers: [
        { name: 'General Admission', price: '', tickets: '' }
    ],
    addTier() {
        this.tiers.push({ name: '', price: '', tickets: '' });
    },
    removeTier(index) {
        if (this.tiers.length > 1) {
            this.tiers.splice(index, 1);
        }
    }
}">

    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-sm">
        
        <form action="{{ route('organizer.events.store') }}" method="POST" class="space-y-6">
            @csrf

            <!-- Basic Info -->
            <div>
                <h3 class="text-sm font-bold uppercase tracking-wider text-[#6342e8] mb-4 pb-2 border-b border-slate-100 flex items-center space-x-2">
                    <i class="fa-solid fa-circle-info"></i>
                    <span>1. Basic Event Details</span>
                </h3>

                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Event Title *</label>
                        <input type="text" name="title" required value="{{ old('title') }}" placeholder="e.g. Indie Wave Music Fest 2026"
                               class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-sm font-bold text-slate-900 focus:bg-white focus:border-[#6342e8] focus:outline-none">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Category *</label>
                            <select name="category_id" required class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-800 focus:bg-white focus:border-[#6342e8] focus:outline-none cursor-pointer">
                                <option value="">Select a Category</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Banner Image URL</label>
                            <input type="text" name="banner_image" value="{{ old('banner_image') }}" placeholder="https://images.unsplash.com/..."
                                   class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-900 focus:bg-white focus:border-[#6342e8] focus:outline-none">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Full Description *</label>
                        <textarea name="description" rows="4" required placeholder="Describe the experience, performers, schedule, and perks..."
                                  class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-900 focus:bg-white focus:border-[#6342e8] focus:outline-none">{{ old('description') }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Date, Time & Venue -->
            <div class="pt-4">
                <h3 class="text-sm font-bold uppercase tracking-wider text-[#6342e8] mb-4 pb-2 border-b border-slate-100 flex items-center space-x-2">
                    <i class="fa-solid fa-map-pin"></i>
                    <span>2. Date, Time & Location</span>
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Venue Name *</label>
                        <input type="text" name="venue" required value="{{ old('venue') }}" placeholder="e.g. Indira Gandhi Stadium / Zoom Live"
                               class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-900 focus:bg-white focus:border-[#6342e8] focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">City *</label>
                        <input type="text" name="city" required value="{{ old('city') }}" placeholder="e.g. Delhi, Mumbai, Bengaluru, Online"
                               class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-900 focus:bg-white focus:border-[#6342e8] focus:outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Event Date *</label>
                        <input type="date" name="event_date" required value="{{ old('event_date') }}" min="{{ date('Y-m-d') }}"
                               class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-900 focus:bg-white focus:border-[#6342e8] focus:outline-none cursor-pointer">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Start Time *</label>
                        <input type="time" name="start_time" required value="{{ old('start_time', '18:00') }}"
                               class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-900 focus:bg-white focus:border-[#6342e8] focus:outline-none cursor-pointer">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">End Time</label>
                        <input type="time" name="end_time" value="{{ old('end_time', '22:00') }}"
                               class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-900 focus:bg-white focus:border-[#6342e8] focus:outline-none cursor-pointer">
                    </div>
                </div>
            </div>

            <!-- Capacity & Base Price -->
            <div class="pt-4">
                <h3 class="text-sm font-bold uppercase tracking-wider text-[#6342e8] mb-4 pb-2 border-b border-slate-100 flex items-center space-x-2">
                    <i class="fa-solid fa-indian-rupee-sign"></i>
                    <span>3. Base Price & Capacity</span>
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Base Price in INR (₹) *</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center font-bold text-slate-400 text-sm">₹</span>
                            <input type="number" step="0.01" name="price" required value="{{ old('price', '0') }}" placeholder="0 for Free event"
                                   class="w-full pl-8 pr-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-sm font-bold text-slate-900 focus:bg-white focus:border-[#6342e8] focus:outline-none">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Total Capacity (Tickets) *</label>
                        <input type="number" name="total_tickets" required value="{{ old('total_tickets', '200') }}" min="1"
                               class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-sm font-bold text-slate-900 focus:bg-white focus:border-[#6342e8] focus:outline-none">
                    </div>
                </div>
            </div>

            <!-- Optional Multi-Tier Passes -->
            <div class="pt-4">
                <div class="flex items-center justify-between mb-4 pb-2 border-b border-slate-100">
                    <h3 class="text-sm font-bold uppercase tracking-wider text-[#6342e8] flex items-center space-x-2">
                        <i class="fa-solid fa-layer-group"></i>
                        <span>4. Optional Multi-Tier Passes (Early Bird, VIP)</span>
                    </h3>
                    <button type="button" @click="addTier()" class="text-xs font-bold text-[#6342e8] hover:underline flex items-center space-x-1">
                        <i class="fa-solid fa-plus-circle"></i>
                        <span>Add Tier</span>
                    </button>
                </div>

                <div class="space-y-3">
                    <template x-for="(tier, index) in tiers" :key="index">
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
                            <div class="sm:col-span-5">
                                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Tier Name</label>
                                <input type="text" :name="'tiers[' + index + '][name]'" x-model="tier.name" placeholder="e.g. VIP Access / Early Bird"
                                       class="w-full px-3 py-2 bg-white rounded-xl border border-slate-200 text-xs font-bold text-slate-900 focus:border-[#6342e8] outline-none">
                            </div>

                            <div class="sm:col-span-3">
                                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Price (₹)</label>
                                <input type="number" step="0.01" :name="'tiers[' + index + '][price]'" x-model="tier.price" placeholder="₹"
                                       class="w-full px-3 py-2 bg-white rounded-xl border border-slate-200 text-xs font-bold text-slate-900 focus:border-[#6342e8] outline-none">
                            </div>

                            <div class="sm:col-span-3">
                                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Tickets</label>
                                <input type="number" :name="'tiers[' + index + '][tickets]'" x-model="tier.tickets" placeholder="Qty"
                                       class="w-full px-3 py-2 bg-white rounded-xl border border-slate-200 text-xs font-bold text-slate-900 focus:border-[#6342e8] outline-none">
                            </div>

                            <div class="sm:col-span-1 pt-4 text-center">
                                <button type="button" @click="removeTier(index)" class="text-rose-400 hover:text-rose-600">
                                    <i class="fa-solid fa-trash-can text-sm"></i>
                                </button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Submit -->
            <div class="pt-6 border-t border-slate-100 flex items-center justify-end space-x-3">
                <a href="{{ route('organizer.events.index') }}" class="px-5 py-2.5 rounded-full text-xs font-bold text-slate-600 hover:bg-slate-100 transition">
                    Cancel
                </a>
                <button type="submit" class="px-8 py-3 bg-[#6342e8] hover:bg-[#5534dc] text-white rounded-full text-xs font-bold shadow-md shadow-[#6342e8]/25 transition">
                    Publish Event Live
                </button>
            </div>

        </form>

    </div>

</div>
@endsection
