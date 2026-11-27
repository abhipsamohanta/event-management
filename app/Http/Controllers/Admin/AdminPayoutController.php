<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payout;
use Illuminate\Http\Request;

class AdminPayoutController extends Controller
{
    public function index(Request $request)
    {
        $query = Payout::with('organizer')
            ->when($request->status, fn($q, $s) => $q->where('status', $s))
            ->latest();

        $payouts = $query->paginate(15)->withQueryString();

        $pendingCount = Payout::where('status', 'pending')->count();
        $totalPaid = Payout::where('status', 'approved')->sum('amount');

        return view('admin.payouts.index', compact('payouts', 'pendingCount', 'totalPaid'));
    }

    public function process(Request $request, Payout $payout)
    {
        $validated = $request->validate([
            'action' => ['required', 'in:approve,reject'],
            'admin_notes' => ['nullable', 'string', 'max:500'],
        ]);

        if ($validated['action'] === 'approve') {
            $payout->update([
                'status' => 'approved',
                'admin_notes' => $validated['admin_notes'] ?? 'Approved and disbursed via UPI/Bank.',
                'processed_at' => now(),
            ]);
            return back()->with('success', "Payout #{$payout->id} of ₹" . number_format($payout->amount, 2) . " approved.");
        } else {
            $payout->update([
                'status' => 'rejected',
                'admin_notes' => $validated['admin_notes'] ?? 'Rejected by administrator.',
                'processed_at' => now(),
            ]);
            return back()->with('error', "Payout #{$payout->id} rejected.");
        }
    }
}
