<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // Branding
            ['key' => 'brand_name', 'value' => 'EventHub', 'group' => 'branding'],
            ['key' => 'brand_slogan', 'value' => 'Plan • Book • Enjoy', 'group' => 'branding'],

            // Hero Section
            ['key' => 'hero_badge', 'value' => 'Your Ultimate Event Platform', 'group' => 'hero'],
            ['key' => 'hero_title_prefix', 'value' => 'Discover & Join', 'group' => 'hero'],
            ['key' => 'hero_title_highlight', 'value' => 'Amazing Events', 'group' => 'hero'],
            ['key' => 'hero_subtitle', 'value' => 'From conferences to concerts, workshops to webinars – find and book the best events near you.', 'group' => 'hero'],
            ['key' => 'hero_script_tag', 'value' => 'Make Memories Together', 'group' => 'hero'],
            ['key' => 'hero_image_url', 'value' => 'https://images.unsplash.com/photo-1470225620780-dba8ba36b745?w=1000&auto=format&fit=crop&q=80', 'group' => 'hero'],

            // Feature Highlights (4 Columns)
            ['key' => 'feature_1_title', 'value' => 'Easy Booking', 'group' => 'features'],
            ['key' => 'feature_1_desc', 'value' => 'Book events in just a few clicks', 'group' => 'features'],
            ['key' => 'feature_1_icon', 'value' => 'fa-regular fa-calendar-check', 'group' => 'features'],

            ['key' => 'feature_2_title', 'value' => 'Secure Payments', 'group' => 'features'],
            ['key' => 'feature_2_desc', 'value' => 'Your transactions are safe', 'group' => 'features'],
            ['key' => 'feature_2_icon', 'value' => 'fa-solid fa-shield-halved', 'group' => 'features'],

            ['key' => 'feature_3_title', 'value' => 'Exclusive Events', 'group' => 'features'],
            ['key' => 'feature_3_desc', 'value' => 'Get access to special events', 'group' => 'features'],
            ['key' => 'feature_3_icon', 'value' => 'fa-solid fa-users', 'group' => 'features'],

            ['key' => 'feature_4_title', 'value' => '24/7 Support', 'group' => 'features'],
            ['key' => 'feature_4_desc', 'value' => "We're here to help anytime", 'group' => 'features'],
            ['key' => 'feature_4_icon', 'value' => 'fa-solid fa-headset', 'group' => 'features'],

            // Upcoming Events Section Header
            ['key' => 'upcoming_section_title', 'value' => 'Upcoming Events', 'group' => 'upcoming'],
            ['key' => 'upcoming_section_subtitle', 'value' => "Don't miss out on these amazing events!", 'group' => 'upcoming'],

            // About Section
            ['key' => 'about_title', 'value' => 'About EventHub', 'group' => 'about'],
            ['key' => 'about_description', 'value' => 'EventHub is your ultimate gateway to concerts, technology summits, festive carnivals, and hands-on workshops across India. Book verified digital passes in Indian Rupees (₹) with instant QR codes.', 'group' => 'about'],

            // Contact Section
            ['key' => 'contact_title', 'value' => 'Get in Touch', 'group' => 'contact'],
            ['key' => 'contact_email', 'value' => 'support@eventhub.com', 'group' => 'contact'],
            ['key' => 'contact_phone', 'value' => '+91 98765 43210', 'group' => 'contact'],
            ['key' => 'contact_address', 'value' => 'Connaught Place, New Delhi, India', 'group' => 'contact'],

            // Razorpay Payment Gateway (Phase 1)
            ['key' => 'razorpay_enabled', 'value' => '1', 'group' => 'payments'],
            ['key' => 'razorpay_key_id', 'value' => 'rzp_test_1DP5mmOlF5G5ag', 'group' => 'payments'],
            ['key' => 'razorpay_key_secret', 'value' => 's8f92jfk29f92jf92', 'group' => 'payments'],

            // Brevo Email API (Phase 3)
            ['key' => 'brevo_enabled', 'value' => '1', 'group' => 'email'],
            ['key' => 'brevo_api_key', 'value' => 'xkeysib-placeholder-live-key', 'group' => 'email'],
            ['key' => 'brevo_sender_email', 'value' => 'tickets@eventhub.com', 'group' => 'email'],
            ['key' => 'brevo_sender_name', 'value' => 'EventHub India', 'group' => 'email'],

            // Multi-Vendor Marketplace (Phase 4)
            ['key' => 'platform_fee_percent', 'value' => '5.0', 'group' => 'marketplace'],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(
                ['key' => $setting['key']],
                ['value' => $setting['value'], 'group' => $setting['group']]
            );
        }
    }
}
