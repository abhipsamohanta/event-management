<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Ticket - {{ $booking->booking_reference }}</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            margin: 0;
            padding: 20px;
            color: #1e293b;
            background: #ffffff;
            font-size: 13px;
        }
        .ticket-wrapper {
            border: 2px solid #6342e8;
            border-radius: 20px;
            overflow: hidden;
            max-width: 650px;
            margin: 0 auto;
        }
        .header {
            background-color: #6342e8;
            color: #ffffff;
            padding: 24px 30px;
        }
        .brand-name {
            font-size: 26px;
            font-weight: bold;
            margin: 0;
            letter-spacing: -0.5px;
        }
        .brand-slogan {
            font-size: 11px;
            opacity: 0.85;
            margin-top: 4px;
        }
        .badge-verified {
            float: right;
            background: #ffffff;
            color: #6342e8;
            font-size: 10px;
            font-weight: bold;
            padding: 6px 12px;
            border-radius: 12px;
            text-transform: uppercase;
        }
        .content {
            padding: 30px;
        }
        .event-title {
            font-size: 22px;
            font-weight: bold;
            color: #0f172a;
            margin: 0 0 10px 0;
        }
        .category-tag {
            display: inline-block;
            background: #f4f0ff;
            color: #6342e8;
            font-size: 10px;
            font-weight: bold;
            padding: 4px 10px;
            border-radius: 20px;
            text-transform: uppercase;
            margin-bottom: 20px;
        }
        .details-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 24px;
        }
        .details-table td {
            padding: 10px 0;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: top;
        }
        .label {
            font-size: 10px;
            color: #64748b;
            text-transform: uppercase;
            font-weight: bold;
            margin-bottom: 3px;
        }
        .value {
            font-size: 14px;
            color: #0f172a;
            font-weight: bold;
        }
        .qr-section {
            background: #f8fafc;
            border-radius: 16px;
            padding: 20px;
            border: 1px dashed #cbd5e1;
            text-align: center;
            margin-top: 20px;
        }
        .ref-code {
            font-family: monospace;
            font-size: 20px;
            font-weight: bold;
            color: #6342e8;
            letter-spacing: 2px;
            margin: 6px 0;
        }
        .footer-note {
            font-size: 10px;
            color: #94a3b8;
            margin-top: 20px;
            text-align: center;
            line-height: 1.5;
        }
        .clear {
            clear: both;
        }
    </style>
</head>
<body>

<div class="ticket-wrapper">
    <!-- Header -->
    <div class="header">
        <span class="badge-verified">Verified E-Pass</span>
        <h1 class="brand-name">EventHub</h1>
        <div class="brand-slogan">Plan • Book • Enjoy • Indian Rupee (₹) Verified</div>
        <div class="clear"></div>
    </div>

    <!-- Ticket Body -->
    <div class="content">
        <span class="category-tag">{{ $booking->event->category->name ?? 'Live Event' }}</span>
        <h2 class="event-title">{{ $booking->event->title }}</h2>

        <table class="details-table">
            <tr>
                <td width="50%">
                    <div class="label">Date & Time</div>
                    <div class="value">
                        {{ \Carbon\Carbon::parse($booking->event->event_date)->format('D, M d, Y') }}<br>
                        <span style="font-size: 12px; color: #475569;">
                            {{ \Carbon\Carbon::parse($booking->event->start_time)->format('g:i A') }}
                            @if($booking->event->end_time) - {{ \Carbon\Carbon::parse($booking->event->end_time)->format('g:i A') }} @endif
                        </span>
                    </div>
                </td>
                <td width="50%">
                    <div class="label">Venue & Location</div>
                    <div class="value">
                        {{ $booking->event->venue }}<br>
                        <span style="font-size: 12px; color: #475569;">{{ $booking->event->city }}</span>
                    </div>
                </td>
            </tr>
            <tr>
                <td>
                    <div class="label">Ticket Holder (Attendee)</div>
                    <div class="value">{{ $booking->user->name }}</div>
                    <div style="font-size: 11px; color: #64748b;">{{ $booking->user->email }}</div>
                </td>
                <td>
                    <div class="label">Passes & Tier</div>
                    <div class="value">
                        {{ $booking->ticket_quantity }} {{ Str::plural('Pass', $booking->ticket_quantity) }}
                        @if($booking->ticketTier)
                            <span style="font-size: 12px; color: #6342e8;">({{ $booking->ticketTier->name }})</span>
                        @endif
                    </div>
                    <div style="font-size: 11px; color: #059669; font-weight: bold;">
                        Status: {{ strtoupper($booking->status) }}
                    </div>
                </td>
            </tr>
            <tr>
                <td>
                    <div class="label">Total Amount Paid</div>
                    <div class="value" style="color: #059669;">
                        {{ $booking->total_price <= 0 ? 'Free Event' : '₹' . number_format($booking->total_price, 2) }}
                    </div>
                    @if($booking->discount_amount > 0)
                        <div style="font-size: 11px; color: #dc2626;">Discount: -₹{{ number_format($booking->discount_amount, 2) }}</div>
                    @endif
                </td>
                <td>
                    <div class="label">Payment Reference</div>
                    <div class="value" style="font-size: 12px; font-family: monospace;">
                        {{ $booking->payment_id ?: 'FREE_OR_DIRECT' }} ({{ strtoupper($booking->payment_method) }})
                    </div>
                </td>
            </tr>
        </table>

        <!-- QR Code Container -->
        <div class="qr-section">
            <div class="label">Admission Verification Code</div>
            <div class="ref-code">{{ $booking->booking_reference }}</div>
            <!-- Embedded QR Code using Google Chart QR API -->
            <div style="margin: 12px 0;">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=140x140&data={{ urlencode(route('bookings.ticket', $booking->booking_reference)) }}" 
                     alt="Ticket QR Code" width="130" height="130">
            </div>
            <div style="font-size: 11px; color: #64748b; font-weight: bold;">
                Scan with EventHub Organizer Scanner app at the gate for fast entry.
            </div>
        </div>

        <div class="footer-note">
            Please present this digital ticket or a printed copy upon arrival with a valid government ID.<br>
            Tickets are non-transferable unless permitted by the organizer. Powered by EventHub India.
        </div>
    </div>
</div>

</body>
</html>
