<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Notice;
use App\Models\Setting;

class NoticesPublicController extends Controller
{
    public function index()
    {
        $notices = Notice::where('is_published', true)->latest('publish_date')->paginate(10);
        $settings = Setting::first();

        return view('public.notices', compact('notices', 'settings'));
    }
}
