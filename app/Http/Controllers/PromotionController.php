<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Promotion;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Student;
use App\Models\StudentStatusHistory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PromotionController extends Controller
{
    public function create(Request $request): View
    {
        $classes = SchoolClass::orderBy('name')->get();

        $fromClass = $request->filled('from_class_id') ? SchoolClass::find($request->from_class_id) : null;
        $fromSection = $request->filled('from_section_id') ? Section::find($request->from_section_id) : null;
        $sections = $fromClass ? $fromClass->sections()->orderBy('name')->get() : collect();

        $candidates = collect();
        if ($fromClass && $fromSection) {
            $candidates = Student::query()
                ->with(['section'])
                ->where('class_id', $fromClass->id)
                ->where('section_id', $fromSection->id)
                ->whereIn('status', ['active', 'admitted', 'promoted'])
                ->orderBy('roll')
                ->orderBy('name')
                ->get();
        }

        return view('students.promote', compact('classes', 'fromClass', 'fromSection', 'sections', 'candidates'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'academic_year_id' => ['nullable', 'exists:academic_years,id'],
            'from_class_id' => ['required', 'exists:classes,id'],
            'from_section_id' => ['required', 'exists:sections,id'],
            'to_class_id' => ['required', 'exists:classes,id', 'different:from_class_id'],
            'to_section_id' => ['required', 'exists:sections,id'],
            'student_ids' => ['required', 'array', 'min:1'],
            'student_ids.*' => ['exists:students,id'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        $fromClassId = (int) $request->from_class_id;
        $toClassId = (int) $request->to_class_id;
        $yearId = $request->academic_year_id ?: current_academic_year()?->id;
        $promotedBy = auth()->id();

        // Ensure promoted students belong to the selected from-class/section
        $students = Student::whereIn('id', $request->student_ids)
            ->where('class_id', $fromClassId)
            ->where('section_id', $request->from_section_id)
            ->get();

        if ($students->count() !== count($request->student_ids)) {
            return back()->with('error', 'One or more selected students no longer match the selected class & section.');
        }

        $already = Promotion::whereIn('student_id', $request->student_ids)
            ->where('from_class_id', $fromClassId)
            ->where('to_class_id', $toClassId)
            ->pluck('student_id')
            ->all();

        if ($already) {
            return back()->with('warning', 'Some selected students were already promoted from this class to the target class. Duplicate promotions are blocked.');
        }

        DB::transaction(function () use ($students, $request, $fromClassId, $toClassId, $yearId, $promotedBy) {
            $roll = 1;
            foreach ($students as $student) {
                // Assign roll inside the new section
                $roll = $this->nextRoll($request->to_class_id, $request->to_section_id, $roll);

                Promotion::create([
                    'student_id' => $student->id,
                    'academic_year_id' => $yearId,
                    'from_class_id' => $fromClassId,
                    'from_section_id' => $student->section_id,
                    'to_class_id' => $toClassId,
                    'to_section_id' => $request->to_section_id,
                    'note' => $request->note,
                    'promoted_by' => $promotedBy,
                ]);

                $oldClass = $student->schoolClass?->name;
                $oldSection = $student->section?->name;

                $student->update([
                    'class_id' => $toClassId,
                    'section_id' => $request->to_section_id,
                    'roll' => $roll,
                    'academic_year_id' => $yearId,
                    'status' => 'promoted',
                ]);

                StudentStatusHistory::create([
                    'student_id' => $student->id,
                    'status' => 'promoted',
                    'academic_year_id' => $yearId,
                    'class_id' => $toClassId,
                    'section_id' => $request->to_section_id,
                    'roll' => $roll,
                    'note' => 'Promoted from '.$oldClass.($oldSection ? ' - '.$oldSection : ''),
                    'changed_by' => $promotedBy,
                ]);

                $student->logActivity('promotion', 'Student promoted', "Promoted from {$oldClass}".($oldSection ? " - {$oldSection}" : '')." with new roll {$roll}");
            }
        });

        return redirect()
            ->route('reports.promotions')
            ->with('success', count($students).' student(s) promoted successfully (transaction completed).');
    }

    protected function nextRoll(int $classId, int $sectionId, int $fallback): int
    {
        $max = Student::where('class_id', $classId)
            ->where('section_id', $sectionId)
            ->max('roll');

        return (int) $max + 1 > $fallback ? (int) $max + 1 : $fallback;
    }
}
