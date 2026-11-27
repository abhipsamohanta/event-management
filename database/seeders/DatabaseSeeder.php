<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Event;
use App\Models\TicketTier;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Dynamic Site Settings (including Razorpay & Brevo)
        $this->call(SettingSeeder::class);

        // 2. Seed Users & Organizers
        $admin = User::firstOrCreate(
            ['email' => 'admin@eventflow.com'],
            [
                'name' => 'Admin Manager',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'phone' => '+91 98765 01928',
            ]
        );

        $organizer = User::firstOrCreate(
            ['email' => 'organizer@eventflow.com'],
            [
                'name' => 'Vikram Malhotra',
                'password' => Hash::make('password123'),
                'role' => 'organizer',
                'phone' => '+91 98765 11223',
            ]
        );

        $user1 = User::firstOrCreate(
            ['email' => 'jane@example.com'],
            [
                'name' => 'Jane Doe',
                'password' => Hash::make('password123'),
                'role' => 'user',
                'phone' => '+91 98765 01498',
            ]
        );

        $user2 = User::firstOrCreate(
            ['email' => 'alex@example.com'],
            [
                'name' => 'Alex Rivera',
                'password' => Hash::make('password123'),
                'role' => 'user',
                'phone' => '+91 98765 01877',
            ]
        );

        // 3. Seed Promo Codes (Coupons)
        Coupon::updateOrCreate(['code' => 'FESTIVAL20'], [
            'type' => 'percent',
            'value' => 20,
            'min_order_amount' => 500,
            'max_discount' => 500,
            'usage_limit' => 100,
            'is_active' => true,
        ]);

        Coupon::updateOrCreate(['code' => 'WELCOME100'], [
            'type' => 'fixed',
            'value' => 100,
            'min_order_amount' => 300,
            'max_discount' => 100,
            'usage_limit' => 500,
            'is_active' => true,
        ]);

        Coupon::updateOrCreate(['code' => 'VIPPASS'], [
            'type' => 'percent',
            'value' => 15,
            'min_order_amount' => 1000,
            'max_discount' => 1000,
            'usage_limit' => 50,
            'is_active' => true,
        ]);

        // 4. Seed Categories
        $categoriesData = [
            ['name' => 'Concert', 'slug' => 'concert', 'icon' => 'fa-solid fa-music'],
            ['name' => 'Conference', 'slug' => 'conference', 'icon' => 'fa-solid fa-briefcase'],
            ['name' => 'Festival', 'slug' => 'festival', 'icon' => 'fa-solid fa-star'],
            ['name' => 'Workshop', 'slug' => 'workshop', 'icon' => 'fa-solid fa-wrench'],
            ['name' => 'Technology', 'slug' => 'technology', 'icon' => 'fa-solid fa-microchip'],
            ['name' => 'Design & Creative', 'slug' => 'creative', 'icon' => 'fa-solid fa-palette'],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['slug']] = Category::updateOrCreate(['slug' => $cat['slug']], $cat);
        }

        // 5. Seed Events
        $eventsData = [
            [
                'category_id' => $categories['concert']->id,
                'organizer_id' => $organizer->id,
                'title' => 'Music Fiesta 2025',
                'slug' => 'music-fiesta-2025',
                'description' => "Get ready for an electrifying night of live music, featuring chart-topping bands, acoustic soloists, and sensational DJ sets under the stars.\n\nEnjoy food stalls, merchandise booths, and unforgettable musical vibes.",
                'banner_image' => 'https://images.unsplash.com/photo-1470225620780-dba8ba36b745?w=1200&auto=format&fit=crop&q=80',
                'venue' => 'Indira Gandhi Stadium',
                'city' => 'Delhi',
                'event_date' => Carbon::parse('2026-12-15')->isPast() ? Carbon::now()->addDays(20)->toDateString() : '2026-12-15',
                'start_time' => '19:00:00',
                'end_time' => '23:00:00',
                'price' => 1499.00,
                'total_tickets' => 500,
                'available_tickets' => 450,
                'status' => 'published',
            ],
            [
                'category_id' => $categories['conference']->id,
                'organizer_id' => $admin->id,
                'title' => 'Tech Innovations Summit',
                'slug' => 'tech-innovations-summit',
                'description' => "Explore groundbreaking innovations in artificial intelligence, cloud architectures, and web technologies with world-renowned industry leaders and architects.\n\nIncludes access to keynotes, panel discussions, and executive networking sessions.",
                'banner_image' => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=1200&auto=format&fit=crop&q=80',
                'venue' => 'Bharat Mandapam',
                'city' => 'New Delhi',
                'event_date' => Carbon::parse('2026-12-20')->isPast() ? Carbon::now()->addDays(25)->toDateString() : '2026-12-20',
                'start_time' => '09:00:00',
                'end_time' => '17:00:00',
                'price' => 2999.00,
                'total_tickets' => 350,
                'available_tickets' => 310,
                'status' => 'published',
            ],
            [
                'category_id' => $categories['festival']->id,
                'organizer_id' => $organizer->id,
                'title' => 'Christmas Carnival',
                'slug' => 'christmas-carnival',
                'description' => "Experience the magic of the holiday season with glowing festive lights, live carols, carnival games, artisan winter markets, and gourmet treats for the entire family.\n\nSpecial live performances and Santa meet-and-greet throughout the evening.",
                'banner_image' => 'https://images.unsplash.com/photo-1543258103-a62bdc069871?w=1200&auto=format&fit=crop&q=80',
                'venue' => 'Leisure Valley',
                'city' => 'Gurgaon',
                'event_date' => Carbon::parse('2026-12-25')->isPast() ? Carbon::now()->addDays(30)->toDateString() : '2026-12-25',
                'start_time' => '16:00:00',
                'end_time' => '22:00:00',
                'price' => 799.00,
                'total_tickets' => 600,
                'available_tickets' => 540,
                'status' => 'published',
            ],
            [
                'category_id' => $categories['workshop']->id,
                'organizer_id' => $admin->id,
                'title' => 'Web Development Workshop',
                'slug' => 'web-development-workshop',
                'description' => "A comprehensive live workshop focused on modern full-stack web development with PHP, Laravel, Tailwind CSS, and interactive UI frameworks.\n\nHands-on coding sessions, source code repositories, and certificate of completion included.",
                'banner_image' => 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=1200&auto=format&fit=crop&q=80',
                'venue' => 'Online Event',
                'city' => 'Online Event',
                'event_date' => Carbon::parse('2027-01-10')->isPast() ? Carbon::now()->addDays(45)->toDateString() : '2027-01-10',
                'start_time' => '18:00:00',
                'end_time' => '20:00:00',
                'price' => 499.00,
                'total_tickets' => 200,
                'available_tickets' => 185,
                'status' => 'published',
            ],
        ];

        $createdEvents = [];
        foreach ($eventsData as $data) {
            $createdEvents[] = Event::updateOrCreate(['slug' => $data['slug']], $data);
        }

        // 6. Seed Multi-Tier Passes for Events
        TicketTier::updateOrCreate(
            ['event_id' => $createdEvents[0]->id, 'name' => 'Early Bird Standing'],
            ['price' => 999.00, 'total_tickets' => 100, 'available_tickets' => 90, 'description' => 'Fast entry ticket']
        );
        TicketTier::updateOrCreate(
            ['event_id' => $createdEvents[0]->id, 'name' => 'General Admission'],
            ['price' => 1499.00, 'total_tickets' => 300, 'available_tickets' => 280, 'description' => 'Standard floor ticket']
        );
        TicketTier::updateOrCreate(
            ['event_id' => $createdEvents[0]->id, 'name' => 'VIP Front Row & Lounge'],
            ['price' => 2999.00, 'total_tickets' => 100, 'available_tickets' => 80, 'description' => 'Access to VIP lounge and front-stage viewing']
        );

        TicketTier::updateOrCreate(
            ['event_id' => $createdEvents[1]->id, 'name' => 'Student & Academic Pass'],
            ['price' => 999.00, 'total_tickets' => 50, 'available_tickets' => 45, 'description' => 'Valid with student ID']
        );
        TicketTier::updateOrCreate(
            ['event_id' => $createdEvents[1]->id, 'name' => 'Professional Delegate'],
            ['price' => 2999.00, 'total_tickets' => 250, 'available_tickets' => 220, 'description' => 'All keynotes and expo access']
        );
        TicketTier::updateOrCreate(
            ['event_id' => $createdEvents[1]->id, 'name' => 'Executive VIP Pass'],
            ['price' => 5999.00, 'total_tickets' => 50, 'available_tickets' => 45, 'description' => 'Networking dinner and speaker lounge']
        );

        // 7. Seed Initial Bookings
        if (count($createdEvents) >= 2) {
            Booking::firstOrCreate(
                ['booking_reference' => 'EVT-2026-X89K'],
                [
                    'user_id' => $user1->id,
                    'event_id' => $createdEvents[0]->id,
                    'ticket_quantity' => 2,
                    'unit_price' => $createdEvents[0]->price,
                    'total_price' => $createdEvents[0]->price * 2,
                    'payment_method' => 'razorpay',
                    'payment_id' => 'pay_mock_12345',
                    'status' => 'confirmed',
                ]
            );

            Booking::firstOrCreate(
                ['booking_reference' => 'EVT-2026-M42B'],
                [
                    'user_id' => $user2->id,
                    'event_id' => $createdEvents[1]->id,
                    'ticket_quantity' => 1,
                    'unit_price' => $createdEvents[1]->price,
                    'total_price' => $createdEvents[1]->price,
                    'payment_method' => 'razorpay',
                    'payment_id' => 'pay_mock_67890',
                    'status' => 'confirmed',
                ]
            );
        }
    }
}
