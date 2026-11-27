<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\BrevoMailService;
use Illuminate\Http\Request;

class AdminSettingController extends Controller
{
    public function index()
    {
        $settings = Setting::all()->pluck('value', 'key')->toArray();

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        // 1. Handle Custom Site Logo Upload
        if ($request->hasFile('site_logo')) {
            $request->validate([
                'site_logo' => ['file', 'mimes:jpeg,png,jpg,gif,svg,webp', 'max:4096'],
            ]);

            $logoFile = $request->file('site_logo');
            $logoName = 'logo_' . time() . '.' . $logoFile->getClientOriginalExtension();
            $uploadPath = public_path('uploads/branding');

            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }

            // Remove old file if exists
            $oldLogo = Setting::get('site_logo');
            if ($oldLogo && file_exists(public_path($oldLogo))) {
                @unlink(public_path($oldLogo));
            }

            $logoFile->move($uploadPath, $logoName);
            Setting::set('site_logo', 'uploads/branding/' . $logoName, 'branding');
        } elseif ($request->boolean('remove_site_logo')) {
            $oldLogo = Setting::get('site_logo');
            if ($oldLogo && file_exists(public_path($oldLogo))) {
                @unlink(public_path($oldLogo));
            }
            Setting::set('site_logo', '', 'branding');
        }

        // 2. Handle Custom Favicon Upload
        if ($request->hasFile('site_favicon')) {
            $request->validate([
                'site_favicon' => ['file', 'mimes:ico,png,svg,jpg,jpeg,webp', 'max:2048'],
            ]);

            $faviconFile = $request->file('site_favicon');
            $faviconName = 'favicon_' . time() . '.' . $faviconFile->getClientOriginalExtension();
            $uploadPath = public_path('uploads/branding');

            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }

            // Remove old file if exists
            $oldFavicon = Setting::get('site_favicon');
            if ($oldFavicon && file_exists(public_path($oldFavicon))) {
                @unlink(public_path($oldFavicon));
            }

            $faviconFile->move($uploadPath, $faviconName);
            Setting::set('site_favicon', 'uploads/branding/' . $faviconName, 'branding');
        } elseif ($request->boolean('remove_site_favicon')) {
            $oldFavicon = Setting::get('site_favicon');
            if ($oldFavicon && file_exists(public_path($oldFavicon))) {
                @unlink(public_path($oldFavicon));
            }
            Setting::set('site_favicon', '', 'branding');
        }

        // 3. Process All Other Text & Toggle Settings
        $data = $request->except([
            '_token', '_method', 
            'site_logo', 'site_favicon', 
            'remove_site_logo', 'remove_site_favicon'
        ]);

        // Checkboxes handling if unchecked
        if (!$request->has('razorpay_enabled')) {
            $data['razorpay_enabled'] = '0';
        }
        if (!$request->has('brevo_enabled')) {
            $data['brevo_enabled'] = '0';
        }

        // Group mapping for clarity
        $groups = [
            'brand_name' => 'branding',
            'brand_slogan' => 'branding',
            'site_logo' => 'branding',
            'site_favicon' => 'branding',
            'hero_badge' => 'hero',
            'hero_title_prefix' => 'hero',
            'hero_title_highlight' => 'hero',
            'hero_subtitle' => 'hero',
            'hero_script_tag' => 'hero',
            'hero_image_url' => 'hero',
            'feature_1_title' => 'features',
            'feature_1_desc' => 'features',
            'feature_1_icon' => 'features',
            'feature_2_title' => 'features',
            'feature_2_desc' => 'features',
            'feature_2_icon' => 'features',
            'feature_3_title' => 'features',
            'feature_3_desc' => 'features',
            'feature_3_icon' => 'features',
            'feature_4_title' => 'features',
            'feature_4_desc' => 'features',
            'feature_4_icon' => 'features',
            'upcoming_section_title' => 'upcoming',
            'upcoming_section_subtitle' => 'upcoming',
            'about_title' => 'about',
            'about_description' => 'about',
            'contact_title' => 'contact',
            'contact_email' => 'contact',
            'contact_phone' => 'contact',
            'contact_address' => 'contact',
            // Razorpay Gateway
            'razorpay_enabled' => 'payments',
            'razorpay_key_id' => 'payments',
            'razorpay_key_secret' => 'payments',
            // Brevo Email API
            'brevo_enabled' => 'email',
            'brevo_api_key' => 'email',
            'brevo_sender_email' => 'email',
            'brevo_sender_name' => 'email',
            // Multi-Vendor Platform Commission
            'platform_fee_percent' => 'marketplace',
        ];

        foreach ($data as $key => $value) {
            $group = $groups[$key] ?? 'general';
            Setting::set($key, $value ?? '', $group);
        }

        return redirect()->route('admin.settings.index')
            ->with('success', 'Site settings, logo, favicon, and credentials updated successfully!');
    }

    public function testBrevo(Request $request)
    {
        $request->validate([
            'test_email' => ['required', 'email'],
        ]);

        $result = BrevoMailService::sendTestEmail($request->input('test_email'));

        if ($result['success']) {
            return back()->with('success', $result['message']);
        } else {
            return back()->with('error', $result['message']);
        }
    }
}
