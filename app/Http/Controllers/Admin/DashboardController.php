<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Category;
use App\Models\Event;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DashboardController extends Controller
{
    public function index()
    {
        // KPI Metrics
        $totalRevenue = Booking::where('status', '!=', 'cancelled')->sum('total_price');
        $totalBookings = Booking::count();
        $activeEvents = Event::where('status', 'published')
            ->where('event_date', '>=', now()->toDateString())
            ->count();
        $registeredUsers = User::where('role', 'user')->count();

        // Recent Bookings (with user and event)
        $recentBookings = Booking::with(['user', 'event.category'])
            ->latest()
            ->take(6)
            ->get();

        // Top Events by bookings count
        $popularEvents = Event::with('category')
            ->withCount('bookings')
            ->orderBy('bookings_count', 'desc')
            ->take(5)
            ->get();

        // 1. Monthly Revenue & Booking Counts Trend (Last 6 Months)
        $trendMonths = [];
        $revenueTrend = [];
        $bookingsTrend = [];

        for ($i = 5; $i >= 0; $i--) {
            $targetDate = now()->subMonths($i);
            $monthLabel = $targetDate->format('M Y');
            $trendMonths[] = $monthLabel;

            $rev = Booking::where('status', '!=', 'cancelled')
                ->whereYear('created_at', $targetDate->year)
                ->whereMonth('created_at', $targetDate->month)
                ->sum('total_price');

            $count = Booking::whereYear('created_at', $targetDate->year)
                ->whereMonth('created_at', $targetDate->month)
                ->count();

            $revenueTrend[] = (float) $rev;
            $bookingsTrend[] = (int) $count;
        }

        // 2. Bookings Distribution by Category
        $categoriesWithCounts = Category::withCount(['events as total_bookings' => function ($q) {
            $q->join('bookings', 'events.id', '=', 'bookings.event_id')
              ->where('bookings.status', '!=', 'cancelled');
        }])->get();

        $categoryChartLabels = $categoriesWithCounts->pluck('name')->toArray();
        $categoryChartValues = $categoriesWithCounts->pluck('total_bookings')->toArray();

        // 3. Booking Status Breakdown
        $statusLabels = ['Confirmed', 'Attended', 'Cancelled'];
        $statusValues = [
            Booking::where('status', 'confirmed')->count(),
            Booking::where('status', 'attended')->count(),
            Booking::where('status', 'cancelled')->count(),
        ];

        // 4. Ticket Capacity Utilization for Top Upcoming Events
        $capacityEvents = Event::published()->upcoming()->take(5)->get();
        $capacityLabels = $capacityEvents->map(fn($e) => Str::limit($e->title, 22))->toArray();
        $capacitySold = $capacityEvents->map(fn($e) => $e->total_tickets - $e->available_tickets)->toArray();
        $capacityAvailable = $capacityEvents->pluck('available_tickets')->toArray();

        return view('admin.dashboard', compact(
            'totalRevenue',
            'totalBookings',
            'activeEvents',
            'registeredUsers',
            'recentBookings',
            'popularEvents',
            'trendMonths',
            'revenueTrend',
            'bookingsTrend',
            'categoryChartLabels',
            'categoryChartValues',
            'statusLabels',
            'statusValues',
            'capacityLabels',
            'capacitySold',
            'capacityAvailable'
        ));
    }
}
