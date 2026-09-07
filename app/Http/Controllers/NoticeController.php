<?php

namespace App\Http\Controllers;

use App\Models\Notice;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NoticeController extends Controller
{
    public function index(Request $request): View
    {
        $notices = Notice::query()
            ->when($request->filled('audience') && $request->audience !== 'all', fn ($q) => $q->where('audience', $request->audience))
            ->when($request->filled('q'), fn ($q) => $q->where('title', 'like', '%'.$request->q.'%'))
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('notices.index', compact('notices'));
    }

    public function create(): View
    {
        return view('notices.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $notice = Notice::create($this->validateData($request) + ['created_by' => auth()->id()]);

        return redirect()->route('notices.index')->with('success', "Notice \"{$notice->title}\" published.");
    }

    public function edit(Notice $notice): View
    {
        return view('notices.edit', compact('notice'));
    }

    public function update(Request $request, Notice $notice): RedirectResponse
    {
        $notice->update($this->validateData($request));

        return redirect()->route('notices.index')->with('success', 'Notice updated successfully.');
    }

    public function destroy(Notice $notice): RedirectResponse
    {
        $notice->delete();

        return back()->with('success', 'Notice deleted.');
    }

    protected function validateData(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'body' => ['required', 'string', 'max:5000'],
            'audience' => ['required', 'in:all,students,teachers,staff,parents'],
            'publish_date' => ['nullable', 'date'],
            'is_published' => ['sometimes', 'boolean'],
        ]);
    }
}
