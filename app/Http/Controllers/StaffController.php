<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Staff;
use App\Support\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StaffController extends Controller
{
    public function index(Request $request): View
    {
        $staff = Staff::query()
            ->when($request->filled('status') && $request->status !== 'all', fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('q'), function ($q) use ($request) {
                $q->where('name', 'like', '%'.$request->q.'%')
                    ->orWhere('staff_id', 'like', '%'.$request->q.'%')
                    ->orWhere('designation', 'like', '%'.$request->q.'%');
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('staff.index', compact('staff'));
    }

    public function create(): View
    {
        return view('staff.create', [
            'genders' => ['male' => 'Male', 'female' => 'Female', 'other' => 'Other'],
            'statuses' => ['active' => 'Active', 'inactive' => 'Inactive'],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateData($request);
        $data['staff_id'] = $this->nextStaffId();
        if ($request->hasFile('photo')) {
            $data['photo'] = Media::storeImage($request->file('photo'), 'staff');
        }

        $member = Staff::create($data);

        return redirect()->route('staff.show', $member)->with('success', "Staff member {$member->name} added successfully.");
    }

    public function show(Staff $staff): View
    {
        $staff->load('documents');

        return view('staff.show', compact('staff'));
    }

    public function edit(Staff $staff): View
    {
        return view('staff.edit', [
            'staff' => $staff,
            'genders' => ['male' => 'Male', 'female' => 'Female', 'other' => 'Other'],
            'statuses' => ['active' => 'Active', 'inactive' => 'Inactive'],
        ]);
    }

    public function update(Request $request, Staff $staff): RedirectResponse
    {
        $data = $this->validateData($request, $staff->id);
        if ($request->hasFile('photo')) {
            $data['photo'] = Media::storeImage($request->file('photo'), 'staff');
        }

        $staff->update($data);

        return redirect()->route('staff.show', $staff)->with('success', 'Staff record updated successfully.');
    }

    public function destroy(Staff $staff): RedirectResponse
    {
        $staff->delete();

        return redirect()->route('staff.index')->with('success', 'Staff record deleted.');
    }

    public function storeDocument(Request $request, Staff $staff): RedirectResponse
    {
        $request->validate([
            'category' => ['required', 'string', 'max:60'],
            'title' => ['nullable', 'string', 'max:150'],
            'file' => ['required', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $file = $request->file('file');
        $staff->documents()->create([
            'category' => $request->category,
            'title' => $request->title ?: $file->getClientOriginalName(),
            'path' => Media::storeDocument($file, 'documents/staff/'.$staff->id),
            'original_name' => $file->getClientOriginalName(),
            'mime' => $file->getMimeType(),
            'size' => $file->getSize(),
            'uploaded_by' => auth()->id(),
        ]);

        return back()->with('success', 'Document uploaded successfully.');
    }

    public function destroyDocument(Staff $staff, Document $document): RedirectResponse
    {
        abort_if($document->documentable_type !== Staff::class || $document->documentable_id !== $staff->id, 404);
        $document->delete();

        return back()->with('success', 'Document deleted.');
    }

    protected function validateData(Request $request, ?int $ignore = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'designation' => ['required', 'string', 'max:120'],
            'gender' => ['required', Rule::in(['male', 'female', 'other'])],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:120', Rule::unique('staff')->ignore($ignore)],
            'address' => ['nullable', 'string', 'max:500'],
            'joining_date' => ['nullable', 'date'],
            'salary' => ['nullable', 'numeric', 'min:0'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
    }

    protected function nextStaffId(): string
    {
        $last = Staff::orderByDesc('id')->value('staff_id');
        $seq = $last ? ((int) substr($last, -4)) + 1 : 1;

        return 'STF-'.date('Y').'-'.str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
    }
}
