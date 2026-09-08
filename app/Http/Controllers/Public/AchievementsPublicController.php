<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use App\Models\Setting;

class AchievementsPublicController extends Controller
{
    public function index()
    {
        $achievements = Achievement::with('student:id,name,photo,student_id')
            ->latest('created_at')
            ->paginate(12);
        $settings = Setting::first();

        return view('public.achievements', compact('achievements', 'settings'));
    }
}
