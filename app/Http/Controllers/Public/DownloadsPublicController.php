<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Download;
use App\Models\Setting;
use Illuminate\Support\Facades\Storage;

class DownloadsPublicController extends Controller
{
    public function index()
    {
        $downloads = Download::where('is_published', true)->latest()->get();
        $categories = $downloads->pluck('category')->unique()->values();
        $settings = Setting::first();

        return view('public.downloads', compact('downloads', 'categories', 'settings'));
    }

    public function download(Download $download)
    {
        if (!$download->is_published || !Storage::disk('public')->exists($download->file_path)) {
            abort(404);
        }

        return Storage::disk('public')->download(
            $download->file_path,
            $download->original_name ?? basename($download->file_path)
        );
    }
}
