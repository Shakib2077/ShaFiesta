<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AcademicYearController extends Controller
{
    public function index(Request $request): View
    {
        $years = AcademicYear::query()
            ->withCount('students')
            ->when($request->filled('q'), fn ($q) => $q->where('name', 'like', '%'.$request->q.'%'))
            ->orderByDesc('start_date')
            ->paginate(10)
            ->withQueryString();

        return view('academics.academic-years.index', compact('years'));
    }

    public function create(): View
    {
        return view('academics.academic-years.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateData($request);

        if (! empty($data['is_active'])) {
            AcademicYear::query()->update(['is_active' => false]);
        }

        AcademicYear::create($data);

        return redirect()->route('academic-years.index')->with('success', 'Academic year created successfully.');
    }

    public function edit(AcademicYear $academicYear): View
    {
        return view('academics.academic-years.edit', compact('academicYear'));
    }

    public function update(Request $request, AcademicYear $academicYear): RedirectResponse
    {
        $data = $this->validateData($request, $academicYear->id);

        if (! empty($data['is_active'])) {
            AcademicYear::query()->update(['is_active' => false]);
        }

        $academicYear->update($data);

        return redirect()->route('academic-years.index')->with('success', 'Academic year updated successfully.');
    }

    public function destroy(AcademicYear $academicYear): RedirectResponse
    {
        if ($academicYear->students()->exists()) {
            return back()->with('error', 'This academic year has enrolled students and cannot be deleted.');
        }

        $academicYear->delete();

        return back()->with('success', 'Academic year deleted successfully.');
    }

    protected function validateData(Request $request, ?int $ignore = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:50', \Illuminate\Validation\Rule::unique('academic_years')->ignore($ignore)],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'is_active' => ['sometimes', 'boolean'],
        ]) + ['is_active' => $request->boolean('is_active')];
    }
}
