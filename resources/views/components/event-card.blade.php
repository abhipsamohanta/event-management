@props(['event'])

@php
    $eventDate = \Carbon\Carbon::parse($event->event_date);
    $startTime = \Carbon\Carbon::parse($event->start_time)->format('g:i A');
    $endTime = $event->end_time ? \Carbon\Carbon::parse($event->end_time)->format('g:i A') : null;
    $timeString = $endTime ? "{$startTime} - {$endTime}" : $startTime;
    $isSoldOut = $event->available_tickets <= 0;

    // Pick icon based on category slug
    $categorySlug = $event->category->slug ?? '';
    $categoryName = $event->category->name ?? 'Event';
@endphp

<div class="group bg-white rounded-3xl overflow-hidden border border-slate-200/80 hover:border-brand-300 hover:shadow-xl hover:shadow-[#6342e8]/10 transition-all duration-300 flex flex-col h-full">
    
    <!-- Banner Image Container -->
    <div class="relative aspect-[16/10] w-full overflow-hidden bg-slate-100">
        <img src="{{ $event->banner_url }}" 
             alt="{{ $event->title }}" 
             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out"
             loading="lazy">

        <!-- Top-Left Minimalist Date Badge (White box: Month + Day) -->
        <div class="absolute top-3.5 left-3.5 bg-white rounded-2xl px-3 py-1.5 shadow-md border border-white/80 flex flex-col items-center justify-center min-w-[50px]">
            <span class="text-[10px] font-black uppercase tracking-wider text-slate-800 leading-tight">
                {{ $eventDate->format('M') }}
            </span>
            <span class="text-lg font-black text-slate-900 leading-none mt-0.5">
                {{ $eventDate->format('d') }}
            </span>
        </div>

        <!-- Top-Right Category Pill Badge (Light lavender/purple pill) -->
        <div class="absolute top-3.5 right-3.5">
            <span class="inline-flex items-center space-x-1.5 px-3 py-1 rounded-full text-xs font-bold bg-white/95 text-slate-800 shadow-sm border border-white/60">
                @if($categorySlug == 'concert' || $categorySlug == 'music')
                    <i class="fa-solid fa-music text-[#6342e8] text-[10px]"></i>
                @elseif($categorySlug == 'conference' || $categorySlug == 'technology')
                    <i class="fa-solid fa-briefcase text-[#6342e8] text-[10px]"></i>
                @elseif($categorySlug == 'festival')
                    <i class="fa-solid fa-star text-amber-500 text-[10px]"></i>
                @elseif($categorySlug == 'workshop')
                    <i class="fa-solid fa-wrench text-[#6342e8] text-[10px]"></i>
                @else
                    <i class="fa-solid fa-tag text-[#6342e8] text-[10px]"></i>
                @endif
                <span>{{ $categoryName }}</span>
            </span>
        </div>

        <!-- Sold Out Badge Overlay if sold out -->
        @if ($isSoldOut)
            <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-[2px] flex items-center justify-center">
                <span class="px-4 py-1.5 bg-rose-600 text-white text-xs font-black uppercase tracking-widest rounded-full shadow-lg">
                    Sold Out
                </span>
            </div>
        @endif
    </div>

    <!-- Card Content Area -->
    <div class="p-5 flex-1 flex flex-col justify-between">
        <div>
            <!-- Title -->
            <h3 class="text-base sm:text-lg font-bold text-slate-900 group-hover:text-[#6342e8] transition duration-200 line-clamp-1 mb-2 font-display">
                <a href="{{ route('events.show', $event->slug) }}">
                    {{ $event->title }}
                </a>
            </h3>

            <!-- Location with Map Pin Icon -->
            <div class="flex items-center space-x-2 text-xs text-slate-500 mb-2 truncate">
                <i class="fa-solid fa-location-dot text-slate-400 shrink-0"></i>
                <span class="truncate">{{ $event->venue ? $event->venue . ', ' : '' }}{{ $event->city }}</span>
            </div>

            <!-- Time with Clock Icon -->
            <div class="flex items-center space-x-2 text-xs text-slate-500 mb-4">
                <i class="fa-regular fa-clock text-slate-400 shrink-0"></i>
                <span>{{ $timeString }}</span>
            </div>
        </div>

        <!-- Price in INR (₹) & Book Action CTA Matching Reference -->
        <div class="pt-3 border-t border-slate-100 flex items-center justify-between">
            <div>
                <span class="text-base font-black text-slate-900 font-display">
                    {{ $event->formatted_price }}
                </span>
            </div>

            <a href="{{ route('events.show', $event->slug) }}" 
               class="inline-flex items-center space-x-1.5 px-4 py-2 rounded-full text-xs font-bold transition duration-200 {{ $isSoldOut ? 'bg-slate-100 text-slate-400 cursor-not-allowed' : 'bg-[#6342e8] hover:bg-[#5534dc] text-white shadow-xs' }}">
                <span>{{ $isSoldOut ? 'Sold Out' : 'Book Now' }}</span>
                <i class="fa-solid fa-arrow-right text-[10px] group-hover:translate-x-0.5 transition transform"></i>
            </a>
        </div>
    </div>
</div>
