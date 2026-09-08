<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\SchoolStatistic;
use Illuminate\Http\Request;

class SchoolStatisticController extends Controller
{
    public function index()
    {
        $statistics = SchoolStatistic::orderBy('sort_order')->get();
        return view('admin.website.statistics.index', compact('statistics'));
    }

    public function create()
    {
        return view('admin.website.statistics.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'label' => 'required|string|max:100',
            'value' => 'required|integer|min:0',
            'icon' => 'nullable|string|max:50',
            'color' => 'nullable|string|in:green,gold,blue,purple',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        SchoolStatistic::create($validated);

        return redirect()->route('admin.statistics.index')
            ->with('success', 'Statistic created successfully.');
    }

    public function edit(SchoolStatistic $statistic)
    {
        return view('admin.website.statistics.edit', ['statistic' => $statistic]);
    }

    public function update(Request $request, SchoolStatistic $statistic)
    {
        $validated = $request->validate([
            'label' => 'required|string|max:100',
            'value' => 'required|integer|min:0',
            'icon' => 'nullable|string|max:50',
            'color' => 'nullable|string|in:green,gold,blue,purple',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $statistic->update($validated);

        return redirect()->route('admin.statistics.index')
            ->with('success', 'Statistic updated successfully.');
    }

    public function destroy(SchoolStatistic $statistic)
    {
        $statistic->delete();
        return redirect()->route('admin.statistics.index')
            ->with('success', 'Statistic deleted successfully.');
    }
}
