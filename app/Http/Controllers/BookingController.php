<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Coupon;
use App\Models\Event;
use App\Models\Setting;
use App\Models\TicketTier;
use App\Services\BrevoMailService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    /**
     * Display a listing of the user's bookings.
     */
    public function index()
    {
        $user = Auth::user();

        $bookings = Booking::with(['event.category', 'ticketTier', 'coupon'])
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $today = now()->toDateString();

        $upcomingBookings = $bookings->filter(function ($booking) use ($today) {
            return $booking->event && $booking->event->event_date->format('Y-m-d') >= $today && $booking->status === 'confirmed';
        });

        $pastOrAttendedBookings = $bookings->filter(function ($booking) use ($today) {
            return $booking->event && ($booking->event->event_date->format('Y-m-d') < $today || in_array($booking->status, ['attended', 'cancelled']));
        });

        return view('user.my-bookings', compact('upcomingBookings', 'pastOrAttendedBookings'));
    }

    /**
     * Store a newly created booking with concurrency safety, tiers, coupons, and Razorpay.
     */
    public function store(Request $request, Event $event)
    {
        if (!Auth::check()) {
            return redirect()->route('login', ['redirect' => route('events.show', $event->slug)])
                ->with('error', 'Please log in to complete your ticket booking.');
        }

        $validated = $request->validate([
            'ticket_quantity' => ['required', 'integer', 'min:1', 'max:10'],
            'ticket_tier_id' => ['nullable', 'exists:ticket_tiers,id'],
            'coupon_code' => ['nullable', 'string', 'max:50'],
            'razorpay_payment_id' => ['nullable', 'string'],
        ]);

        $quantity = (int) $validated['ticket_quantity'];
        $tierId = $validated['ticket_tier_id'] ?? null;
        $couponCode = trim($validated['coupon_code'] ?? '');
        $razorpayPaymentId = $validated['razorpay_payment_id'] ?? null;
        $user = Auth::user();

        try {
            $booking = DB::transaction(function () use ($event, $quantity, $tierId, $couponCode, $razorpayPaymentId, $user) {
                // Lock event row for update
                $lockedEvent = Event::where('id', $event->id)->lockForUpdate()->firstOrFail();

                if ($lockedEvent->status !== 'published') {
                    throw ValidationException::withMessages([
                        'ticket_quantity' => 'This event is currently not open for bookings.',
                    ]);
                }

                if ($lockedEvent->available_tickets < $quantity) {
                    throw ValidationException::withMessages([
                        'ticket_quantity' => "Sorry, only {$lockedEvent->available_tickets} ticket(s) remaining for this event.",
                    ]);
                }

                // Check ticket tier if selected
                $lockedTier = null;
                $unitPrice = (float) $lockedEvent->price;

                if ($tierId) {
                    $lockedTier = TicketTier::where('id', $tierId)
                        ->where('event_id', $lockedEvent->id)
                        ->lockForUpdate()
                        ->first();

                    if (!$lockedTier) {
                        throw ValidationException::withMessages([
                            'ticket_tier_id' => 'Invalid ticket tier selected.',
                        ]);
                    }

                    if ($lockedTier->available_tickets < $quantity) {
                        throw ValidationException::withMessages([
                            'ticket_quantity' => "Sorry, only {$lockedTier->available_tickets} ticket(s) available for {$lockedTier->name}.",
                        ]);
                    }

                    $unitPrice = (float) $lockedTier->price;
                    $lockedTier->decrement('available_tickets', $quantity);
                }

                // Decrement overall event capacity
                $lockedEvent->decrement('available_tickets', $quantity);

                // Calculate gross amount
                $grossAmount = $unitPrice * $quantity;
                $discountAmount = 0.00;
                $appliedCoupon = null;

                // Apply coupon if provided
                if (!empty($couponCode)) {
                    $coupon = Coupon::where('code', strtoupper($couponCode))->lockForUpdate()->first();
                    if ($coupon && $coupon->isValidForAmount($grossAmount)) {
                        $discountAmount = $coupon->calculateDiscount($grossAmount);
                        $coupon->increment('used_count');
                        $appliedCoupon = $coupon;
                    }
                }

                $finalTotal = max(0, round($grossAmount - $discountAmount, 2));

                // Determine payment method and status
                $paymentMethod = $finalTotal <= 0 ? 'free' : ($razorpayPaymentId ? 'razorpay' : 'direct');
                $paymentStatus = 'paid';

                // Create booking record
                $newBooking = Booking::create([
                    'booking_reference' => Booking::generateReference(),
                    'user_id' => $user->id,
                    'event_id' => $lockedEvent->id,
                    'ticket_tier_id' => $lockedTier ? $lockedTier->id : null,
                    'ticket_quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'coupon_id' => $appliedCoupon ? $appliedCoupon->id : null,
                    'discount_amount' => $discountAmount,
                    'total_price' => $finalTotal,
                    'payment_id' => $razorpayPaymentId,
                    'payment_method' => $paymentMethod,
                    'payment_status' => $paymentStatus,
                    'status' => 'confirmed',
                ]);

                return $newBooking;
            });

            // Dispatch Brevo Email Confirmation in background/safely
            try {
                BrevoMailService::sendTicketEmail($booking);
            } catch (\Throwable $e) {
                // Log and continue gracefully
            }

            return redirect()->route('bookings.ticket', $booking->booking_reference)
                ->with('success', 'Booking confirmed! Your digital pass and QR code have been generated.');
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            return back()->with('error', 'Booking error: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Display digital e-ticket view.
     */
    public function show(string $reference)
    {
        $booking = Booking::with(['event.category', 'user', 'ticketTier', 'coupon'])
            ->where('booking_reference', $reference)
            ->firstOrFail();

        // Verify authorization (attendee, event organizer, or admin)
        $user = Auth::user();
        $isOrganizer = $booking->event->organizer_id && $booking->event->organizer_id === $user->id;

        if ($user->id !== $booking->user_id && !$user->isAdmin() && !$isOrganizer) {
            abort(403, 'Unauthorized access to this ticket.');
        }

        return view('user.ticket', compact('booking'));
    }

    /**
     * Download Official PDF Ticket.
     */
    public function downloadPdf(string $reference)
    {
        $booking = Booking::with(['event.category', 'user', 'ticketTier', 'coupon'])
            ->where('booking_reference', $reference)
            ->firstOrFail();

        $user = Auth::user();
        $isOrganizer = $booking->event->organizer_id && $booking->event->organizer_id === $user->id;

        if ($user->id !== $booking->user_id && !$user->isAdmin() && !$isOrganizer) {
            abort(403, 'Unauthorized access to this ticket.');
        }

        $pdf = Pdf::loadView('tickets.pdf', compact('booking'))
            ->setPaper('a4', 'portrait');

        return $pdf->download("EventHub-Ticket-{$booking->booking_reference}.pdf");
    }

    /**
     * AJAX Endpoint to Validate and Apply Coupon Codes.
     */
    public function applyCoupon(Request $request)
    {
        $request->validate([
            'coupon_code' => ['required', 'string'],
            'amount' => ['required', 'numeric', 'min:0'],
        ]);

        $code = strtoupper(trim($request->input('coupon_code')));
        $amount = (float) $request->input('amount');

        $coupon = Coupon::where('code', $code)->first();

        if (!$coupon) {
            return response()->json([
                'valid' => false,
                'message' => 'Invalid promo code. Please check and try again.',
            ], 422);
        }

        if (!$coupon->isValidForAmount($amount)) {
            $msg = 'This promo code is either expired, inactive, or has reached its usage limit.';
            if ($amount < (float) $coupon->min_order_amount) {
                $msg = "Minimum booking amount of ₹{$coupon->min_order_amount} required to use this coupon.";
            }
            return response()->json([
                'valid' => false,
                'message' => $msg,
            ], 422);
        }

        $discount = $coupon->calculateDiscount($amount);
        $newTotal = max(0, round($amount - $discount, 2));

        return response()->json([
            'valid' => true,
            'code' => $coupon->code,
            'discount' => $discount,
            'formatted_discount' => '₹' . number_format($discount, 2),
            'new_total' => $newTotal,
            'formatted_new_total' => '₹' . number_format($newTotal, 2),
            'message' => "Promo code applied! You saved ₹" . number_format($discount, 2),
        ]);
    }

    /**
     * Cancel an active booking and restore ticket capacity.
     */
    public function cancel(Booking $booking)
    {
        if (Auth::id() !== $booking->user_id && !Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }

        if ($booking->status === 'cancelled') {
            return back()->with('error', 'This booking is already cancelled.');
        }

        if ($booking->status === 'attended') {
            return back()->with('error', 'Cannot cancel a booking that has already been checked in / attended.');
        }

        DB::transaction(function () use ($booking) {
            $booking->update(['status' => 'cancelled']);

            // Restore ticket capacity to event
            Event::where('id', $booking->event_id)
                ->increment('available_tickets', $booking->ticket_quantity);

            // Restore ticket capacity to tier if tier was booked
            if ($booking->ticket_tier_id) {
                TicketTier::where('id', $booking->ticket_tier_id)
                    ->increment('available_tickets', $booking->ticket_quantity);
            }
        });

        return back()->with('success', 'Booking ' . $booking->booking_reference . ' has been cancelled, and tickets were restored.');
    }
}
