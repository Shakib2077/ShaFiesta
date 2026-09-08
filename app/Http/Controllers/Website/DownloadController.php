<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Download;
use Illuminate\Http\Request;

class DownloadController extends Controller
{
    public function index()
    {
        $downloads = Download::latest()->paginate(15);

        return view('admin.website.downloads.index', compact('downloads'));
    }

    public function create()
    {
        return view('admin.website.downloads.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'file' => 'required|file|max:10240',
            'category' => 'nullable|string|max:100',
            'description' => 'nullable|string|max:500',
            'is_published' => 'boolean',
        ]);

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $validated['file_path'] = $file->store('downloads', 'public');
            $validated['original_name'] = $file->getClientOriginalName();
        }

        Download::create($validated);

        return redirect()->route('admin.downloads.index')
            ->with('success', 'File uploaded successfully.');
    }

    public function destroy(Download $download)
    {
        if ($download->file_path && \Storage::disk('public')->exists($download->file_path)) {
            \Storage::disk('public')->delete($download->file_path);
        }

        $download->delete();

        return redirect()->route('admin.downloads.index')
            ->with('success', 'File deleted successfully.');
    }
}
