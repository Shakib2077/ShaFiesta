<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\GalleryImage;
use App\Models\Setting;

class GalleryPublicController extends Controller
{
    public function index()
    {
        $galleries = GalleryImage::where('is_published', true)->orderBy('sort_order')->paginate(16);
        $categories = GalleryImage::where('is_published', true)->pluck('category')->unique()->values();
        $settings = Setting::first();

        return view('public.gallery', compact('galleries', 'categories', 'settings'));
    }
}
