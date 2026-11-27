<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminEventController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();

        $query = Event::with('category')
            ->withCount('bookings')
            ->when($request->search, function ($q, $search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('city', 'like', "%{$search}%");
            })
            ->when($request->category, function ($q, $catId) {
                $q->where('category_id', $catId);
            })
            ->when($request->status, function ($q, $status) {
                $q->where('status', $status);
            })
            ->latest();

        $events = $query->paginate(10)->withQueryString();

        return view('admin.events.index', compact('events', 'categories'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.events.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'description' => ['required', 'string'],
            'venue' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'event_date' => ['required', 'date', 'after_or_equal:today'],
            'start_time' => ['required'],
            'end_time' => ['required'],
            'price' => ['required', 'numeric', 'min:0'],
            'total_tickets' => ['required', 'integer', 'min:1'],
            'status' => ['required', 'in:draft,published,cancelled'],
            'banner_image' => ['nullable', 'image', 'max:4096'],
            'banner_url' => ['nullable', 'url', 'max:500'],
        ]);

        $bannerImagePath = null;
        if ($request->hasFile('banner_image')) {
            $bannerImagePath = $request->file('banner_image')->store('events', 'public');
        } elseif (!empty($validated['banner_url'])) {
            $bannerImagePath = $validated['banner_url'];
        } else {
            $bannerImagePath = 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=1200&auto=format&fit=crop&q=80';
        }

        $event = Event::create([
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'banner_image' => $bannerImagePath,
            'venue' => $validated['venue'],
            'city' => $validated['city'],
            'event_date' => $validated['event_date'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
            'price' => $validated['price'],
            'total_tickets' => $validated['total_tickets'],
            'available_tickets' => $validated['total_tickets'],
            'status' => $validated['status'],
        ]);

        return redirect()->route('admin.events.index')
            ->with('success', "Event '{$event->title}' has been successfully created!");
    }

    public function edit(Event $event)
    {
        $categories = Category::all();
        return view('admin.events.edit', compact('event', 'categories'));
    }

    public function update(Request $request, Event $event)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'description' => ['required', 'string'],
            'venue' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'event_date' => ['required', 'date'],
            'start_time' => ['required'],
            'end_time' => ['required'],
            'price' => ['required', 'numeric', 'min:0'],
            'total_tickets' => ['required', 'integer', 'min:1'],
            'status' => ['required', 'in:draft,published,cancelled'],
            'banner_image' => ['nullable', 'image', 'max:4096'],
            'banner_url' => ['nullable', 'url', 'max:500'],
        ]);

        $bannerImagePath = $event->banner_image;

        if ($request->hasFile('banner_image')) {
            if ($event->banner_image && !str_starts_with($event->banner_image, 'http')) {
                Storage::disk('public')->delete($event->banner_image);
            }
            $bannerImagePath = $request->file('banner_image')->store('events', 'public');
        } elseif (!empty($validated['banner_url'])) {
            $bannerImagePath = $validated['banner_url'];
        }

        // Adjust available tickets proportionally if total capacity is altered
        $ticketDifference = $validated['total_tickets'] - $event->total_tickets;
        $newAvailableTickets = max(0, $event->available_tickets + $ticketDifference);

        $event->update([
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'banner_image' => $bannerImagePath,
            'venue' => $validated['venue'],
            'city' => $validated['city'],
            'event_date' => $validated['event_date'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
            'price' => $validated['price'],
            'total_tickets' => $validated['total_tickets'],
            'available_tickets' => $newAvailableTickets,
            'status' => $validated['status'],
        ]);

        return redirect()->route('admin.events.index')
            ->with('success', "Event '{$event->title}' updated successfully!");
    }

    public function destroy(Event $event)
    {
        $title = $event->title;
        if ($event->banner_image && !str_starts_with($event->banner_image, 'http')) {
            Storage::disk('public')->delete($event->banner_image);
        }
        $event->delete();

        return redirect()->route('admin.events.index')
            ->with('success', "Event '{$title}' has been deleted.");
    }
}
