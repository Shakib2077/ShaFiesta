<?php

namespace App\Http\Controllers;

use App\Models\Salary;
use App\Models\Teacher;
use App\Models\Staff;
use App\Models\ActivityLog;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SalaryController extends Controller
{
    public function index(Request $request): View
    {
        $query = Salary::with('employee');
        if ($request->filled('month')) $query->where('month', $request->month);
        if ($request->filled('status')) $query->where('status', $request->status);
        if ($request->filled('type')) $query->where('employee_type', $request->type);

        $salaries = $query->orderByDesc('month')->paginate(20)->withQueryString();

        $teachers = Teacher::where('status', 'active')->orderBy('name')->get();
        $staff = Staff::where('status', 'active')->orderBy('name')->get();
        $months = Salary::distinct()->pluck('month')->sort()->values();

        return view('salary.index', compact('salaries', 'teachers', 'staff', 'months'));
    }

    public function create(): View
    {
        return view('salary.form', [
            'salary' => null,
            'teachers' => Teacher::where('status', 'active')->orderBy('name')->get(),
            'staff' => Staff::where('status', 'active')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'employee_id' => 'required|integer',
            'employee_type' => 'required|in:teacher,staff',
            'month' => 'required|date_format:Y-m',
            'basic_salary' => 'required|numeric|min:0',
            'allowance' => 'nullable|numeric|min:0',
            'bonus' => 'nullable|numeric|min:0',
            'deduction' => 'nullable|numeric|min:0',
            'advance' => 'nullable|numeric|min:0',
            'payment_date' => 'nullable|date',
            'status' => 'required|in:pending,paid,partial',
        ]);

        $exists = Salary::where('employee_id', $data['employee_id'])
            ->where('employee_type', $data['employee_type'])
            ->where('month', $data['month'])->exists();
        if ($exists) {
            return back()->withErrors(['month' => 'Salary already recorded for this employee in this month.'])->withInput();
        }

        $data['net_salary'] = Salary::calculateNet($data);
        Salary::create($data);
        ActivityLog::log('salary_created', "Salary recorded for {$data['employee_type']} #{$data['employee_id']} ({$data['month']})");

        return redirect()->route('salaries.index')->with('success', 'Salary recorded.');
    }

    public function edit(Salary $salary): View
    {
        return view('salary.form', [
            'salary' => $salary,
            'teachers' => Teacher::where('status', 'active')->orderBy('name')->get(),
            'staff' => Staff::where('status', 'active')->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Salary $salary): RedirectResponse
    {
        $data = $request->validate([
            'basic_salary' => 'required|numeric|min:0',
            'allowance' => 'nullable|numeric|min:0',
            'bonus' => 'nullable|numeric|min:0',
            'deduction' => 'nullable|numeric|min:0',
            'advance' => 'nullable|numeric|min:0',
            'payment_date' => 'nullable|date',
            'status' => 'required|in:pending,paid,partial',
        ]);
        $data['net_salary'] = Salary::calculateNet($data);
        $salary->update($data);

        return redirect()->route('salaries.index')->with('success', 'Salary updated.');
    }

    public function destroy(Salary $salary): RedirectResponse
    {
        $salary->delete();
        return back()->with('success', 'Salary record deleted.');
    }

    public function slip(Salary $salary): \Symfony\Component\HttpFoundation\Response
    {
        $salary->load('employee');
        $pdf = Pdf::loadView('salary.slip', ['salary' => $salary])->setPaper('a4');
        return $pdf->stream("salary-slip-{$salary->employee_name}-{$salary->month}.pdf");
    }

    public function report(Request $request): View
    {
        $month = $request->filled('month') ? $request->month : now()->format('Y-m');
        $salaries = Salary::with('employee')->where('month', $month)->get();
        $totalNet = $salaries->sum('net_salary');
        $totalBasic = $salaries->sum('basic_salary');
        $totalAllowance = $salaries->sum('allowance');
        $totalDeduction = $salaries->sum('deduction');

        return view('salary.report', compact('salaries', 'month', 'totalNet', 'totalBasic', 'totalAllowance', 'totalDeduction'));
    }
}
