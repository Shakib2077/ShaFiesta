<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Models\Setting;

class FacilitiesPublicController extends Controller
{
    public function index()
    {
        $facilities = Facility::where('is_published', true)->orderBy('sort_order')->get();
        $settings = Setting::first();

        return view('public.facilities', compact('facilities', 'settings'));
    }
}
