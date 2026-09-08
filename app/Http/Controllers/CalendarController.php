<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\Event;
use App\Models\Notice;
use App\Models\AcademicYear;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CalendarController extends Controller
{
    public function index(Request $request): \Illuminate\View\View
    {
        $filter = $request->get('filter', 'all');
        $year = $request->get('year', now()->year);

        // Gather all calendar events
        $items = collect();

        // Exams
        $exams = Exam::whereYear('starts_on', $year)->orWhereYear('ends_on', $year)->get();
        foreach ($exams as $exam) {
            $items->push([
                'title' => $exam->name,
                'type' => 'exam',
                'color' => 'danger',
                'icon' => 'bi-journal-text',
                'start' => $exam->starts_on?->format('Y-m-d'),
                'end' => $exam->ends_on?->format('Y-m-d'),
                'status' => $exam->status,
                'description' => $exam->schoolClass?->name ?? 'All classes',
            ]);
        }

        // Events
        $events = Event::whereYear('event_date', $year)->get();
        foreach ($events as $event) {
            $items->push([
                'title' => $event->title,
                'type' => 'event',
                'color' => 'success',
                'icon' => 'bi-calendar-heart',
                'start' => $event->event_date?->format('Y-m-d'),
                'end' => $event->event_date?->format('Y-m-d'),
                'status' => 'upcoming',
                'description' => $event->location ?? '',
            ]);
        }

        // Notices
        $notices = Notice::whereYear('publish_date', $year)->get();
        foreach ($notices as $notice) {
            $items->push([
                'title' => $notice->title,
                'type' => 'notice',
                'color' => 'info',
                'icon' => 'bi-bullhorn',
                'start' => $notice->publish_date?->format('Y-m-d'),
                'end' => $notice->publish_date?->format('Y-m-d'),
                'status' => $notice->is_published ? 'published' : 'draft',
                'description' => Str::limit(strip_tags($notice->description ?? ''), 100),
            ]);
        }

        // Filter
        if ($filter !== 'all') {
            $items = $items->where('type', $filter);
        }

        $items = $items->sortBy('start')->values();

        // Exam Preparation Tracker
        $examTracker = Exam::with('examSubjects', 'marks')->latest('starts_on')->limit(10)->get()->map(function ($exam) {
            $totalSteps = 5;
            $completed = 0;
            if ($exam->status !== 'draft') $completed++;
            if ($exam->examSubjects->count() > 0) $completed++;
            if ($exam->marks->count() > 0) $completed++;
            if ($exam->status === 'completed') $completed += 2;
            elseif ($exam->status === 'running') $completed++;

            $pct = round($completed / $totalSteps * 100);
            return [
                'exam' => $exam,
                'steps' => [
                    ['label' => 'Exam Created', 'done' => true],
                    ['label' => 'Subjects Assigned', 'done' => $exam->examSubjects->count() > 0],
                    ['label' => 'Marks Entry', 'done' => $exam->marks->count() > 0],
                    ['label' => 'Results Calculated', 'done' => $exam->status === 'completed'],
                    ['label' => 'Report Cards', 'done' => false],
                ],
                'pct' => $pct,
            ];
        });

        return view('calendar.index', compact('items', 'filter', 'year', 'examTracker'));
    }
}
