<?php

namespace App\Http\Controllers;

use App\Models\{Student, Teacher, Staff, FeeAssignment, Book, Notice, Event};
use Illuminate\Http\Request;

class GlobalSearchController extends Controller
{
    public function search(Request $request)
    {
        $q = $request->input('q', '');
        if (strlen($q) < 2) return response()->json([]);

        $results = [];

        // Students
        $students = Student::where('name', 'like', "%{$q}%")
            ->orWhere('student_id', 'like', "%{$q}%")
            ->orWhere('admission_number', 'like', "%{$q}%")
            ->take(5)->get()
            ->map(fn ($s) => ['type' => 'Student', 'name' => $s->name, 'subtitle' => $s->student_id . ' · ' . ($s->full_class_name ?? ''), 'url' => route('students.show', $s), 'icon' => 'bi-person']);
        if ($students->count()) $results[] = ['label' => 'Students', 'items' => $students];

        // Teachers
        $teachers = Teacher::where('name', 'like', "%{$q}%")
            ->orWhere('teacher_id', 'like', "%{$q}%")
            ->take(5)->get()
            ->map(fn ($t) => ['type' => 'Teacher', 'name' => $t->name, 'subtitle' => $t->teacher_id . ' · ' . $t->designation, 'url' => route('teachers.show', $t), 'icon' => 'bi-person-badge']);
        if ($teachers->count()) $results[] = ['label' => 'Teachers', 'items' => $teachers];

        // Staff
        $staff = Staff::where('name', 'like', "%{$q}%")
            ->orWhere('staff_id', 'like', "%{$q}%")
            ->take(5)->get()
            ->map(fn ($s) => ['type' => 'Staff', 'name' => $s->name, 'subtitle' => $s->staff_id . ' · ' . $s->designation, 'url' => route('staff.show', $s), 'icon' => 'bi-person-lines-fill']);
        if ($staff->count()) $results[] = ['label' => 'Staff', 'items' => $staff];

        // Books
        $books = Book::where('title', 'like', "%{$q}%")
            ->orWhere('isbn', 'like', "%{$q}%")
            ->take(3)->get()
            ->map(fn ($b) => ['type' => 'Book', 'name' => $b->title, 'subtitle' => $b->author, 'url' => route('library.index'), 'icon' => 'bi-book']);
        if ($books->count()) $results[] = ['label' => 'Books', 'items' => $books];

        // Notices
        $notices = Notice::where('title', 'like', "%{$q}%")->take(3)->get()
            ->map(fn ($n) => ['type' => 'Notice', 'name' => $n->title, 'subtitle' => $n->created_at->format('d M Y'), 'url' => route('notices.index'), 'icon' => 'bi-megaphone']);
        if ($notices->count()) $results[] = ['label' => 'Notices', 'items' => $notices];

        // Events
        $events = Event::where('title', 'like', "%{$q}%")->take(3)->get()
            ->map(fn ($e) => ['type' => 'Event', 'name' => $e->title, 'subtitle' => $e->event_date?->format('d M Y'), 'url' => route('events.index'), 'icon' => 'bi-calendar-event']);
        if ($events->count()) $results[] = ['label' => 'Events', 'items' => $events];

        return response()->json($results);
    }
}
