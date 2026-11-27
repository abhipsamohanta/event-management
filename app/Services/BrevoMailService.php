<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Setting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class BrevoMailService
{
    /**
     * Send booking confirmation and digital ticket via Brevo API
     */
    public static function sendTicketEmail(Booking $booking): array
    {
        $enabled = Setting::get('brevo_enabled', '0');
        $apiKey = Setting::get('brevo_api_key');
        $senderEmail = Setting::get('brevo_sender_email', 'tickets@eventhub.com');
        $senderName = Setting::get('brevo_sender_name', 'EventHub India');

        $attendee = $booking->user;
        $event = $booking->event;

        if (!$enabled || empty($apiKey) || str_contains($apiKey, 'placeholder')) {
            Log::info("Brevo Email simulated for booking {$booking->booking_reference} to {$attendee->email} (Brevo disabled or placeholder key)");
            return [
                'success' => true,
                'simulated' => true,
                'message' => 'Brevo is disabled or using placeholder key. Email simulated in logs.'
            ];
        }

        $htmlContent = view('emails.ticket', compact('booking', 'attendee', 'event'))->render();

        try {
            $response = Http::withHeaders([
                'api-key' => $apiKey,
                'accept' => 'application/json',
                'content-type' => 'application/json',
            ])->timeout(10)->post('https://api.brevo.com/v3/smtp/email', [
                'sender' => [
                    'name' => $senderName,
                    'email' => $senderEmail,
                ],
                'to' => [
                    [
                        'email' => $attendee->email,
                        'name' => $attendee->name,
                    ]
                ],
                'subject' => "🎟️ Your Ticket for {$event->title} [{$booking->booking_reference}]",
                'htmlContent' => $htmlContent,
            ]);

            if ($response->successful()) {
                Log::info("Brevo Email sent successfully for booking {$booking->booking_reference} to {$attendee->email}");
                return [
                    'success' => true,
                    'simulated' => false,
                    'messageId' => $response->json()['messageId'] ?? null,
                ];
            } else {
                Log::error("Brevo API error: " . $response->body());
                return [
                    'success' => false,
                    'simulated' => false,
                    'error' => $response->body(),
                ];
            }
        } catch (\Throwable $e) {
            Log::error("Brevo API exception: " . $e->getMessage());
            return [
                'success' => false,
                'simulated' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Send a test email from Admin Settings
     */
    public static function sendTestEmail(string $recipientEmail): array
    {
        $apiKey = Setting::get('brevo_api_key');
        $senderEmail = Setting::get('brevo_sender_email', 'tickets@eventhub.com');
        $senderName = Setting::get('brevo_sender_name', 'EventHub India');

        if (empty($apiKey) || str_contains($apiKey, 'placeholder')) {
            return [
                'success' => false,
                'message' => 'Please enter a valid Brevo API Key first.'
            ];
        }

        try {
            $response = Http::withHeaders([
                'api-key' => $apiKey,
                'accept' => 'application/json',
                'content-type' => 'application/json',
            ])->timeout(10)->post('https://api.brevo.com/v3/smtp/email', [
                'sender' => [
                    'name' => $senderName,
                    'email' => $senderEmail,
                ],
                'to' => [
                    [
                        'email' => $recipientEmail,
                        'name' => 'EventHub Admin Tester',
                    ]
                ],
                'subject' => '✅ Brevo API Connection Test - EventHub India',
                'htmlContent' => '<h3>Brevo API Connection Verified!</h3><p>Your Brevo API Key and dynamic sender credentials configured in EventHub Admin Settings are working properly.</p>',
            ]);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'message' => 'Test email successfully dispatched via Brevo API!'
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Brevo API Error: ' . $response->body()
                ];
            }
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'message' => 'Connection failed: ' . $e->getMessage()
            ];
        }
    }
}
