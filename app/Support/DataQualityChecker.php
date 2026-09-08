<?php

namespace App\Support;

use App\Models\{AcademicYear, Exam, FeeInvoice, Mark, SchoolClass, Section, Student, Staff, Subject, Teacher};
use Illuminate\Support\Facades\DB;

class DataQualityChecker
{
    public static function scanAll(): array
    {
        $issues = [];
        $issues = array_merge($issues, self::studentIssues());
        $issues = array_merge($issues, self::teacherStaffIssues());
        $issues = array_merge($issues, self::academicIssues());
        $issues = array_merge($issues, self::financeIssues());
        $issues = array_merge($issues, self::examinationIssues());

        return $issues;
    }

    public static function getStats(): array
    {
        $issues = self::scanAll();
        return [
            'total' => count($issues),
            'critical' => count(array_filter($issues, fn ($i) => $i['severity'] === 'critical')),
            'warning' => count(array_filter($issues, fn ($i) => $i['severity'] === 'warning')),
            'info' => count(array_filter($issues, fn ($i) => $i['severity'] === 'info')),
        ];
    }

    private static function studentIssues(): array
    {
        $issues = [];

        // Duplicate admission numbers
        $dupes = DB::select("SELECT admission_number, COUNT(*) as c FROM students WHERE admission_number IS NOT NULL GROUP BY admission_number HAVING c > 1");
        foreach ($dupes as $d) {
            $issues[] = ['category' => 'Students', 'severity' => 'critical', 'title' => 'Duplicate admission number: ' . $d->admission_number, 'count' => $d->c, 'url' => route('students.index', ['q' => $d->admission_number])];
        }

        // Duplicate student IDs
        $dupes = DB::select("SELECT student_id, COUNT(*) as c FROM students GROUP BY student_id HAVING c > 1");
        foreach ($dupes as $d) {
            $issues[] = ['category' => 'Students', 'severity' => 'critical', 'title' => 'Duplicate student ID: ' . $d->student_id, 'count' => $d->c, 'url' => route('students.index', ['q' => $d->student_id])];
        }

        $count = Student::whereIn('status', ['active', 'promoted'])->whereNull('phone')->count();
        if ($count > 0) $issues[] = ['category' => 'Students', 'severity' => 'warning', 'title' => $count . ' students missing phone number', 'count' => $count, 'url' => route('students.index')];

        $count = Student::whereIn('status', ['active', 'promoted'])->whereNull('dob')->count();
        if ($count > 0) $issues[] = ['category' => 'Students', 'severity' => 'warning', 'title' => $count . ' students missing date of birth', 'count' => $count, 'url' => route('students.index')];

        $count = Student::whereIn('status', ['active', 'promoted'])->whereNull('class_id')->count();
        if ($count > 0) $issues[] = ['category' => 'Students', 'severity' => 'critical', 'title' => $count . ' students not assigned to any class', 'count' => $count, 'url' => route('students.index')];

        $count = Student::whereIn('status', ['active', 'promoted'])->whereNull('photo')->count();
        if ($count > 0) $issues[] = ['category' => 'Students', 'severity' => 'info', 'title' => $count . ' students missing photo', 'count' => $count, 'url' => route('students.index')];

        return $issues;
    }

    private static function teacherStaffIssues(): array
    {
        $issues = [];

        $count = Teacher::where('status', 'active')->whereNull('phone')->count();
        if ($count > 0) $issues[] = ['category' => 'Teachers', 'severity' => 'warning', 'title' => $count . ' teachers missing phone', 'count' => $count, 'url' => route('teachers.index')];

        $count = Staff::where('status', 'active')->whereNull('phone')->count();
        if ($count > 0) $issues[] = ['category' => 'Staff', 'severity' => 'warning', 'title' => $count . ' staff members missing phone', 'count' => $count, 'url' => route('staff.index')];

        $dupes = DB::select("SELECT teacher_id, COUNT(*) as c FROM teachers GROUP BY teacher_id HAVING c > 1");
        foreach ($dupes as $d) {
            $issues[] = ['category' => 'Teachers', 'severity' => 'critical', 'title' => 'Duplicate teacher ID: ' . $d->teacher_id, 'count' => $d->c, 'url' => route('teachers.index')];
        }

        return $issues;
    }

    private static function academicIssues(): array
    {
        $issues = [];

        $classesWithoutSections = SchoolClass::whereDoesntHave('sections')->count();
        if ($classesWithoutSections > 0) $issues[] = ['category' => 'Academics', 'severity' => 'warning', 'title' => $classesWithoutSections . ' class(es) without any sections', 'count' => $classesWithoutSections, 'url' => route('classes.index')];

        $count = Subject::whereNull('class_id')->count();
        if ($count > 0) $issues[] = ['category' => 'Academics', 'severity' => 'warning', 'title' => $count . ' subject(s) not assigned to any class', 'count' => $count, 'url' => route('subjects.index')];

        $active = AcademicYear::where('is_active', true)->count();
        if ($active === 0) $issues[] = ['category' => 'Academics', 'severity' => 'critical', 'title' => 'No active academic year configured', 'count' => 1, 'url' => route('academic-years.index')];

        return $issues;
    }

    private static function financeIssues(): array
    {
        $issues = [];

        $dupes = DB::select("SELECT invoice_no, COUNT(*) as c FROM fee_invoices WHERE invoice_no IS NOT NULL GROUP BY invoice_no HAVING c > 1");
        foreach ($dupes as $d) {
            $issues[] = ['category' => 'Finance', 'severity' => 'critical', 'title' => 'Duplicate invoice number: ' . $d->invoice_no, 'count' => $d->c, 'url' => route('finance.invoices')];
        }

        return $issues;
    }

    private static function examinationIssues(): array
    {
        $issues = [];

        // Use subquery instead of marks_count alias
        $exams = Exam::where('status', 'completed')
            ->whereRaw('(SELECT COUNT(*) FROM marks WHERE marks.exam_id = exams.id) = 0')
            ->count();
        if ($exams > 0) $issues[] = ['category' => 'Examination', 'severity' => 'warning', 'title' => $exams . ' completed exam(s) with no marks entered', 'count' => $exams, 'url' => route('exams.index')];

        $invalid = Mark::whereRaw('obtained_marks < 0 OR obtained_marks > (SELECT full_marks FROM subjects WHERE subjects.id = marks.subject_id)')->count();
        if ($invalid > 0) $issues[] = ['category' => 'Examination', 'severity' => 'critical', 'title' => $invalid . ' mark(s) with invalid values', 'count' => $invalid, 'url' => route('exams.index')];

        return $issues;
    }
}
