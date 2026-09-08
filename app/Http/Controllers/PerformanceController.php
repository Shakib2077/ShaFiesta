<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use App\Support\PerformanceAnalyzer;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PerformanceController extends Controller
{
    public function index(Request $request): View
    {
        $classId = $request->filled('class_id') ? (int) $request->class_id : null;
        $results = PerformanceAnalyzer::analyzeAll($classId);

        $categoryCounts = $results->groupBy('category')->map->count();
        $topPerformers = $results->filter(fn ($r) => $r['category'] === 'excellent')->take(10);
        $needsAttention = $results->filter(fn ($r) => $r['category'] === 'needs_improvement' || $r['category'] === 'at_risk');
        $improving = $results->filter(fn ($r) => $r['improvement'] > 0)->sortByDesc('improvement')->take(10);

        $overallAvg = round($results->avg('academic_pct') ?? 0, 1);
        $overallAtt = round($results->avg('attendance_pct') ?? 0, 1);
        $overallGpa = round($results->avg(fn ($r) => \App\Support\Grade::point($r['academic_pct'])) ?? 0, 2);

        return view('performance.index', [
            'results' => $results,
            'categoryCounts' => $categoryCounts,
            'topPerformers' => $topPerformers,
            'needsAttention' => $needsAttention,
            'improving' => $improving,
            'overallAvg' => $overallAvg,
            'overallAtt' => $overallAtt,
            'overallGpa' => $overallGpa,
            'classes' => SchoolClass::orderBy('name')->get(),
            'selectedClass' => $classId,
        ]);
    }
}
