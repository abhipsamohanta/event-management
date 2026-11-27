<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Event;
use App\Models\Payout;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;

class OrganizerDashboardController extends Controller
{
    public function index()
    {
        $organizer = Auth::user();

        $eventIds = Event::where('organizer_id', $organizer->id)->pluck('id');

        $totalEvents = $eventIds->count();

        $bookingsQuery = Booking::whereIn('event_id', $eventIds)
            ->where('status', '!=', 'cancelled');

        $totalTicketsSold = (int) $bookingsQuery->sum('ticket_quantity');
        $grossSales = (float) $bookingsQuery->sum('total_price');

        // Platform fee percentage (dynamic from settings, default 5%)
        $platformFeePercent = (float) Setting::get('platform_fee_percent', '5');
        $platformFeeTotal = ($grossSales * $platformFeePercent) / 100;
        $netEarnings = max(0, $grossSales - $platformFeeTotal);

        // Payout totals
        $totalPaidOut = (float) Payout::where('organizer_id', $organizer->id)
            ->where('status', 'approved')
            ->sum('amount');

        $pendingPayout = (float) Payout::where('organizer_id', $organizer->id)
            ->where('status', 'pending')
            ->sum('amount');

        $availableBalance = max(0, $netEarnings - $totalPaidOut - $pendingPayout);

        $recentBookings = Booking::with(['event', 'user'])
            ->whereIn('event_id', $eventIds)
            ->latest()
            ->take(8)
            ->get();

        return view('organizer.dashboard', compact(
            'totalEvents',
            'totalTicketsSold',
            'grossSales',
            'platformFeePercent',
            'platformFeeTotal',
            'netEarnings',
            'totalPaidOut',
            'pendingPayout',
            'availableBalance',
            'recentBookings'
        ));
    }
}
