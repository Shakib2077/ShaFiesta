<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Teacher;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SectionController extends Controller
{
    public function index(Request $request): View
    {
        $sections = Section::query()
            ->with(['schoolClass', 'classTeacher'])
            ->withCount('students')
            ->when($request->filled('class_id'), fn ($q) => $q->where('class_id', $request->class_id))
            ->when($request->filled('q'), function ($q) use ($request) {
                $q->whereHas('schoolClass', fn ($c) => $c->where('name', 'like', '%'.$request->q.'%'))
                    ->orWhere('name', 'like', '%'.$request->q.'%');
            })
            ->orderBy('class_id')
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        $classes = SchoolClass::orderBy('name')->get();

        return view('academics.sections.index', compact('sections', 'classes'));
    }

    public function create(): View
    {
        return view('academics.sections.create', [
            'classes' => SchoolClass::orderBy('name')->get(),
            'teachers' => Teacher::where('status', 'active')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateData($request);
        Section::create($data);

        return redirect()->route('sections.index')->with('success', 'Section created successfully.');
    }

    public function edit(Section $section): View
    {
        return view('academics.sections.edit', [
            'section' => $section,
            'classes' => SchoolClass::orderBy('name')->get(),
            'teachers' => Teacher::where('status', 'active')->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Section $section): RedirectResponse
    {
        $data = $this->validateData($request, $section->id);
        $section->update($data);

        return redirect()->route('sections.index')->with('success', 'Section updated successfully.');
    }

    public function destroy(Section $section): RedirectResponse
    {
        if ($section->students()->count() > 0) {
            return back()->with('error', 'Students are enrolled in this section. Move or delete them first.');
        }

        $section->delete();

        return back()->with('success', 'Section deleted successfully.');
    }

    public function sectionsOfClass(SchoolClass $schoolClass): JsonResponse
    {
        return response()->json(
            $schoolClass->sections()->orderBy('name')->get(['id', 'name'])
        );
    }

    protected function validateData(Request $request, ?int $ignore = null): array
    {
        return $request->validate([
            'class_id' => ['required', 'exists:classes,id'],
            'name' => ['required', 'string', 'max:50', Rule::unique('sections')->where('class_id', $request->class_id)->ignore($ignore)],
            'room' => ['nullable', 'string', 'max:50'],
            'capacity' => ['required', 'integer', 'min:1', 'max:300'],
            'class_teacher_id' => ['nullable', 'exists:teachers,id'],
        ]);
    }
}
