<?php

namespace App\Http\Controllers;

use App\Support\SmartAlerts;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AlertCenterController extends Controller
{
    public function index(Request $request): View
    {
        $alerts = SmartAlerts::detectAll();
        $stats = SmartAlerts::getStats();
        $module = $request->input('module');

        if ($module) {
            $alerts = array_filter($alerts, fn ($a) => $a['module'] === $module);
        }

        return view('alerts.center', [
            'alerts' => array_values($alerts),
            'stats' => $stats,
            'selectedModule' => $module,
            'modules' => [
                'all' => 'All Modules',
                'students' => 'Students',
                'attendance' => 'Attendance',
                'examination' => 'Examination',
                'finance' => 'Finance',
                'library' => 'Library',
                'operations' => 'Operations',
            ],
        ]);
    }

    public function stats(): array
    {
        return SmartAlerts::getStats();
    }
}
