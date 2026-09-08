<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use App\Models\Setting;

class TeachersPublicController extends Controller
{
    public function index()
    {
        $teachers = Teacher::where('status', 'active')->orderBy('name')->paginate(12);
        $settings = Setting::first();

        return view('public.teachers', compact('teachers', 'settings'));
    }

    public function show(Teacher $teacher)
    {
        $settings = Setting::first();

        return view('public.teacher-detail', compact('teacher', 'settings'));
    }
}
