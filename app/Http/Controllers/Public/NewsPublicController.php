<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\Setting;

class NewsPublicController extends Controller
{
    public function index()
    {
        $news = News::where('is_published', true)->latest('published_at')->paginate(9);
        $settings = Setting::first();

        return view('public.news', compact('news', 'settings'));
    }

    public function show(News $news)
    {
        if (!$news->is_published) {
            abort(404);
        }

        $related = News::where('is_published', true)
            ->where('id', '!=', $news->id)
            ->latest('published_at')
            ->take(3)
            ->get();

        $settings = Setting::first();

        return view('public.news-detail', compact('news', 'related', 'settings'));
    }
}
