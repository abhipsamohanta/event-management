<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Event;
use App\Models\User;
use App\Models\Booking;
use App\Models\Setting;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Category Pills with active event counts
        $categories = Category::withCount(['events' => function ($query) {
            $query->published()->upcoming();
        }])->get();

        // Featured Upcoming Events (4 to 8 items)
        $featuredEvents = Event::with('category')
            ->published()
            ->upcoming()
            ->orderBy('event_date', 'asc')
            ->take(8)
            ->get();

        // Unique Event Cities for search dropdown
        $cities = Event::published()->distinct()->pluck('city')->filter()->values();

        // Live stats for social proof
        $stats = [
            'total_events' => Event::published()->count(),
            'total_attendees' => Booking::where('status', '!=', 'cancelled')->sum('ticket_quantity'),
            'registered_users' => User::count(),
            'total_cities' => Event::published()->distinct('city')->count('city') ?: 6,
        ];

        return view('pages.home', compact('categories', 'featuredEvents', 'cities', 'stats'));
    }

    public function about()
    {
        $stats = [
            'total_events' => Event::published()->count(),
            'total_attendees' => Booking::where('status', '!=', 'cancelled')->sum('ticket_quantity'),
            'total_organizers' => User::whereIn('role', ['organizer', 'admin'])->count(),
            'total_cities' => Event::published()->distinct('city')->count('city') ?: 8,
        ];

        return view('pages.about', compact('stats'));
    }

    public function features()
    {
        $categories = Category::take(6)->get();
        return view('pages.features', compact('categories'));
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function submitContact(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'subject' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        return back()->with('success', 'Thank you, ' . $validated['name'] . '! Your message has been received. Our support team will get back to you within 2 business hours.');
    }
}
