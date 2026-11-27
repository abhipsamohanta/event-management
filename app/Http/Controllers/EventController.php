<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();
        $cities = Event::published()->select('city')->distinct()->pluck('city');

        $query = Event::with('category')
            ->published()
            ->filter($request->only(['search', 'category', 'city', 'type']))
            ->orderBy('event_date', 'asc');

        $events = $query->paginate(9)->withQueryString();

        $selectedCategory = $request->query('category');
        $selectedCity = $request->query('city');
        $searchQuery = $request->query('search');
        $selectedType = $request->query('type');

        return view('pages.events.index', compact(
            'events',
            'categories',
            'cities',
            'selectedCategory',
            'selectedCity',
            'searchQuery',
            'selectedType'
        ));
    }

    public function show(string $slug)
    {
        $event = Event::with(['category', 'bookings'])->where('slug', $slug)->firstOrFail();

        // If not published and not admin, return 404
        if ($event->status !== 'published' && (!auth()->check() || !auth()->user()->isAdmin())) {
            abort(404);
        }

        // Related events in the same category
        $relatedEvents = Event::with('category')
            ->published()
            ->upcoming()
            ->where('id', '!=', $event->id)
            ->where('category_id', $event->category_id)
            ->take(3)
            ->get();

        return view('pages.events.show', compact('event', 'relatedEvents'));
    }
}
