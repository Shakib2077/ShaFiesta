<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\HeroSlider;
use Illuminate\Http\Request;

class HeroSliderController extends Controller
{
    public function index()
    {
        $slides = HeroSlider::orderBy('sort_order')->get();
        return view('admin.website.hero-sliders.index', compact('slides'));
    }

    public function create()
    {
        return view('admin.website.hero-sliders.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:500',
            'description' => 'nullable|string|max:1000',
            'button_text' => 'nullable|string|max:100',
            'button_url' => 'nullable|string|max:500',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'overlay_color' => 'nullable|string|max:50',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        if ($request->hasFile('image')) {
            $validated['image_path'] = $request->file('image')->store('hero', 'public');
        }

        $validated['is_active'] = $request->boolean('is_active');
        HeroSlider::create($validated);

        return redirect()->route('admin.hero-sliders.index')
            ->with('success', 'Hero slide created successfully.');
    }

    public function edit(HeroSlider $heroSlider)
    {
        return view('admin.website.hero-sliders.edit', ['slide' => $heroSlider]);
    }

    public function update(Request $request, HeroSlider $heroSlider)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:500',
            'description' => 'nullable|string|max:1000',
            'button_text' => 'nullable|string|max:100',
            'button_url' => 'nullable|string|max:500',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'overlay_color' => 'nullable|string|max:50',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        if ($request->hasFile('image')) {
            $validated['image_path'] = $request->file('image')->store('hero', 'public');
        }

        $validated['is_active'] = $request->boolean('is_active');
        $heroSlider->update($validated);

        return redirect()->route('admin.hero-sliders.index')
            ->with('success', 'Hero slide updated successfully.');
    }

    public function destroy(HeroSlider $heroSlider)
    {
        $heroSlider->delete();
        return redirect()->route('admin.hero-sliders.index')
            ->with('success', 'Hero slide deleted successfully.');
    }
}
