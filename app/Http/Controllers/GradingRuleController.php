<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\GradingRule;
use App\Models\GradingRuleItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GradingRuleController extends Controller
{
    public function index(): View
    {
        $rules = GradingRule::with(['academicYear', 'items'])->orderByDesc('is_default')->orderBy('name')->get();

        return view('settings.grading', compact('rules'));
    }

    public function create(): View
    {
        return view('settings.grading-form', [
            'rule' => null,
            'academicYears' => AcademicYear::orderByDesc('start_date')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'academic_year_id' => 'nullable|exists:academic_years,id',
            'is_default' => 'nullable|boolean',
        ]);
        $data['is_default'] = $request->boolean('is_default');

        if ($data['is_default']) {
            GradingRule::where('is_default', true)->update(['is_default' => false]);
        }

        $rule = GradingRule::create($data);

        $this->saveItems($rule, $request);

        return redirect()->route('grading-rules.index')->with('success', 'Grading rule created.');
    }

    public function edit(GradingRule $gradingRule): View
    {
        return view('settings.grading-form', [
            'rule' => $gradingRule,
            'academicYears' => AcademicYear::orderByDesc('start_date')->get(),
        ]);
    }

    public function update(Request $request, GradingRule $gradingRule): RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'academic_year_id' => 'nullable|exists:academic_years,id',
            'is_default' => 'nullable|boolean',
        ]);
        $data['is_default'] = $request->boolean('is_default');

        if ($data['is_default']) {
            GradingRule::where('is_default', true)->where('id', '!=', $gradingRule->id)->update(['is_default' => false]);
        }

        $gradingRule->update($data);
        $gradingRule->items()->delete();
        $this->saveItems($gradingRule, $request);

        return redirect()->route('grading-rules.index')->with('success', 'Grading rule updated.');
    }

    public function destroy(GradingRule $gradingRule): RedirectResponse
    {
        $gradingRule->delete();

        return back()->with('success', 'Grading rule deleted.');
    }

    protected function saveItems(GradingRule $rule, Request $request): void
    {
        $letters = $request->input('grade_letter', []);
        $mins = $request->input('min_pct', []);
        $maxs = $request->input('max_pct', []);
        $points = $request->input('grade_point', []);
        $descs = $request->input('description', []);

        foreach ($letters as $i => $letter) {
            if (empty($letter)) continue;
            $rule->items()->create([
                'grade_letter' => $letter,
                'min_pct' => $mins[$i] ?? 0,
                'max_pct' => $maxs[$i] ?? 100,
                'grade_point' => $points[$i] ?? 0,
                'description' => $descs[$i] ?? null,
                'sort_order' => $i,
            ]);
        }
    }
}
