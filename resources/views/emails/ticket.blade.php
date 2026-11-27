<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Your Digital Event Pass</title>
</head>
<body style="font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; background-color: #f8fafc; margin: 0; padding: 24px; color: #1e293b;">
    <table width="100%" border="0" cellspacing="0" cellpadding="0">
        <tr>
            <td align="center">
                <table width="600" border="0" cellspacing="0" cellpadding="0" style="background-color: #ffffff; border-radius: 24px; overflow: hidden; border: 1px solid #e2e8f0; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);">
                    <!-- Header -->
                    <tr>
                        <td style="background-color: #6342e8; padding: 32px 40px; text-align: center; color: #ffffff;">
                            <h1 style="margin: 0; font-size: 24px; font-weight: 800; letter-spacing: -0.5px;">EventHub</h1>
                            <p style="margin: 6px 0 0 0; font-size: 13px; opacity: 0.9;">Plan • Book • Enjoy</p>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding: 40px;">
                            <div style="text-align: center; margin-bottom: 30px;">
                                <span style="background-color: #ecfdf5; color: #059669; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; padding: 6px 16px; rounded: 9999px; border-radius: 20px;">
                                    Booking Confirmed
                                </span>
                                <h2 style="margin: 16px 0 6px 0; font-size: 22px; color: #0f172a;">Your E-Ticket is Ready!</h2>
                                <p style="margin: 0; font-size: 14px; color: #64748b;">
                                    Hi {{ $attendee->name }}, here are your official admission details for <strong>{{ $event->title }}</strong>.
                                </p>
                            </div>

                            <!-- Ticket Card -->
                            <table width="100%" border="0" cellspacing="0" cellpadding="0" style="background-color: #f8fafc; border-radius: 16px; border: 1px dashed #cbd5e1; margin-bottom: 24px;">
                                <tr>
                                    <td style="padding: 24px;">
                                        <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                            <tr>
                                                <td style="padding-bottom: 12px;">
                                                    <span style="font-size: 11px; font-weight: 700; color: #94a3b8; text-transform: uppercase;">Booking Reference</span>
                                                    <div style="font-size: 18px; font-weight: 800; color: #6342e8; font-family: monospace;">{{ $booking->booking_reference }}</div>
                                                </td>
                                                <td align="right" style="padding-bottom: 12px;">
                                                    <span style="font-size: 11px; font-weight: 700; color: #94a3b8; text-transform: uppercase;">Passes Count</span>
                                                    <div style="font-size: 18px; font-weight: 800; color: #0f172a;">{{ $booking->ticket_quantity }} {{ Str::plural('Ticket', $booking->ticket_quantity) }}</div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding-bottom: 12px;">
                                                    <span style="font-size: 11px; font-weight: 700; color: #94a3b8; text-transform: uppercase;">Date & Time</span>
                                                    <div style="font-size: 14px; font-weight: 700; color: #1e293b;">
                                                        {{ \Carbon\Carbon::parse($event->event_date)->format('D, M d, Y') }} at {{ \Carbon\Carbon::parse($event->start_time)->format('g:i A') }}
                                                    </div>
                                                </td>
                                                <td align="right" style="padding-bottom: 12px;">
                                                    <span style="font-size: 11px; font-weight: 700; color: #94a3b8; text-transform: uppercase;">Total Paid (₹)</span>
                                                    <div style="font-size: 16px; font-weight: 800; color: #059669;">
                                                        {{ $booking->total_price <= 0 ? 'Free' : '₹' . number_format($booking->total_price, 2) }}
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="2" style="border-top: 1px solid #e2e8f0; padding-top: 12px;">
                                                    <span style="font-size: 11px; font-weight: 700; color: #94a3b8; text-transform: uppercase;">Venue Location</span>
                                                    <div style="font-size: 14px; font-weight: 600; color: #334155;">{{ $event->venue }}, {{ $event->city }}</div>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            <div style="text-align: center; margin-top: 30px;">
                                <a href="{{ route('bookings.ticket', $booking->booking_reference) }}" 
                                   style="display: inline-block; background-color: #6342e8; color: #ffffff; text-decoration: none; font-size: 14px; font-weight: 700; padding: 14px 32px; border-radius: 9999px; box-shadow: 0 4px 12px rgba(99, 66, 232, 0.3);">
                                    View Digital QR Pass Online
                                </a>
                                <p style="font-size: 12px; color: #94a3b8; margin-top: 12px;">
                                    Present the QR code on your phone or print your ticket for entry verification.
                                </p>
                            </div>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #f8fafc; padding: 24px; text-align: center; font-size: 12px; color: #94a3b8; border-top: 1px solid #e2e8f0;">
                            &copy; {{ date('Y') }} EventHub India. All rights reserved.<br>
                            Need assistance? Email us at {{ \App\Models\Setting::get('contact_email', 'support@eventhub.com') }}
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
