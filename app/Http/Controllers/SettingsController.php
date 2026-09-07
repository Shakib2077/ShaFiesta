<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Setting;
use App\Support\Media;
use App\Support\SchoolSettings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function index(): View
    {
        $academicYears = AcademicYear::orderByDesc('start_date')->get();
        $settings = Setting::pluck('value', 'key');

        return view('settings.index', compact('academicYears', 'settings'));
    }

    public function updateSchool(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'school_name' => ['required', 'string', 'max:120'],
            'principal_name' => ['nullable', 'string', 'max:120'],
            'established_year' => ['nullable', 'string', 'max:10'],
            'motto' => ['nullable', 'string', 'max:200'],
            'address' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:120'],
            'website' => ['nullable', 'string', 'max:120'],
            'signature_name' => ['nullable', 'string', 'max:120'],
        ]);

        $this->saveKeys('general', $validated);

        return back()->with('success', 'School information updated successfully.');
    }

    public function updateBranding(Request $request): RedirectResponse
    {
        $request->validate([
            'school_logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,svg', 'max:2048'],
            'school_favicon' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,ico,svg', 'max:1024'],
        ]);

        if ($request->hasFile('school_logo')) {
            $path = Media::storeImage($request->file('school_logo'), 'settings');
            SchoolSettings::set('branding', 'school_logo', $path);
        }
        if ($request->hasFile('school_favicon')) {
            $path = Media::storeImage($request->file('school_favicon'), 'settings');
            SchoolSettings::set('branding', 'school_favicon', $path);
        }

        $request->validate(['date_format' => ['nullable', 'string', 'max:20']]);
        if ($request->filled('date_format')) {
            SchoolSettings::set('branding', 'date_format', $request->date_format);
        }

        return back()->with('success', 'Branding updated successfully. The new logo now appears across dashboards, ID cards, invoices and notices.');
    }

    public function updateAcademic(Request $request): RedirectResponse
    {
        $request->validate([
            'academic_year_id' => ['nullable', 'exists:academic_years,id'],
            'attendance_threshold' => ['required', 'numeric', 'min:1', 'max:100'],
        ]);

        if ($request->filled('academic_year_id')) {
            SchoolSettings::set('academic', 'academic_year_id', $request->academic_year_id);
        }
        SchoolSettings::set('academic', 'attendance_threshold', $request->attendance_threshold);

        return back()->with('success', 'Academic preferences saved.');
    }

    public function updateInvoice(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'currency' => ['required', 'string', 'max:10'],
            'currency_code' => ['nullable', 'string', 'max:10'],
            'invoice_footer' => ['nullable', 'string', 'max:500'],
        ]);

        $this->saveKeys('invoice', $validated);

        return back()->with('success', 'Invoice & finance preferences saved.');
    }

    protected function saveKeys(string $group, array $data): void
    {
        foreach ($data as $key => $value) {
            SchoolSettings::set($group, $key, $value);
        }
    }
}
