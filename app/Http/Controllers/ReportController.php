<?php

namespace App\Http\Controllers;

use App\Models\Promotion;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Student;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(): View
    {
        return view('reports.index');
    }

    public function studentDirectory(Request $request): View
    {
        $classes = SchoolClass::orderBy('name')->get();
        $classId = $request->filled('class_id') ? (int) $request->class_id : null;

        $students = Student::with(['section'])
            ->when($classId, fn ($q) => $q->where('class_id', $classId))
            ->whereIn('status', ['active', 'admitted', 'promoted'])
            ->orderBy('class_id')
            ->orderBy('roll')
            ->get();

        return view('reports.student-directory', compact('classes', 'classId', 'students'));
    }

    public function promotions(Request $request): View
    {
        $promotions = Promotion::query()
            ->with(['student', 'fromClass', 'fromSection', 'toClass', 'toSection', 'academicYear'])
            ->when($request->filled('class_id'), fn ($q) => $q->where('to_class_id', $request->class_id))
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        $classes = SchoolClass::orderBy('name')->get();
        $sections = Section::all();

        return view('reports.promotions', compact('promotions', 'classes', 'sections'));
    }
}
