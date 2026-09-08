<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\AdmissionInquiry;
use App\Models\SchoolClass;
use App\Models\Setting;
use App\Models\WebsiteSetting;
use Illuminate\Http\Request;

class AdmissionPublicController extends Controller
{
    public function index()
    {
        $classes = SchoolClass::orderBy('name')->get();
        $settings = Setting::first();
        $websiteSettings = WebsiteSetting::getAll();

        return view('public.admission', compact('classes', 'settings', 'websiteSettings'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_name' => 'required|string|max:255',
            'parent_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'desired_class' => 'required|string|max:100',
            'previous_school' => 'nullable|string|max:500',
            'message' => 'nullable|string|max:1000',
        ]);

        AdmissionInquiry::create($validated);

        return redirect()->route('public.admission')
            ->with('success', 'Your inquiry has been submitted successfully! We will contact you soon.');
    }
}
