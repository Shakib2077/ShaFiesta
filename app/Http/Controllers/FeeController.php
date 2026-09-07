<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\FeeInvoice;
use App\Models\FeePayment;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Student;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class FeeController extends Controller
{
    public function invoices(Request $request): View
    {
        $invoices = FeeInvoice::query()
            ->with(['student:id,name,student_id,photo,roll', 'academicYear'])
            ->withSum('payments as paid_total', 'amount')
            ->when($request->filled('status') && $request->status !== 'all', fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('class_id'), fn ($q) => $q->whereHas('student', fn ($s) => $s->where('class_id', $request->class_id)))
            ->when($request->filled('q'), function ($q) use ($request) {
                $q->where('invoice_no', 'like', '%'.$request->q.'%')
                    ->orWhereHas('student', fn ($s) => $s->where('name', 'like', '%'.$request->q.'%'));
            })
            ->orderByDesc('created_at')
            ->paginate(12)
            ->withQueryString();

        $summary = [
            'total' => FeeInvoice::sum('amount'),
            'collected' => FeePayment::sum('amount'),
            'pending' => FeeInvoice::where('status', '!=', 'paid')->get()->sum(fn ($i) => $i->due_amount),
            'paid_count' => FeeInvoice::where('status', 'paid')->count(),
        ];

        $classes = SchoolClass::orderBy('name')->get();

        return view('finance.invoices', compact('invoices', 'summary', 'classes'));
    }

    public function createInvoice(): View
    {
        return view('finance.create-invoice', [
            'students' => Student::with(['schoolClass', 'section'])->whereIn('status', ['active', 'admitted', 'promoted'])->orderBy('name')->get(),
            'academicYears' => AcademicYear::orderByDesc('start_date')->get(),
        ]);
    }

    public function storeInvoice(Request $request): RedirectResponse
    {
        $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'title' => ['required', 'string', 'max:150'],
            'amount' => ['required', 'numeric', 'min:1'],
            'due_date' => ['required', 'date'],
            'academic_year_id' => ['nullable', 'exists:academic_years,id'],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        FeeInvoice::create([
            'invoice_no' => $this->nextInvoiceNo(),
            'student_id' => $request->student_id,
            'academic_year_id' => $request->academic_year_id ?: current_academic_year()?->id,
            'title' => $request->title,
            'amount' => $request->amount,
            'due_date' => $request->due_date,
            'note' => $request->note,
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('finance.invoices')->with('success', 'Fee invoice issued successfully.');
    }

    public function generate(): View
    {
        return view('finance.generate', [
            'classes' => SchoolClass::orderBy('name')->get(),
            'sections' => Section::all(),
            'academicYears' => AcademicYear::orderByDesc('start_date')->get(),
        ]);
    }

    public function generateStore(Request $request): RedirectResponse
    {
        $request->validate([
            'class_id' => ['required', 'exists:classes,id'],
            'section_id' => ['required', 'exists:sections,id'],
            'title' => ['required', 'string', 'max:150'],
            'amount' => ['required', 'numeric', 'min:1'],
            'due_date' => ['required', 'date'],
            'academic_year_id' => ['nullable', 'exists:academic_years,id'],
        ]);

        $students = Student::where('class_id', $request->class_id)
            ->where('section_id', $request->section_id)
            ->whereIn('status', ['active', 'admitted', 'promoted'])
            ->get();

        if ($students->isEmpty()) {
            return back()->with('warning', 'No active students found in the selected class & section.');
        }

        $existing = FeeInvoice::where('title', $request->title)
            ->where('due_date', $request->due_date)
            ->whereIn('student_id', $students->pluck('id'))
            ->count();

        if ($existing) {
            return back()->with('error', 'These invoices already exist for this fee & due date. Duplicate generation is blocked.');
        }

        DB::transaction(function () use ($students, $request) {
            foreach ($students as $student) {
                FeeInvoice::create([
                    'invoice_no' => $this->nextInvoiceNo(),
                    'student_id' => $student->id,
                    'academic_year_id' => $request->academic_year_id ?: current_academic_year()?->id,
                    'title' => $request->title,
                    'amount' => $request->amount,
                    'due_date' => $request->due_date,
                    'created_by' => auth()->id(),
                ]);
            }
        });

        return redirect()->route('finance.invoices')->with('success', count($students).' invoices generated for '.$students->first()->full_class_name.'.');
    }

    public function recordPayment(Request $request, FeeInvoice $invoice): RedirectResponse
    {
        $request->validate([
            'amount' => ['required', 'numeric', 'min:1'],
            'method' => ['required', 'in:cash,bank,card,mobile,other'],
            'paid_on' => ['required', 'date'],
            'reference' => ['nullable', 'string', 'max:100'],
        ]);

        $request->validate([
            'amount' => ['lte:'.$invoice->due_amount],
        ], ['amount.lte' => 'Payment exceeds the remaining balance of '.money($invoice->due_amount).'.']);

        FeePayment::create([
            'invoice_id' => $invoice->id,
            'amount' => $request->amount,
            'method' => $request->method,
            'paid_on' => $request->paid_on,
            'reference' => $request->reference,
            'received_by' => auth()->id(),
        ]);

        $invoice->refreshStatus();

        return back()->with('success', 'Payment of '.money($request->amount).' recorded successfully.');
    }

    public function printInvoice(FeeInvoice $invoice): View
    {
        $invoice->load(['student.schoolClass', 'student.section', 'payments', 'academicYear']);

        return view('finance.invoice-print', compact('invoice'));
    }

    public function invoicePdf(FeeInvoice $invoice)
    {
        $invoice->load(['student.schoolClass', 'student.section', 'payments', 'academicYear']);

        return Pdf::loadView('finance.invoice-pdf', compact('invoice'))
            ->download('Invoice-'.$invoice->invoice_no.'.pdf');
    }

    public function destroyInvoice(FeeInvoice $invoice): RedirectResponse
    {
        $invoice->delete();

        return back()->with('success', 'Invoice '.$invoice->invoice_no.' deleted.');
    }

    protected function nextInvoiceNo(): string
    {
        $last = FeeInvoice::orderByDesc('id')->value('invoice_no');
        $seq = $last ? ((int) substr($last, -4)) + 1 : 1;

        return 'INV-'.date('Y').'-'.str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
    }
}
