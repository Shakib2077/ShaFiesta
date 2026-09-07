<?php

namespace App\Http\Controllers;

use App\Models\FeeAssignment;
use App\Models\FeeStructure;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\AcademicYear;
use App\Models\ActivityLog;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FeeStructureController extends Controller
{
    public function structures(): View
    {
        $structures = FeeStructure::with(['academicYear', 'schoolClass'])
            ->withCount(['assignments', 'assignments as paid_count' => fn($q) => $q->where('status', 'paid')])
            ->orderByDesc('created_at')->paginate(15)->withQueryString();

        return view('finance.structures', compact('structures'));
    }

    public function createStructure(): View
    {
        return view('finance.structure-form', [
            'structure' => null,
            'academicYears' => AcademicYear::orderByDesc('start_date')->get(),
            'classes' => SchoolClass::orderBy('name')->get(),
            'types' => FeeStructure::TYPES,
        ]);
    }

    public function storeStructure(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'type' => 'required|in:admission,monthly,exam,library,transport,other',
            'academic_year_id' => 'nullable|exists:academic_years,id',
            'class_id' => 'nullable|exists:classes,id',
            'amount' => 'required|numeric|min:0',
            'description' => 'nullable|string|max:500',
        ]);
        $structure = FeeStructure::create($data);
        ActivityLog::log('fee_structure_created', "Fee structure \"{$structure->name}\" created");

        return redirect()->route('finance.structures')->with('success', 'Fee structure created.');
    }

    public function editStructure(FeeStructure $structure): View
    {
        return view('finance.structure-form', [
            'structure' => $structure,
            'academicYears' => AcademicYear::orderByDesc('start_date')->get(),
            'classes' => SchoolClass::orderBy('name')->get(),
            'types' => FeeStructure::TYPES,
        ]);
    }

    public function updateStructure(Request $request, FeeStructure $structure): RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'type' => 'required|in:admission,monthly,exam,library,transport,other',
            'academic_year_id' => 'nullable|exists:academic_years,id',
            'class_id' => 'nullable|exists:classes,id',
            'amount' => 'required|numeric|min:0',
            'description' => 'nullable|string|max:500',
        ]);
        $structure->update($data);

        return redirect()->route('finance.structures')->with('success', 'Fee structure updated.');
    }

    public function destroyStructure(FeeStructure $structure): RedirectResponse
    {
        $structure->delete();
        return back()->with('success', 'Fee structure deleted.');
    }

    /* ─── Fee Assignment ──────────────────────────────────────── */
    public function assign(Request $request): View
    {
        $structures = FeeStructure::where('is_active', true)->orderBy('name')->get();
        $classId = $request->filled('class_id') ? (int) $request->class_id : null;
        $sectionId = $request->filled('section_id') ? (int) $request->section_id : null;

        $students = Student::query()
            ->whereIn('status', ['active', 'admitted', 'promoted'])
            ->when($classId, fn ($q) => $q->where('class_id', $classId))
            ->when($sectionId, fn ($q) => $q->where('section_id', $sectionId))
            ->orderBy('name')->get();

        return view('finance.assign', [
            'structures' => $structures,
            'students' => $students,
            'classes' => SchoolClass::orderBy('name')->get(),
            'classId' => $classId,
            'sectionId' => $sectionId,
        ]);
    }

    public function assignStore(Request $request): RedirectResponse
    {
        $request->validate([
            'fee_structure_id' => 'required|exists:fee_structures,id',
            'student_ids' => 'required|array|min:1',
            'student_ids.*' => 'exists:students,id',
            'discount' => 'nullable|numeric|min:0',
            'due_date' => 'nullable|date',
        ]);

        $structure = FeeStructure::findOrFail($request->fee_structure_id);
        $created = 0;
        foreach ($request->student_ids as $studentId) {
            $exists = FeeAssignment::where('fee_structure_id', $structure->id)->where('student_id', $studentId)->exists();
            if (!$exists) {
                FeeAssignment::create([
                    'fee_structure_id' => $structure->id,
                    'student_id' => $studentId,
                    'amount' => $structure->amount,
                    'discount' => $request->discount ?? 0,
                    'status' => 'pending',
                    'due_date' => $request->due_date,
                ]);
                $created++;
            }
        }

        return back()->with('success', "{$created} assignment(s) created.");
    }

    /* ─── Invoice & Payment ──────────────────────────────────── */
    public function invoices(Request $request): View
    {
        $assignments = FeeAssignment::with(['student', 'feeStructure'])
            ->when($request->filled('status') && $request->status !== 'all', fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('student_id'), fn ($q) => $q->where('student_id', $request->student_id))
            ->orderByDesc('created_at')->paginate(20)->withQueryString();

        return view('finance.fee-invoices', compact('assignments'));
    }

    public function recordPayment(Request $request, FeeAssignment $assignment): RedirectResponse
    {
        $data = $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:cash,bank,mobile,cheque',
        ]);

        $assignment->paid = $assignment->paid + $data['amount'];
        if ($assignment->paid >= ($assignment->amount - $assignment->discount)) {
            $assignment->status = 'paid';
        } else {
            $assignment->status = 'partial';
        }
        $assignment->save();

        ActivityLog::log('fee_payment', "Payment of {$data['amount']} recorded for student #{$assignment->student_id}");

        return back()->with('success', 'Payment recorded.');
    }

    public function invoicePdf(FeeAssignment $assignment): \Symfony\Component\HttpFoundation\Response
    {
        $assignment->load(['student.schoolClass', 'student.section', 'feeStructure']);
        $invoiceNumber = 'INV-' . str_pad($assignment->id, 5, '0', STR_PAD_LEFT);

        $pdf = Pdf::loadView('finance.fee-invoice-pdf', [
            'assignment' => $assignment,
            'invoiceNumber' => $invoiceNumber,
        ])->setPaper('a4');

        return $pdf->stream("invoice-{$invoiceNumber}.pdf");
    }

    public function overdues(): View
    {
        $overdue = FeeAssignment::where('status', 'overdue')
            ->orWhere(function ($q) {
                $q->where('status', 'pending')->where('due_date', '<', now());
            })
            ->orWhere(function ($q) {
                $q->where('status', 'partial')->where('due_date', '<', now());
            })
            ->update(['status' => 'overdue']);

        return $this->invoices(new Request(['status' => 'overdue']));
    }
}
