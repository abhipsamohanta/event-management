<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Event;
use App\Models\TicketTier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class OrganizerEventController extends Controller
{
    public function index()
    {
        $events = Event::with('category')
            ->where('organizer_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('organizer.events.index', compact('events'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('organizer.events.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'banner_image' => ['nullable', 'string', 'max:500'],
            'venue' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'event_date' => ['required', 'date', 'after_or_equal:today'],
            'start_time' => ['required'],
            'end_time' => ['nullable'],
            'price' => ['required', 'numeric', 'min:0'],
            'total_tickets' => ['required', 'integer', 'min:1'],
            // Optional Tiers
            'tiers' => ['nullable', 'array'],
            'tiers.*.name' => ['required_with:tiers', 'string', 'max:100'],
            'tiers.*.price' => ['required_with:tiers', 'numeric', 'min:0'],
            'tiers.*.tickets' => ['required_with:tiers', 'integer', 'min:1'],
        ]);

        $validated['organizer_id'] = Auth::id();
        $validated['available_tickets'] = $validated['total_tickets'];
        $validated['status'] = 'published';

        $event = Event::create($validated);

        // Create ticket tiers if provided
        if (!empty($request->input('tiers'))) {
            foreach ($request->input('tiers') as $tierData) {
                if (!empty($tierData['name'])) {
                    TicketTier::create([
                        'event_id' => $event->id,
                        'name' => $tierData['name'],
                        'price' => $tierData['price'],
                        'total_tickets' => $tierData['tickets'],
                        'available_tickets' => $tierData['tickets'],
                    ]);
                }
            }
        }

        return redirect()->route('organizer.events.index')
            ->with('success', 'Event published successfully!');
    }

    public function attendees(Event $event)
    {
        if ($event->organizer_id !== Auth::id() && !Auth::user()->isAdmin()) {
            abort(403);
        }

        $bookings = $event->bookings()->with(['user', 'ticketTier'])->paginate(15);

        return view('organizer.events.attendees', compact('event', 'bookings'));
    }
}
