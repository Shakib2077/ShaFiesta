<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\WebsiteSetting;
use App\Support\Media;
use Illuminate\Http\Request;

class WebsiteSettingsController extends Controller
{
    public function index()
    {
        $settings = WebsiteSetting::getAll();
        return view('admin.website.settings', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            // Homepage
            'hero_title' => 'nullable|string|max:255',
            'hero_subtitle' => 'nullable|string|max:500',
            'welcome_message' => 'nullable|string|max:2000',
            'principal_message' => 'nullable|string|max:3000',
            'principal_name' => 'nullable|string|max:255',
            'announcement' => 'nullable|string|max:500',

            // About
            'about_history' => 'nullable|string|max:5000',
            'about_mission' => 'nullable|string|max:2000',
            'about_vision' => 'nullable|string|max:2000',
            'about_values' => 'nullable|string|max:2000',

            // Contact
            'contact_phone' => 'nullable|string|max:40',
            'contact_email' => 'nullable|string|max:120',
            'contact_address' => 'nullable|string|max:500',
            'office_hours' => 'nullable|string|max:200',
            'google_maps_embed' => 'nullable|string|max:2000',
            'emergency_contact' => 'nullable|string|max:40',

            // Social Media
            'facebook_url' => 'nullable|string|max:500',
            'youtube_url' => 'nullable|string|max:500',
            'instagram_url' => 'nullable|string|max:500',
            'linkedin_url' => 'nullable|string|max:500',
            'whatsapp_number' => 'nullable|string|max:20',

            // SEO
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|string|max:500',

            // Admission
            'admission_info' => 'nullable|string|max:3000',
            'admission_open' => 'boolean',

            // Footer
            'footer_text' => 'nullable|string|max:500',
            'footer_copyright' => 'nullable|string|max:255',
        ]);

        $validated['admission_open'] = $request->boolean('admission_open');

        foreach ($validated as $key => $value) {
            WebsiteSetting::set($key, $value);
        }

        // Handle image uploads
        if ($request->hasFile('hero_image_file')) {
            $path = $request->file('hero_image_file')->store('website', 'public');
            WebsiteSetting::set('hero_image', $path);
        }
        if ($request->hasFile('principal_photo_file')) {
            $path = $request->file('principal_photo_file')->store('website', 'public');
            WebsiteSetting::set('principal_photo', $path);
        }

        // Also update school settings for contact info
        if ($request->filled('contact_phone')) {
            SchoolSettingsHelper::set('general', 'phone', $request->contact_phone);
        }
        if ($request->filled('contact_email')) {
            SchoolSettingsHelper::set('general', 'email', $request->contact_email);
        }
        if ($request->filled('contact_address')) {
            SchoolSettingsHelper::set('general', 'address', $request->contact_address);
        }
        if ($request->filled('principal_name')) {
            SchoolSettingsHelper::set('general', 'principal_name', $request->principal_name);
        }

        return redirect()->route('admin.website-settings.index')
            ->with('success', 'Website settings updated successfully.');
    }
}

// Helper class to avoid circular dependency
class SchoolSettingsHelper
{
    public static function set(string $group, string $key, $value): void
    {
        Setting::updateOrCreate(['key' => $key], ['group' => $group, 'value' => $value]);
    }
}
