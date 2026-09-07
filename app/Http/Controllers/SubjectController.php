<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use App\Models\Subject;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SubjectController extends Controller
{
    public function index(Request $request): View
    {
        $subjects = Subject::query()
            ->with(['schoolClass'])
            ->withCount('teachers')
            ->when($request->filled('class_id'), fn ($q) => $q->where('class_id', $request->class_id))
            ->when($request->filled('type'), fn ($q) => $q->where('type', $request->type))
            ->when($request->filled('q'), function ($q) use ($request) {
                $q->where('name', 'like', '%'.$request->q.'%')
                    ->orWhere('code', 'like', '%'.$request->q.'%');
            })
            ->orderBy('class_id')
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        $classes = SchoolClass::orderBy('name')->get();

        return view('academics.subjects.index', compact('subjects', 'classes'));
    }

    public function create(): View
    {
        return view('academics.subjects.create', [
            'classes' => SchoolClass::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateData($request);
        $data['code'] = Str::upper($request->code);
        Subject::create($data);

        return redirect()->route('subjects.index')->with('success', 'Subject created successfully.');
    }

    public function edit(Subject $subject): View
    {
        return view('academics.subjects.edit', [
            'subject' => $subject,
            'classes' => SchoolClass::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Subject $subject): RedirectResponse
    {
        $data = $this->validateData($request, $subject->id);
        $data['code'] = Str::upper($request->code);
        $subject->update($data);

        return redirect()->route('subjects.index')->with('success', 'Subject updated successfully.');
    }

    public function destroy(Subject $subject): RedirectResponse
    {
        $subject->delete();

        return back()->with('success', 'Subject deleted successfully.');
    }

    public function subjectsOfClass(SchoolClass $schoolClass): JsonResponse
    {
        return response()->json(
            $schoolClass->subjects()->orderBy('name')->get(['id', 'name'])
        );
    }

    protected function validateData(Request $request, ?int $ignore = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120', Rule::unique('subjects')->where('class_id', $request->class_id)->ignore($ignore)],
            'code' => ['required', 'string', 'max:30'],
            'class_id' => ['required', 'exists:classes,id'],
            'full_marks' => ['required', 'integer', 'min:1', 'max:1000'],
            'pass_marks' => ['required', 'integer', 'min:0', 'max:1000'],
            'theory_marks' => ['required', 'integer', 'min:0', 'max:1000'],
            'practical_marks' => ['required', 'integer', 'min:0', 'max:1000'],
            'type' => ['required', Rule::in(['theory', 'practical', 'theory_practical'])],
        ]);
    }
}
