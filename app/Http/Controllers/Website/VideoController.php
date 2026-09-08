<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Video;
use Illuminate\Http\Request;

class VideoController extends Controller
{
    public function index(Request $request)
    {
        $query = Video::query();

        if ($category = $request->input('category')) {
            $query->where('category', $category);
        }

        $videos = $query->orderBy('sort_order')->latest()->paginate(15)->withQueryString();
        $categories = Video::pluck('category')->unique()->values();

        return view('admin.website.videos.index', compact('videos', 'categories'));
    }

    public function create()
    {
        return view('admin.website.videos.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'youtube_url' => 'required|url|max:500',
            'description' => 'nullable|string|max:500',
            'category' => 'nullable|string|max:100',
            'is_published' => 'boolean',
        ]);

        $validated['sort_order'] = Video::max('sort_order') + 1;

        Video::create($validated);

        return redirect()->route('admin.videos.index')
            ->with('success', 'Video added successfully.');
    }

    public function destroy(Video $video)
    {
        $video->delete();

        return redirect()->route('admin.videos.index')
            ->with('success', 'Video deleted successfully.');
    }
}
