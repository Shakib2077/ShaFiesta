<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Video;
use App\Models\Setting;

class VideosPublicController extends Controller
{
    public function index()
    {
        $videos = Video::where('is_published', true)->orderBy('sort_order')->get();
        $categories = $videos->pluck('category')->unique()->values();
        $settings = Setting::first();

        return view('public.videos', compact('videos', 'categories', 'settings'));
    }
}
