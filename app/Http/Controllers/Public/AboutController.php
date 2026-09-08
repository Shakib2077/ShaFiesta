<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\WebsiteSetting;
use App\Models\Teacher;

class AboutController extends Controller
{
    public function index()
    {
        $settings = Setting::first();
        $websiteSettings = WebsiteSetting::getAll();
        $teachers = Teacher::where('status', 'active')->get();

        return view('public.about', compact('settings', 'websiteSettings', 'teachers'));
    }
}
