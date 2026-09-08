<?php

namespace App\Support;

use App\Models\Exam;
use App\Models\ExamSubject;
use App\Models\Routine;
use Illuminate\Support\Facades\DB;

class ConflictDetector
{
    /**
     * Check routine slot conflicts.
     * Returns ['critical' => [...], 'warnings' => [...]]
     */
    public static function checkRoutine(?int $excludeId, array $data): array
    {
        $critical = [];
        $warnings = [];

        $day = $data['day'];
        $start = $data['start_time'];
        $end = $data['end_time'];
        $academicYearId = $data['academic_year_id'];
        $classId = $data['class_id'];
        $sectionId = $data['section_id'];
        $teacherId = $data['teacher_id'] ?? null;
        $room = $data['room'] ?? null;
        $subjectId = $data['subject_id'];

        // Base query: same day, overlapping time
        $overlapping = Routine::where('day', $day)
            ->where('academic_year_id', $academicYearId)
            ->where(function ($q) use ($start, $end) {
                $q->whereBetween('start_time', [$start, $end])
                  ->orWhereBetween('end_time', [$start, $end])
                  ->orWhere(function ($q2) use ($start, $end) {
                      $q2->where('start_time', '<=', $start)->where('end_time', '>=', $end);
                  });
            })
            ->when($excludeId, fn ($q) => $q->where('id', '!=', $excludeId));

        // 1. Teacher conflict — same teacher, same time
        if ($teacherId) {
            $teacherClashes = (clone $overlapping)
                ->where('teacher_id', $teacherId)
                ->with(['schoolClass', 'section', 'subject', 'teacher'])
                ->get();

            foreach ($teacherClashes as $clash) {
                $critical[] = [
                    'type' => 'teacher_conflict',
                    'severity' => 'critical',
                    'title' => 'Teacher Conflict',
                    'message' => "{$clash->teacher->name} is already assigned to {$clash->schoolClass->name}-{$clash->section->name} ({$clash->subject->name}) at {$clash->start_time->format('h:i A')} - {$clash->end_time->format('h:i A')}.",
                    'conflict_with' => $clash->id,
                ];
            }
        }

        // 2. Room conflict — same room, same time
        if ($room) {
            $roomClashes = (clone $overlapping)
                ->where('room', $room)
                ->with(['schoolClass', 'section'])
                ->get();

            foreach ($roomClashes as $clash) {
                $critical[] = [
                    'type' => 'room_conflict',
                    'severity' => 'critical',
                    'title' => 'Room Conflict',
                    'message' => "Room \"{$room}\" is already occupied by {$clash->schoolClass->name}-{$clash->section->name} at {$clash->start_time->format('h:i A')} - {$clash->end_time->format('h:i A')}.",
                    'conflict_with' => $clash->id,
                ];
            }
        }

        // 3. Class/section conflict — same class+section, same time
        $classClashes = (clone $overlapping)
            ->where('class_id', $classId)
            ->where('section_id', $sectionId)
            ->with(['subject'])
            ->get();

        foreach ($classClashes as $clash) {
            $critical[] = [
                'type' => 'class_conflict',
                'severity' => 'critical',
                'title' => 'Class Conflict',
                'message' => "This section already has {$clash->subject->name} scheduled at {$clash->start_time->format('h:i A')} - {$clash->end_time->format('h:i A')}.",
                'conflict_with' => $clash->id,
            ];
        }

        // 4. Duplicate entry check
        $duplicate = Routine::where('class_id', $classId)
            ->where('section_id', $sectionId)
            ->where('day', $day)
            ->where('start_time', $start)
            ->where('subject_id', $subjectId)
            ->when($excludeId, fn ($q) => $q->where('id', '!=', $excludeId))
            ->exists();

        if ($duplicate) {
            $critical[] = [
                'type' => 'duplicate',
                'severity' => 'critical',
                'title' => 'Duplicate Entry',
                'message' => 'This exact routine slot already exists.',
            ];
        }

        // 5. Invalid time check
        if ($start >= $end) {
            $critical[] = [
                'type' => 'invalid_time',
                'severity' => 'critical',
                'title' => 'Invalid Time',
                'message' => 'End time must be after start time.',
            ];
        }

        // 6. Warning: teacher has heavy load (6+ periods in a day)
        if ($teacherId) {
            $teacherLoad = Routine::where('teacher_id', $teacherId)
                ->where('day', $day)
                ->where('academic_year_id', $academicYearId)
                ->when($excludeId, fn ($q) => $q->where('id', '!=', $excludeId))
                ->count();

            if ($teacherLoad >= 6) {
                $warnings[] = [
                    'type' => 'teacher_heavy_load',
                    'severity' => 'warning',
                    'title' => 'Heavy Workload',
                    'message' => "This teacher already has {$teacherLoad} periods on {$day}. Adding this makes " . ($teacherLoad + 1) . ".",
                ];
            }
        }

        return ['critical' => $critical, 'warnings' => $warnings];
    }

    /**
     * Check exam scheduling conflicts.
     * Returns ['critical' => [...], 'warnings' => [...]]
     */
    public static function checkExam(?int $excludeId, array $data, ?array $subjects = null): array
    {
        $critical = [];
        $warnings = [];

        $classId = $data['class_id'] ?? null;
        $startsOn = $data['starts_on'] ?? null;
        $endsOn = $data['ends_on'] ?? null;

        // 1. Same class, overlapping dates
        if ($classId && $startsOn && $endsOn) {
            $overlapping = Exam::where('class_id', $classId)
                ->where(function ($q) use ($startsOn, $endsOn) {
                    $q->whereBetween('starts_on', [$startsOn, $endsOn])
                      ->orWhereBetween('ends_on', [$startsOn, $endsOn])
                      ->orWhere(function ($q2) use ($startsOn, $endsOn) {
                          $q2->where('starts_on', '<=', $startsOn)->where('ends_on', '>=', $endsOn);
                      });
                })
                ->when($excludeId, fn ($q) => $q->where('id', '!=', $excludeId))
                ->with('schoolClass')
                ->get();

            foreach ($overlapping as $exam) {
                $critical[] = [
                    'type' => 'exam_date_conflict',
                    'severity' => 'critical',
                    'title' => 'Exam Date Conflict',
                    'message' => "{$exam->schoolClass?->name} already has \"{$exam->name}\" scheduled from {$exam->starts_on->format('d M')} to {$exam->ends_on->format('d M Y')}.",
                    'conflict_with' => $exam->id,
                ];
            }
        }

        // 2. Duplicate exam name for same class + year
        if ($classId) {
            $duplicateName = Exam::where('class_id', $classId)
                ->where('name', $data['name'] ?? '')
                ->when($excludeId, fn ($q) => $q->where('id', '!=', $excludeId))
                ->exists();

            if ($duplicateName) {
                $warnings[] = [
                    'type' => 'duplicate_exam_name',
                    'severity' => 'warning',
                    'title' => 'Duplicate Exam Name',
                    'message' => "An exam named \"{$data['name']}\" already exists for this class.",
                ];
            }
        }

        // 3. Date validation
        if ($startsOn && $endsOn && $startsOn > $endsOn) {
            $critical[] = [
                'type' => 'invalid_dates',
                'severity' => 'critical',
                'title' => 'Invalid Dates',
                'message' => 'End date must be on or after start date.',
            ];
        }

        // 4. Subject-level conflicts (if subjects provided)
        if ($subjects && is_array($subjects)) {
            $subjectIds = array_column($subjects, 'subject_id');
            $subjectDates = array_column($subjects, 'exam_date');
            $subjectTimes = array_map(fn($s) => ($s['start_time'] ?? '') . '-' . ($s['end_time'] ?? ''), $subjects);

            // Check duplicate subjects
            $duplicates = array_diff_key($subjectIds, array_unique($subjectIds));
            if (!empty($duplicates)) {
                $critical[] = [
                    'type' => 'duplicate_subject',
                    'severity' => 'critical',
                    'title' => 'Duplicate Subject',
                    'message' => 'Same subject appears multiple times in the exam schedule.',
                ];
            }

            // Check subject time overlaps on same date
            $grouped = [];
            foreach ($subjects as $idx => $sub) {
                $date = $sub['exam_date'] ?? null;
                $st = $sub['start_time'] ?? null;
                $et = $sub['end_time'] ?? null;
                if ($date && $st && $et) {
                    $key = $date;
                    $grouped[$key][] = ['idx' => $idx, 'start' => $st, 'end' => $et, 'subject_id' => $sub['subject_id']];
                }
            }

            foreach ($grouped as $date => $slots) {
                for ($i = 0; $i < count($slots); $i++) {
                    for ($j = $i + 1; $j < count($slots); $j++) {
                        $a = $slots[$i];
                        $b = $slots[$j];
                        if ($a['start'] < $b['end'] && $b['start'] < $a['end']) {
                            $subA = Subject::find($a['subject_id']);
                            $subB = Subject::find($b['subject_id']);
                            $critical[] = [
                                'type' => 'subject_time_conflict',
                                'severity' => 'critical',
                                'title' => 'Subject Time Conflict',
                                'message' => "{$subA?->name} ({$a['start']}-{$a['end']}) overlaps with {$subB?->name} ({$b['start']}-{$b['end']}) on {$date}.",
                            ];
                        }
                    }
                }
            }
        }

        return ['critical' => $critical, 'warnings' => $warnings];
    }

    /**
     * Get all conflicts for the summary page.
     */
    public static function getAllConflicts(): array
    {
        $conflicts = [];

        // Routine conflicts: find overlapping slots
        $routines = Routine::with(['schoolClass', 'section', 'subject', 'teacher'])->get();

        $grouped = $routines->groupBy(fn ($r) => $r->academic_year_id . '-' . $r->day);

        foreach ($grouped as $key => $dayRoutines) {
            for ($i = 0; $i < $dayRoutines->count(); $i++) {
                for ($j = $i + 1; $j < $dayRoutines->count(); $j++) {
                    $a = $dayRoutines[$i];
                    $b = $dayRoutines[$j];

                    // Time overlap check
                    if ($a->start_time >= $b->end_time || $b->start_time >= $a->end_time) {
                        continue;
                    }

                    // Teacher conflict
                    if ($a->teacher_id && $a->teacher_id === $b->teacher_id) {
                        $conflicts[] = [
                            'module' => 'routine',
                            'severity' => 'critical',
                            'type' => 'teacher_conflict',
                            'title' => 'Teacher Conflict',
                            'message' => "{$a->teacher->name} is assigned to both {$a->schoolClass->name}-{$a->section->name} and {$b->schoolClass->name}-{$b->section->name} on {$a->day} at overlapping times.",
                            'details' => "{$a->start_time->format('h:i A')}-{$a->end_time->format('A')} vs {$b->start_time->format('h:i A')}-{$b->end_time->format('h:i A')}",
                        ];
                    }

                    // Room conflict
                    if ($a->room && $a->room === $b->room) {
                        $conflicts[] = [
                            'module' => 'routine',
                            'severity' => 'critical',
                            'type' => 'room_conflict',
                            'title' => 'Room Conflict',
                            'message' => "Room \"{$a->room}\" is used by both {$a->schoolClass->name}-{$a->section->name} and {$b->schoolClass->name}-{$b->section->name} at overlapping times.",
                            'details' => "{$a->day} {$a->start_time->format('h:i A')}-{$a->end_time->format('h:i A')}",
                        ];
                    }
                }
            }
        }

        // Exam conflicts
        $exams = Exam::with('schoolClass')->where('class_id', '!=', null)->get();
        $classExams = $exams->groupBy('class_id');

        foreach ($classExams as $classId => $classExamList) {
            for ($i = 0; $i < $classExamList->count(); $i++) {
                for ($j = $i + 1; $j < $classExamList->count(); $j++) {
                    $a = $classExamList[$i];
                    $b = $classExamList[$j];

                    if ($a->starts_on <= $b->ends_on && $b->starts_on <= $a->ends_on) {
                        $conflicts[] = [
                            'module' => 'exam',
                            'severity' => 'critical',
                            'type' => 'exam_date_conflict',
                            'title' => 'Exam Date Overlap',
                            'message' => "\"{$a->name}\" ({$a->starts_on->format('d M')} - {$a->ends_on->format('d M')}) overlaps with \"{$b->name}\" ({$b->starts_on->format('d M')} - {$b->ends_on->format('d M')}) for {$a->schoolClass?->name}.",
                            'details' => '',
                        ];
                    }
                }
            }
        }

        $critical = array_filter($conflicts, fn ($c) => $c['severity'] === 'critical');
        $warnings = array_filter($conflicts, fn ($c) => $c['severity'] === 'warning');

        return [
            'all' => $conflicts,
            'critical' => array_values($critical),
            'warnings' => array_values($warnings),
            'total' => count($conflicts),
            'critical_count' => count($critical),
            'warning_count' => count($warnings),
        ];
    }
}
