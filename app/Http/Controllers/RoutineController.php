<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Routine;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Subject;
use App\Models\Teacher;
use App\Support\ConflictDetector;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RoutineController extends Controller
{
    public function index(Request $request): View
    {
        $academicYearId = $request->filled('academic_year_id')
            ? (int) $request->academic_year_id
            : (current_academic_year()?->id);
        $classId = $request->filled('class_id') ? (int) $request->class_id : null;
        $sectionId = $request->filled('section_id') ? (int) $request->section_id : null;
        $teacherId = $request->filled('teacher_id') ? (int) $request->teacher_id : null;

        $query = Routine::with(['subject', 'teacher', 'schoolClass', 'section'])
            ->when($academicYearId, fn ($q) => $q->where('academic_year_id', $academicYearId))
            ->when($classId, fn ($q) => $q->where('class_id', $classId))
            ->when($sectionId, fn ($q) => $q->where('section_id', $sectionId))
            ->when($teacherId, fn ($q) => $q->where('teacher_id', $teacherId));

        $routines = $query->orderByRaw("FIELD(day, 'Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday')")
            ->orderBy('start_time')
            ->get();

        // Group by day for visual timetable
        $weekGrid = [];
        foreach (Routine::DAYS as $day) {
            $weekGrid[$day] = $routines->where('day', $day)->values();
        }

        return view('routines.index', [
            'weekGrid' => $weekGrid,
            'academicYears' => AcademicYear::orderByDesc('start_date')->get(),
            'classes' => SchoolClass::orderBy('name')->get(),
            'sections' => Section::orderBy('name')->get(),
            'teachers' => Teacher::where('status', 'active')->orderBy('name')->get(),
            'academicYearId' => $academicYearId,
            'classId' => $classId,
            'sectionId' => $sectionId,
            'teacherId' => $teacherId,
        ]);
    }

    public function create(Request $request): View
    {
        return view('routines.create', [
            'academicYears' => AcademicYear::orderByDesc('start_date')->get(),
            'classes' => SchoolClass::orderBy('name')->get(),
            'sections' => Section::orderBy('name')->get(),
            'subjects' => Subject::orderBy('name')->get(),
            'teachers' => Teacher::where('status', 'active')->orderBy('name')->get(),
            'days' => Routine::DAYS,
            'prefill' => $request->only(['class_id', 'section_id', 'day']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'academic_year_id' => 'required|exists:academic_years,id',
            'class_id' => 'required|exists:classes,id',
            'section_id' => 'required|exists:sections,id',
            'day' => 'required|in:Sunday,Monday,Tuesday,Wednesday,Thursday,Friday,Saturday',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'nullable|exists:teachers,id',
            'room' => 'nullable|string|max:50',
        ]);

        // Conflict detection
        $conflicts = ConflictDetector::checkRoutine(null, $data);
        if (!empty($conflicts['critical']) && !$request->boolean('force_save')) {
            return back()->withInput()->with('conflicts', $conflicts)
                ->with('error', 'Conflict detected. Please review and confirm to proceed.');
        }

        Routine::create($data);

        $msg = empty($conflicts['warnings']) ? 'Routine slot added successfully.' : 'Routine slot added with warnings.';
        return redirect()->route('routines.index', [
            'academic_year_id' => $data['academic_year_id'],
            'class_id' => $data['class_id'],
            'section_id' => $data['section_id'],
        ])->with('success', $msg);
    }

    public function edit(Routine $routine): View
    {
        return view('routines.edit', [
            'routine' => $routine,
            'academicYears' => AcademicYear::orderByDesc('start_date')->get(),
            'classes' => SchoolClass::orderBy('name')->get(),
            'sections' => Section::orderBy('name')->get(),
            'subjects' => Subject::orderBy('name')->get(),
            'teachers' => Teacher::where('status', 'active')->orderBy('name')->get(),
            'days' => Routine::DAYS,
        ]);
    }

    public function update(Request $request, Routine $routine): RedirectResponse
    {
        $data = $request->validate([
            'academic_year_id' => 'required|exists:academic_years,id',
            'class_id' => 'required|exists:classes,id',
            'section_id' => 'required|exists:sections,id',
            'day' => 'required|in:Sunday,Monday,Tuesday,Wednesday,Thursday,Friday,Saturday',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'nullable|exists:teachers,id',
            'room' => 'nullable|string|max:50',
        ]);

        // Conflict detection
        $conflicts = ConflictDetector::checkRoutine($routine->id, $data);
        if (!empty($conflicts['critical']) && !$request->boolean('force_save')) {
            return back()->withInput()->with('conflicts', $conflicts)
                ->with('error', 'Conflict detected. Please review and confirm to proceed.');
        }

        $routine->update($data);

        $msg = empty($conflicts['warnings']) ? 'Routine updated successfully.' : 'Routine updated with warnings.';
        return redirect()->route('routines.index', [
            'academic_year_id' => $data['academic_year_id'],
            'class_id' => $data['class_id'],
            'section_id' => $data['section_id'],
        ])->with('success', $msg);
    }

    public function duplicate(Routine $routine): RedirectResponse
    {
        $new = $routine->replicate();
        $new->push();

        return redirect()->route('routines.edit', $new)->with('success', 'Routine duplicated. Edit the copy as needed.');
    }

    public function destroy(Routine $routine): RedirectResponse
    {
        $redirect = route('routines.index', [
            'academic_year_id' => $routine->academic_year_id,
            'class_id' => $routine->class_id,
            'section_id' => $routine->section_id,
        ]);
        $routine->delete();

        return redirect($redirect)->with('success', 'Routine slot deleted.');
    }

    public function print(Request $request): View
    {
        $request->validate([
            'class_id' => 'required|exists:classes,id',
            'section_id' => 'required|exists:sections,id',
        ]);

        $academicYearId = $request->filled('academic_year_id')
            ? (int) $request->academic_year_id
            : (current_academic_year()?->id);

        $routines = Routine::with(['subject', 'teacher'])
            ->where('academic_year_id', $academicYearId)
            ->where('class_id', $request->class_id)
            ->where('section_id', $request->section_id)
            ->orderByRaw("FIELD(day, 'Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday')")
            ->orderBy('start_time')
            ->get();

        $weekGrid = [];
        foreach (Routine::DAYS as $day) {
            $weekGrid[$day] = $routines->where('day', $day)->values();
        }

        $class = SchoolClass::find($request->class_id);
        $section = Section::find($request->section_id);

        return view('routines.print', compact('weekGrid', 'class', 'section'));
    }
}
