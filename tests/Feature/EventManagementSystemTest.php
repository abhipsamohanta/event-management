<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Category;
use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class EventManagementSystemTest extends TestCase
{
    use DatabaseTransactions;

    protected $admin;
    protected $user;
    protected $category;
    protected $event;

    protected function setUp(): void
    {
        parent::setUp();

        // Admin User
        $this->admin = User::firstOrCreate(
            ['email' => 'admin@test.com'],
            ['name' => 'Admin Tester', 'password' => Hash::make('password123'), 'role' => 'admin']
        );

        // Regular User
        $this->user = User::firstOrCreate(
            ['email' => 'user@test.com'],
            ['name' => 'User Tester', 'password' => Hash::make('password123'), 'role' => 'user']
        );

        // Category
        $this->category = Category::firstOrCreate(
            ['slug' => 'tech-test'],
            ['name' => 'Tech Test', 'icon' => 'cpu-chip']
        );

        // Event
        $this->event = Event::firstOrCreate(
            ['slug' => 'automated-test-summit'],
            [
                'category_id' => $this->category->id,
                'title' => 'Automated Test Summit',
                'description' => 'Test event description for automated testing.',
                'banner_image' => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87',
                'venue' => 'Test Hall 1',
                'city' => 'San Francisco',
                'event_date' => now()->addDays(10)->toDateString(),
                'start_time' => '10:00:00',
                'end_time' => '16:00:00',
                'price' => 50.00,
                'total_tickets' => 20,
                'available_tickets' => 20,
                'status' => 'published',
            ]
        );
    }

    public function test_landing_page_renders_successfully()
    {
        $response = $this->get(route('home'));
        $response->assertStatus(200);
        $response->assertSee('Discover');
        $response->assertSee('Amazing Events');
        $response->assertSee('Automated Test Summit');
    }

    public function test_admin_can_manage_dynamic_site_settings()
    {
        $response = $this->actingAs($this->admin)->get(route('admin.settings.index'));
        $response->assertStatus(200);
        $response->assertSee('Manage Landing Page & Branding Content', false);

        // Update settings via admin form
        $postResponse = $this->actingAs($this->admin)->post(route('admin.settings.update'), [
            'brand_name' => 'EventHub Pro',
            'hero_badge' => 'India\'s #1 Live Event Platform',
            'hero_title_prefix' => 'Explore & Experience',
            'hero_title_highlight' => 'Unforgettable Nights',
        ]);
        $postResponse->assertRedirect(route('admin.settings.index'));

        // Verify the dynamic values appear directly on the homepage
        $homeResponse = $this->get(route('home'));
        $homeResponse->assertStatus(200);
        $homeResponse->assertSee('EventHub Pro');
        $homeResponse->assertSee('India&#039;s #1 Live Event Platform', false);
        $homeResponse->assertSee('Explore &amp; Experience', false);
        $homeResponse->assertSee('Unforgettable Nights');
    }

    public function test_events_catalog_and_filtering()
    {
        $response = $this->get(route('events.index', ['search' => 'Automated']));
        $response->assertStatus(200);
        $response->assertSee('Automated Test Summit');
    }

    public function test_event_detail_page_renders()
    {
        // Guest sees Sign In prompt
        $response = $this->get(route('events.show', $this->event->slug));
        $response->assertStatus(200);
        $response->assertSee($this->event->title);
        $response->assertSee('Sign In to Book Tickets');

        // Authenticated user sees booking button
        $authResponse = $this->actingAs($this->user)->get(route('events.show', $this->event->slug));
        $authResponse->assertStatus(200);
        $authResponse->assertSee('Book Tickets');
    }

    public function test_authenticated_user_can_book_tickets()
    {
        $initialCapacity = $this->event->fresh()->available_tickets;

        $response = $this->actingAs($this->user)->post(route('bookings.store', $this->event->id), [
            'ticket_quantity' => 2,
        ]);

        $this->event->refresh();

        // Assert 2 tickets were decremented
        $this->assertEquals($initialCapacity - 2, $this->event->available_tickets);

        // Assert booking exists in database
        $booking = Booking::where('user_id', $this->user->id)->where('event_id', $this->event->id)->latest()->first();
        $this->assertNotNull($booking);
        $this->assertEquals(2, $booking->ticket_quantity);
        $this->assertEquals(100.00, (float)$booking->total_price);
        $this->assertStringStartsWith('EVT-', $booking->booking_reference);

        // Assert redirect to ticket view
        $response->assertRedirect(route('bookings.ticket', $booking->booking_reference));
    }

    public function test_overselling_prevention()
    {
        $response = $this->actingAs($this->user)->post(route('bookings.store', $this->event->id), [
            'ticket_quantity' => 10,
        ]);

        $this->assertLessThanOrEqual(20, $this->event->fresh()->available_tickets);
    }

    public function test_digital_ticket_renders_with_reference()
    {
        $booking = Booking::create([
            'booking_reference' => Booking::generateReference(),
            'user_id' => $this->user->id,
            'event_id' => $this->event->id,
            'ticket_quantity' => 1,
            'unit_price' => 50.00,
            'total_price' => 50.00,
            'status' => 'confirmed',
        ]);

        $response = $this->actingAs($this->user)->get(route('bookings.ticket', $booking->booking_reference));
        $response->assertStatus(200);
        $response->assertSee($booking->booking_reference);
        $response->assertSee('Verification Code');
    }

    public function test_user_can_view_my_bookings_list()
    {
        $booking = Booking::create([
            'booking_reference' => Booking::generateReference(),
            'user_id' => $this->user->id,
            'event_id' => $this->event->id,
            'ticket_quantity' => 1,
            'unit_price' => 50.00,
            'total_price' => 50.00,
            'status' => 'confirmed',
        ]);

        $response = $this->actingAs($this->user)->get(route('user.bookings'));
        $response->assertStatus(200);
        $response->assertSee($booking->booking_reference);
        $response->assertSee('PDF Ticket');
    }

    public function test_booking_cancellation_restores_tickets()
    {
        $booking = Booking::create([
            'booking_reference' => Booking::generateReference(),
            'user_id' => $this->user->id,
            'event_id' => $this->event->id,
            'ticket_quantity' => 3,
            'unit_price' => 50.00,
            'total_price' => 150.00,
            'status' => 'confirmed',
        ]);

        $initialTickets = $this->event->fresh()->available_tickets;

        $response = $this->actingAs($this->user)->post(route('bookings.cancel', $booking->id));

        $booking->refresh();
        $this->assertEquals('cancelled', $booking->status);
        $this->assertEquals($initialTickets + 3, $this->event->fresh()->available_tickets);
    }

    public function test_admin_portal_blocks_regular_user()
    {
        $response = $this->actingAs($this->user)->get(route('admin.dashboard'));
        $response->assertRedirect(route('home'));
    }

    public function test_admin_can_access_dashboard_and_export_csv()
    {
        $response = $this->actingAs($this->admin)->get(route('admin.dashboard'));
        $response->assertStatus(200);
        $response->assertSee('KPI Overview');
        $response->assertSee('Total Revenue');

        // Test CSV export
        $csvResponse = $this->actingAs($this->admin)->get(route('admin.bookings.export'));
        $csvResponse->assertStatus(200);
        $this->assertTrue(str_contains($csvResponse->headers->get('content-type'), 'text/csv'));
    }

    public function test_user_can_download_pdf_ticket()
    {
        $booking = Booking::create([
            'booking_reference' => Booking::generateReference(),
            'user_id' => $this->user->id,
            'event_id' => $this->event->id,
            'ticket_quantity' => 1,
            'unit_price' => 50.00,
            'total_price' => 50.00,
            'status' => 'confirmed',
        ]);

        $response = $this->actingAs($this->user)->get(route('bookings.pdf', $booking->booking_reference));
        $response->assertStatus(200);
        $this->assertTrue(str_contains($response->headers->get('content-type'), 'application/pdf'));
    }

    public function test_coupon_code_can_be_applied_and_reduces_price()
    {
        \App\Models\Coupon::create([
            'code' => 'SAVE20TEST',
            'type' => 'percent',
            'value' => 20,
            'min_order_amount' => 100,
            'is_active' => true,
        ]);

        $response = $this->postJson(route('coupons.apply'), [
            'coupon_code' => 'SAVE20TEST',
            'amount' => 500.00,
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'valid' => true,
            'code' => 'SAVE20TEST',
            'discount' => 100.00,
            'new_total' => 400.00,
        ]);
    }

    public function test_gate_qr_scanner_verifies_admission()
    {
        $booking = Booking::create([
            'booking_reference' => Booking::generateReference(),
            'user_id' => $this->user->id,
            'event_id' => $this->event->id,
            'ticket_quantity' => 2,
            'unit_price' => 50.00,
            'total_price' => 100.00,
            'status' => 'confirmed',
        ]);

        $scannerView = $this->actingAs($this->admin)->get(route('admin.bookings.scanner'));
        $scannerView->assertStatus(200);
        $scannerView->assertSee('Live Camera Stream');

        // Verify valid ticket
        $verifyResponse = $this->actingAs($this->admin)->postJson(route('admin.bookings.verify-qr'), [
            'code' => $booking->booking_reference,
        ]);

        $verifyResponse->assertStatus(200);
        $verifyResponse->assertJson([
            'success' => true,
            'status' => 'admitted',
        ]);

        $this->assertEquals('attended', $booking->fresh()->status);

        // Second scan must reject as already attended
        $secondScan = $this->actingAs($this->admin)->postJson(route('admin.bookings.verify-qr'), [
            'code' => $booking->booking_reference,
        ]);

        $secondScan->assertStatus(422);
        $secondScan->assertJson([
            'success' => false,
            'status' => 'already_attended',
        ]);
    }

    public function test_organizer_portal_and_event_creation()
    {
        $organizer = User::create([
            'name' => 'Independent Organizer',
            'email' => 'indie.org@example.com',
            'password' => bcrypt('password123'),
            'role' => 'organizer',
        ]);

        // Regular user blocked from organizer portal
        $blockedResponse = $this->actingAs($this->user)->get(route('organizer.dashboard'));
        $blockedResponse->assertRedirect(route('home'));

        // Organizer can access dashboard
        $dashboardResponse = $this->actingAs($organizer)->get(route('organizer.dashboard'));
        $dashboardResponse->assertStatus(200);
        $dashboardResponse->assertSee('Gross Sales');

        // Organizer can create an event
        $createResponse = $this->actingAs($organizer)->post(route('organizer.events.store'), [
            'category_id' => $this->category->id,
            'title' => 'Indie Music Night in Delhi',
            'description' => 'A wonderful acoustic night featuring independent musicians.',
            'venue' => 'Siri Fort Auditorium',
            'city' => 'Delhi',
            'event_date' => now()->addDays(15)->toDateString(),
            'start_time' => '19:00',
            'end_time' => '22:00',
            'price' => 799.00,
            'total_tickets' => 300,
        ]);

        $createResponse->assertRedirect(route('organizer.events.index'));
        $this->assertDatabaseHas('events', [
            'title' => 'Indie Music Night in Delhi',
            'organizer_id' => $organizer->id,
            'city' => 'Delhi',
        ]);
    }

    public function test_admin_can_manage_razorpay_and_brevo_credentials()
    {
        $response = $this->actingAs($this->admin)->post(route('admin.settings.update'), [
            'razorpay_enabled' => '1',
            'razorpay_key_id' => 'rzp_live_testkey123',
            'razorpay_key_secret' => 'rzp_sec_testsecret456',
            'brevo_enabled' => '1',
            'brevo_api_key' => 'xkeysib-livekey789',
            'brevo_sender_email' => 'vip@eventhub.com',
            'brevo_sender_name' => 'EventHub VIP Desk',
            'platform_fee_percent' => '7.5',
        ]);

        $response->assertRedirect(route('admin.settings.index'));

        $this->assertEquals('1', \App\Models\Setting::get('razorpay_enabled'));
        $this->assertEquals('rzp_live_testkey123', \App\Models\Setting::get('razorpay_key_id'));
        $this->assertEquals('xkeysib-livekey789', \App\Models\Setting::get('brevo_api_key'));
        $this->assertEquals('7.5', \App\Models\Setting::get('platform_fee_percent'));
    }

    public function test_admin_can_upload_and_manage_logo_and_favicon()
    {
        $pngContent = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
        $logo = UploadedFile::fake()->createWithContent('custom_logo.png', $pngContent);

        $svgContent = '<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32"><rect width="32" height="32" fill="#6342e8"/></svg>';
        $favicon = UploadedFile::fake()->createWithContent('custom_favicon.svg', $svgContent);

        $response = $this->actingAs($this->admin)->post(route('admin.settings.update'), [
            'brand_name' => 'EventHub Test',
            'site_logo' => $logo,
            'site_favicon' => $favicon,
        ]);

        $response->assertRedirect(route('admin.settings.index'));

        $savedLogo = \App\Models\Setting::get('site_logo');
        $savedFavicon = \App\Models\Setting::get('site_favicon');

        $this->assertNotEmpty($savedLogo);
        $this->assertFileExists(public_path($savedLogo));

        $this->assertNotEmpty($savedFavicon);
        $this->assertFileExists(public_path($savedFavicon));

        // Test removing logo and favicon
        $removeResponse = $this->actingAs($this->admin)->post(route('admin.settings.update'), [
            'remove_site_logo' => '1',
            'remove_site_favicon' => '1',
        ]);

        $removeResponse->assertRedirect(route('admin.settings.index'));
        $this->assertEmpty(\App\Models\Setting::get('site_logo'));
        $this->assertEmpty(\App\Models\Setting::get('site_favicon'));
    }
}
