<?php

namespace App\Http\Controllers;

use App\Support\ConflictDetector;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ConflictController extends Controller
{
    public function summary(): \Illuminate\View\View
    {
        $conflicts = ConflictDetector::getAllConflicts();
        return view('conflicts.summary', $conflicts);
    }

    public function checkRoutine(Request $request): JsonResponse
    {
        $data = $request->validate([
            'academic_year_id' => 'required|integer',
            'class_id' => 'required|integer',
            'section_id' => 'required|integer',
            'day' => 'required|string',
            'start_time' => 'required|string',
            'end_time' => 'required|string',
            'subject_id' => 'required|integer',
            'teacher_id' => 'nullable|integer',
            'room' => 'nullable|string',
            'exclude_id' => 'nullable|integer',
        ]);

        $result = ConflictDetector::checkRoutine($data['exclude_id'] ?? null, $data);

        return response()->json([
            'has_conflicts' => !empty($result['critical']),
            'has_warnings' => !empty($result['warnings']),
            'critical' => $result['critical'],
            'warnings' => $result['warnings'],
        ]);
    }

    public function checkExam(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => 'nullable|string',
            'class_id' => 'nullable|integer',
            'starts_on' => 'required|date',
            'ends_on' => 'required|date',
            'exclude_id' => 'nullable|integer',
            'subjects' => 'nullable|array',
        ]);

        $result = ConflictDetector::checkExam($data['exclude_id'] ?? null, $data, $data['subjects'] ?? null);

        return response()->json([
            'has_conflicts' => !empty($result['critical']),
            'has_warnings' => !empty($result['warnings']),
            'critical' => $result['critical'],
            'warnings' => $result['warnings'],
        ]);
    }
}
