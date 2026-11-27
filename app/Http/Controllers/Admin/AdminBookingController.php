<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Event;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminBookingController extends Controller
{
    public function index(Request $request)
    {
        $events = Event::select('id', 'title')->orderBy('title')->get();

        $query = Booking::with(['user', 'event.category'])
            ->when($request->search, function ($q, $search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('booking_reference', 'like', "%{$search}%")
                        ->orWhereHas('user', function ($u) use ($search) {
                            $u->where('name', 'like', "%{$search}%")
                              ->orWhere('email', 'like', "%{$search}%")
                              ->orWhere('phone', 'like', "%{$search}%");
                        })
                        ->orWhereHas('event', function ($e) use ($search) {
                            $e->where('title', 'like', "%{$search}%");
                        });
                });
            })
            ->when($request->status, function ($q, $status) {
                $q->where('status', $status);
            })
            ->when($request->event_id, function ($q, $eventId) {
                $q->where('event_id', $eventId);
            })
            ->latest();

        $bookings = $query->paginate(12)->withQueryString();

        return view('admin.bookings.index', compact('bookings', 'events'));
    }

    public function toggleAttendance(Booking $booking)
    {
        if ($booking->status === 'cancelled') {
            return back()->with('error', 'Cannot mark attendance for a cancelled booking.');
        }

        $newStatus = $booking->status === 'attended' ? 'confirmed' : 'attended';
        $booking->update(['status' => $newStatus]);

        $label = $newStatus === 'attended' ? 'marked as Attended' : 'set to Confirmed';
        return back()->with('success', "Booking {$booking->booking_reference} has been {$label}.");
    }

    public function cancel(Booking $booking)
    {
        if ($booking->status === 'cancelled') {
            return back()->with('error', 'Booking is already cancelled.');
        }

        \Illuminate\Support\Facades\DB::transaction(function () use ($booking) {
            $booking->update(['status' => 'cancelled']);
            Event::where('id', $booking->event_id)->increment('available_tickets', $booking->ticket_quantity);
        });

        return back()->with('success', "Booking {$booking->booking_reference} cancelled, and {$booking->ticket_quantity} tickets restored to inventory.");
    }

    public function exportCsv(Request $request)
    {
        $query = Booking::with(['user', 'event'])
            ->when($request->status, fn($q, $s) => $q->where('status', $s))
            ->when($request->event_id, fn($q, $id) => $q->where('event_id', $id))
            ->latest();

        $bookings = $query->get();

        $fileName = 'attendees_export_' . date('Y-m-d_His') . '.csv';

        $response = new StreamedResponse(function () use ($bookings) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [
                'Reference Code',
                'Attendee Name',
                'Email',
                'Phone',
                'Event Title',
                'Event Date',
                'City',
                'Ticket Quantity',
                'Unit Price (₹)',
                'Total Price (₹)',
                'Status',
                'Booked At',
            ]);

            foreach ($bookings as $b) {
                fputcsv($handle, [
                    $b->booking_reference,
                    $b->user ? $b->user->name : 'N/A',
                    $b->user ? $b->user->email : 'N/A',
                    $b->user ? $b->user->phone : '',
                    $b->event ? $b->event->title : 'N/A',
                    $b->event ? $b->event->event_date->format('Y-m-d') : '',
                    $b->event ? $b->event->city : '',
                    $b->ticket_quantity,
                    number_format($b->unit_price, 2),
                    number_format($b->total_price, 2),
                    ucfirst($b->status),
                    $b->created_at->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($handle);
        });

        $response->headers->set('Content-Type', 'text/csv');
        $response->headers->set('Content-Disposition', 'attachment; filename="' . $fileName . '"');

        return $response;
    }

    /**
     * Live QR Camera Scanner View.
     */
    public function scanner()
    {
        return view('admin.bookings.scanner');
    }

    /**
     * AJAX Verification of Scanned QR Codes.
     */
    public function verifyQr(Request $request)
    {
        $request->validate([
            'code' => ['required', 'string'],
        ]);

        $rawCode = trim($request->input('code'));

        if (preg_match('/EVT-[0-9]{4}-[A-Z0-9]{5}/', $rawCode, $matches)) {
            $reference = $matches[0];
        } else {
            $reference = $rawCode;
        }

        $booking = Booking::with(['user', 'event', 'ticketTier'])
            ->where('booking_reference', $reference)
            ->first();

        if (!$booking) {
            return response()->json([
                'success' => false,
                'status' => 'not_found',
                'message' => 'Ticket not found. Invalid QR code or reference.',
                'reference' => $reference,
            ], 404);
        }

        if ($booking->status === 'cancelled') {
            return response()->json([
                'success' => false,
                'status' => 'cancelled',
                'message' => 'Ticket is CANCELLED and invalid for entry.',
                'attendee' => $booking->user->name,
                'reference' => $booking->booking_reference,
                'event' => $booking->event->title,
            ], 422);
        }

        if ($booking->status === 'attended') {
            return response()->json([
                'success' => false,
                'status' => 'already_attended',
                'message' => 'ALREADY ATTENDED & CHECKED IN',
                'attendee' => $booking->user->name,
                'reference' => $booking->booking_reference,
                'event' => $booking->event->title,
                'checked_in_at' => $booking->checked_in_at ? $booking->checked_in_at->format('g:i A') : 'Earlier',
            ], 422);
        }

        $booking->update([
            'status' => 'attended',
            'checked_in_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'status' => 'admitted',
            'message' => 'ADMISSION GRANTED - PASS VERIFIED',
            'attendee' => $booking->user->name,
            'reference' => $booking->booking_reference,
            'event' => $booking->event->title,
            'tickets' => $booking->ticket_quantity,
            'tier' => $booking->ticketTier ? $booking->ticketTier->name : 'General Admission',
            'checked_in_at' => now()->format('g:i A'),
        ]);
    }
}
