<?php

namespace App\Http\Controllers;

use App\Models\Bus;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransportController extends Controller
{
    public function index(): View
    {
        $buses = Bus::withCount('students')->orderBy('bus_number')->get();
        return view('transport.index', compact('buses'));
    }

    public function create(): View
    {
        return view('transport.form', ['bus' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'bus_number' => 'required|string|max:30|unique:buses',
            'driver_name' => 'required|string|max:100',
            'driver_phone' => 'nullable|string|max:20',
            'route' => 'required|string|max:150',
            'pickup_points' => 'nullable|string',
            'monthly_fee' => 'required|numeric|min:0',
        ]);
        Bus::create($data);
        return redirect()->route('transport.index')->with('success', 'Bus added.');
    }

    public function edit(Bus $bus): View
    {
        return view('transport.form', compact('bus'));
    }

    public function update(Request $request, Bus $bus): RedirectResponse
    {
        $data = $request->validate([
            'bus_number' => 'required|string|max:30|unique:buses,bus_number,' . $bus->id,
            'driver_name' => 'required|string|max:100',
            'driver_phone' => 'nullable|string|max:20',
            'route' => 'required|string|max:150',
            'pickup_points' => 'nullable|string',
            'monthly_fee' => 'required|numeric|min:0',
        ]);
        $bus->update($data);
        return redirect()->route('transport.index')->with('success', 'Bus updated.');
    }

    public function destroy(Bus $bus): RedirectResponse
    {
        $bus->delete();
        return back()->with('success', 'Bus deleted.');
    }

    public function assign(Bus $bus): View
    {
        $assigned = $bus->students()->pluck('students.id')->toArray();
        $students = Student::whereIn('status', ['active', 'admitted', 'promoted'])
            ->whereNotIn('id', $assigned)->orderBy('name')->get();
        return view('transport.assign', compact('bus', 'students'));
    }

    public function assignStore(Request $request, Bus $bus): RedirectResponse
    {
        $request->validate(['student_ids' => 'required|array', 'student_ids.*' => 'exists:students,id']);
        $bus->students()->syncWithoutDetaching($request->student_ids);
        return back()->with('success', 'Students assigned to bus.');
    }

    public function removeStudent(Bus $bus, Student $student): RedirectResponse
    {
        $bus->students()->detach($student->id);
        return back()->with('success', 'Student removed from bus.');
    }
}
