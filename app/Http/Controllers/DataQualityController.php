<?php

namespace App\Http\Controllers;

use App\Support\DataQualityChecker;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DataQualityController extends Controller
{
    public function index(Request $request): View
    {
        $issues = DataQualityChecker::scanAll();
        $stats = DataQualityChecker::getStats();
        $category = $request->input('category');

        if ($category) {
            $issues = array_filter($issues, fn ($i) => $i['category'] === $category);
        }

        return view('quality.index', [
            'issues' => array_values($issues),
            'stats' => $stats,
            'selectedCategory' => $category,
            'categories' => [
                'all' => 'All Issues',
                'Students' => 'Students',
                'Teachers' => 'Teachers',
                'Staff' => 'Staff',
                'Academics' => 'Academics',
                'Finance' => 'Finance',
                'Examination' => 'Examination',
            ],
        ]);
    }
}
