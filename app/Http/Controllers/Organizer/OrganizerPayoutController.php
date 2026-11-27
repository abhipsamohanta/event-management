<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Event;
use App\Models\Payout;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrganizerPayoutController extends Controller
{
    public function index()
    {
        $organizer = Auth::user();
        $eventIds = Event::where('organizer_id', $organizer->id)->pluck('id');

        $grossSales = (float) Booking::whereIn('event_id', $eventIds)
            ->where('status', '!=', 'cancelled')
            ->sum('total_price');

        $platformFeePercent = (float) Setting::get('platform_fee_percent', '5');
        $netEarnings = max(0, $grossSales - (($grossSales * $platformFeePercent) / 100));

        $totalPaid = (float) Payout::where('organizer_id', $organizer->id)
            ->where('status', 'approved')
            ->sum('amount');

        $pending = (float) Payout::where('organizer_id', $organizer->id)
            ->where('status', 'pending')
            ->sum('amount');

        $availableBalance = max(0, $netEarnings - $totalPaid - $pending);

        $payouts = Payout::where('organizer_id', $organizer->id)
            ->latest()
            ->paginate(10);

        return view('organizer.payouts.index', compact('availableBalance', 'totalPaid', 'pending', 'payouts'));
    }

    public function requestPayout(Request $request)
    {
        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:100'],
            'upi_id' => ['nullable', 'string', 'max:100'],
            'bank_account_details' => ['nullable', 'string', 'max:500'],
            'reference_note' => ['nullable', 'string', 'max:255'],
        ]);

        $organizer = Auth::user();
        $eventIds = Event::where('organizer_id', $organizer->id)->pluck('id');

        $grossSales = (float) Booking::whereIn('event_id', $eventIds)
            ->where('status', '!=', 'cancelled')
            ->sum('total_price');

        $platformFeePercent = (float) Setting::get('platform_fee_percent', '5');
        $netEarnings = max(0, $grossSales - (($grossSales * $platformFeePercent) / 100));

        $totalPaid = (float) Payout::where('organizer_id', $organizer->id)
            ->where('status', 'approved')
            ->sum('amount');

        $pending = (float) Payout::where('organizer_id', $organizer->id)
            ->where('status', 'pending')
            ->sum('amount');

        $availableBalance = max(0, $netEarnings - $totalPaid - $pending);

        if ((float) $validated['amount'] > $availableBalance) {
            return back()->with('error', "Requested amount exceeds your available balance of ₹" . number_format($availableBalance, 2));
        }

        Payout::create([
            'organizer_id' => $organizer->id,
            'amount' => $validated['amount'],
            'upi_id' => $validated['upi_id'] ?? null,
            'bank_account_details' => $validated['bank_account_details'] ?? null,
            'reference_note' => $validated['reference_note'] ?? 'Organizer withdrawal',
            'status' => 'pending',
        ]);

        return redirect()->route('organizer.payouts.index')
            ->with('success', 'Payout request of ₹' . number_format($validated['amount'], 2) . ' submitted for administrator review.');
    }
}
