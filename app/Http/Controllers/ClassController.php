<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ClassController extends Controller
{
    public function index(Request $request): View
    {
        $classes = SchoolClass::query()
            ->withCount(['students', 'sections', 'subjects'])
            ->when($request->filled('q'), fn ($q) => $q->where('name', 'like', '%'.$request->q.'%')
                ->orWhere('code', 'like', '%'.$request->q.'%'))
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('academics.classes.index', compact('classes'));
    }

    public function create(): View
    {
        return view('academics.classes.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateData($request);
        $data['code'] = Str::upper($request->code);

        SchoolClass::create($data);

        return redirect()->route('classes.index')->with('success', 'Class created successfully.');
    }

    public function edit(SchoolClass $schoolClass): View
    {
        return view('academics.classes.edit', compact('schoolClass'));
    }

    public function update(Request $request, SchoolClass $schoolClass): RedirectResponse
    {
        $data = $this->validateData($request, $schoolClass->id);
        $data['code'] = Str::upper($request->code);

        $schoolClass->update($data);

        return redirect()->route('classes.index')->with('success', 'Class updated successfully.');
    }

    public function destroy(SchoolClass $schoolClass): RedirectResponse
    {
        if ($schoolClass->students()->count() > 0) {
            return back()->with('error', 'Students are enrolled in this class. Move or delete them first.');
        }

        $schoolClass->delete();

        return back()->with('success', 'Class deleted successfully.');
    }

    protected function validateData(Request $request, ?int $ignore = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'code' => ['required', 'string', 'max:30', Rule::unique('classes')->ignore($ignore)],
            'capacity' => ['required', 'integer', 'min:1', 'max:200'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);
    }
}
