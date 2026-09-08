<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\WhyChooseUs;
use Illuminate\Http\Request;

class WhyChooseUsController extends Controller
{
    public function index()
    {
        $features = WhyChooseUs::orderBy('sort_order')->get();
        return view('admin.website.why-choose-us.index', compact('features'));
    }

    public function create()
    {
        return view('admin.website.why-choose-us.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'icon' => 'nullable|string|max:50',
            'color' => 'nullable|string|in:green,gold,blue,purple',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        WhyChooseUs::create($validated);

        return redirect()->route('admin.why-choose-us.index')
            ->with('success', 'Feature created successfully.');
    }

    public function edit(WhyChooseUs $whyChooseUs)
    {
        return view('admin.website.why-choose-us.edit', ['feature' => $whyChooseUs]);
    }

    public function update(Request $request, WhyChooseUs $whyChooseUs)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'icon' => 'nullable|string|max:50',
            'color' => 'nullable|string|in:green,gold,blue,purple',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $whyChooseUs->update($validated);

        return redirect()->route('admin.why-choose-us.index')
            ->with('success', 'Feature updated successfully.');
    }

    public function destroy(WhyChooseUs $whyChooseUs)
    {
        $whyChooseUs->delete();
        return redirect()->route('admin.why-choose-us.index')
            ->with('success', 'Feature deleted successfully.');
    }
}
