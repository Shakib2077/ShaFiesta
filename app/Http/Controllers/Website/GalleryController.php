<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\GalleryImage;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index(Request $request)
    {
        $query = GalleryImage::query();

        if ($category = $request->input('category')) {
            $query->where('category', $category);
        }

        $images = $query->orderBy('sort_order')->latest()->paginate(20)->withQueryString();
        $categories = GalleryImage::pluck('category')->unique()->values();

        return view('admin.website.gallery.index', compact('images', 'categories'));
    }

    public function create()
    {
        return view('admin.website.gallery.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,jpg,png,webp|max:5120',
            'category' => 'nullable|string|max:100',
            'album' => 'nullable|string|max:100',
            'description' => 'nullable|string|max:500',
            'is_published' => 'boolean',
        ]);

        if ($request->hasFile('image')) {
            $validated['image_path'] = $request->file('image')->store('gallery', 'public');
        }

        $validated['sort_order'] = GalleryImage::max('sort_order') + 1;

        GalleryImage::create($validated);

        return redirect()->route('admin.gallery.index')
            ->with('success', 'Image uploaded successfully.');
    }

    public function destroy(GalleryImage $image)
    {
        if ($image->image_path && \Storage::disk('public')->exists($image->image_path)) {
            \Storage::disk('public')->delete($image->image_path);
        }

        $image->delete();

        return redirect()->route('admin.gallery.index')
            ->with('success', 'Image deleted successfully.');
    }
}
