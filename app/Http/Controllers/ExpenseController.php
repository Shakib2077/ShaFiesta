<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\FeeAssignment;
use App\Models\Salary;
use App\Models\ActivityLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExpenseController extends Controller
{
    public function dashboard(): View
    {
        $year = now()->year;
        $month = now()->month;

        $totalCollection = FeeAssignment::where('status', 'paid')->sum('paid')
            + FeeAssignment::where('status', 'partial')->sum('paid');
        $totalExpense = Expense::whereYear('date', $year)->sum('amount');
        $totalSalary = Salary::where('status', 'paid')->whereYear('created_at', $year)->sum('net_salary');
        $pendingFees = FeeAssignment::whereIn('status', ['pending', 'partial', 'overdue'])->sum(\DB::raw('amount - discount - paid'));

        // Monthly chart data
        $monthlyCollection = FeeAssignment::whereMonth('created_at', $month)->whereYear('created_at', $year)->sum('paid');
        $monthlyExpense = Expense::whereMonth('date', $month)->whereYear('date', $year)->sum('amount');
        $monthlySalary = Salary::whereMonth('created_at', $month)->whereYear('created_at', $year)->where('status', 'paid')->sum('net_salary');

        // Last 6 months data for chart
        $chartLabels = [];
        $chartCollection = [];
        $chartExpenses = [];
        for ($i = 5; $i >= 0; $i--) {
            $m = now()->subMonths($i);
            $chartLabels[] = $m->format('M Y');
            $chartCollection[] = (float) FeeAssignment::whereMonth('created_at', $m->month)->whereYear('created_at', $m->year)->sum('paid');
            $chartExpenses[] = (float) Expense::whereMonth('date', $m->month)->whereYear('date', $m->year)->sum('amount');
        }

        // Expense by category
        $byCategory = Expense::whereYear('date', $year)
            ->selectRaw('category, sum(amount) as total')
            ->groupBy('category')->pluck('total', 'category');

        // Recent expenses
        $recentExpenses = Expense::latest('date')->take(8)->get();

        return view('finance.dashboard', compact(
            'totalCollection', 'totalExpense', 'totalSalary', 'pendingFees',
            'monthlyCollection', 'monthlyExpense', 'monthlySalary',
            'chartLabels', 'chartCollection', 'chartExpenses', 'byCategory', 'recentExpenses'
        ));
    }

    public function index(Request $request): View
    {
        $expenses = Expense::query()
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->category))
            ->when($request->filled('from'), fn ($q) => $q->where('date', '>=', $request->from))
            ->when($request->filled('to'), fn ($q) => $q->where('date', '<=', $request->to))
            ->latest('date')->paginate(20)->withQueryString();

        return view('finance.expenses', [
            'expenses' => $expenses,
            'categories' => Expense::CATEGORIES,
        ]);
    }

    public function create(): View
    {
        return view('finance.expense-form', ['expense' => null, 'categories' => Expense::CATEGORIES]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'date' => 'required|date',
            'category' => 'required|in:' . implode(',', array_keys(Expense::CATEGORIES)),
            'title' => 'required|string|max:150',
            'amount' => 'required|numeric|min:0.01',
            'description' => 'nullable|string|max:1000',
            'attachment' => 'nullable|file|max:5120',
        ]);
        $data['created_by'] = auth()->id();
        if ($request->hasFile('attachment')) {
            $data['attachment'] = $request->file('attachment')->store('expenses', 'public');
        }
        Expense::create($data);
        ActivityLog::log('expense_created', "Expense \"{$data['title']}\" ({$data['amount']}) created");

        return redirect()->route('expenses.index')->with('success', 'Expense recorded.');
    }

    public function edit(Expense $expense): View
    {
        return view('finance.expense-form', ['expense' => $expense, 'categories' => Expense::CATEGORIES]);
    }

    public function update(Request $request, Expense $expense): RedirectResponse
    {
        $data = $request->validate([
            'date' => 'required|date',
            'category' => 'required|in:' . implode(',', array_keys(Expense::CATEGORIES)),
            'title' => 'required|string|max:150',
            'amount' => 'required|numeric|min:0.01',
            'description' => 'nullable|string|max:1000',
            'attachment' => 'nullable|file|max:5120',
        ]);
        if ($request->hasFile('attachment')) {
            $data['attachment'] = $request->file('attachment')->store('expenses', 'public');
        }
        $expense->update($data);

        return redirect()->route('expenses.index')->with('success', 'Expense updated.');
    }

    public function destroy(Expense $expense): RedirectResponse
    {
        $expense->delete();
        return back()->with('success', 'Expense deleted.');
    }
}
