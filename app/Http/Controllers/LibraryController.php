<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookIssue;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LibraryController extends Controller
{
    public function index(Request $request): View
    {
        $books = Book::query()
            ->withCount(['issues' => fn ($q) => $q->whereNull('return_date')])
            ->search($request->q)
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->category))
            ->orderBy('title')
            ->paginate(12)
            ->withQueryString();

        $summary = [
            'titles' => Book::count(),
            'copies' => (int) Book::sum('quantity'),
            'available' => (int) Book::sum('available'),
            'issued' => (int) BookIssue::whereNull('return_date')->count(),
            'overdue' => BookIssue::overdue()->count(),
        ];

        $categories = Book::query()->whereNotNull('category')->distinct()->orderBy('category')->pluck('category');

        return view('library.index', compact('books', 'summary', 'categories'));
    }

    public function create(): View
    {
        return view('library.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateData($request);
        $data['available'] = $data['quantity'];
        Book::create($data);

        return redirect()->route('library.index')->with('success', 'Book added to the catalog.');
    }

    public function edit(Book $book): View
    {
        return view('library.edit', compact('book'));
    }

    public function update(Request $request, Book $book): RedirectResponse
    {
        $data = $this->validateData($request, $book->id);
        // Keep "available" consistent when quantity changes (only shrink by actually-issued copies)
        $copiesOut = $book->quantity - $book->available;
        $book->update($data + ['available' => max(0, $data['quantity'] - $copiesOut)]);

        return redirect()->route('library.index')->with('success', 'Book details updated.');
    }

    public function destroy(Book $book): RedirectResponse
    {
        if ($book->issues()->whereNull('return_date')->exists()) {
            return back()->with('error', 'This book still has copies issued to students. Collect them before deleting.');
        }

        $book->delete();

        return back()->with('success', 'Book removed from the catalog.');
    }

    public function issues(Request $request): View
    {
        $issues = BookIssue::query()
            ->with(['book', 'student:id,name,student_id,photo'])
            ->when($request->filled('scope') && $request->scope === 'overdue', fn ($q) => $q->overdue())
            ->when($request->filled('scope') && $request->scope === 'active', fn ($q) => $q->outstanding())
            ->when($request->filled('q'), fn ($q) => $q->whereHas('book', fn ($b) => $b->where('title', 'like', '%'.$request->q.'%'))
                ->orWhereHas('student', fn ($s) => $s->where('name', 'like', '%'.$request->q.'%')))
            ->orderByRaw('return_date IS NOT NULL, due_date ASC')
            ->paginate(15)
            ->withQueryString();

        $books = Book::where('available', '>', 0)->orderBy('title')->get(['id', 'title']);
        $students = Student::whereIn('status', ['active', 'admitted', 'promoted'])->orderBy('name')->get(['id', 'name', 'student_id']);

        return view('library.issues', compact('issues', 'books', 'students'));
    }

    public function issue(Request $request): RedirectResponse
    {
        $request->validate([
            'book_id' => ['required', 'exists:books,id'],
            'student_id' => ['required', 'exists:students,id'],
            'due_date' => ['required', 'date', 'after_or_equal:today'],
        ]);

        $book = Book::findOrFail($request->book_id);
        if ($book->available <= 0) {
            return back()->with('error', 'No copies of "'.$book->title.'" are currently available.');
        }

        BookIssue::create([
            'book_id' => $book->id,
            'student_id' => $request->student_id,
            'issue_date' => today(),
            'due_date' => $request->due_date,
            'issued_by' => auth()->id(),
        ]);

        $book->decrement('available');

        return back()->with('success', 'Book issued successfully.');
    }

    public function returnBook(BookIssue $issue): RedirectResponse
    {
        if ($issue->return_date !== null) {
            return back()->with('warning', 'This book was already returned.');
        }

        $issue->update(['return_date' => today()]);
        $issue->book()->increment('available');

        return back()->with('success', 'Book returned. Fine status: '.($issue->isOverdue() ? 'overdue '.$issue->due_date->diffInDays(today()).' day(s) — consider a fine.' : 'on time.'));
    }

    protected function validateData(Request $request, ?int $ignore = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'author' => ['nullable', 'string', 'max:150'],
            'isbn' => ['nullable', 'string', 'max:40', \Illuminate\Validation\Rule::unique('books')->ignore($ignore)],
            'category' => ['nullable', 'string', 'max:100'],
            'location' => ['nullable', 'string', 'max:80'],
            'quantity' => ['required', 'integer', 'min:1', 'max:999'],
        ]);
    }
}
