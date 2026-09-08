<?php

namespace App\Http\Controllers;

use App\Models\{AcademicYear, SchoolClass, Section, Student, Teacher, Staff, Subject, Mark, Exam};
use App\Models\FeeAssignment;
use App\Support\Media;
use Illuminate\Http\{RedirectResponse, Request};
use Illuminate\Support\Facades\{DB, Hash};
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ImportController extends Controller
{
    public function index(): View
    {
        return view('import.index');
    }

    public function preview(Request $request): View
    {
        $request->validate([
            'file' => 'required|file|csv,txt|max:10240',
            'import_type' => 'required|in:students,teachers,staff,marks,fees',
        ]);

        $file = $request->file('file');
        $rows = $this->parseCsv($file);
        $headers = array_shift($rows);

        $type = $request->import_type;
        $template = $this->getTemplate($type);
        $mapped = $this->mapRows($headers, $rows, $template);
        $validation = $this->validateRows($mapped, $type);

        return view('import.preview', [
            'type' => $type,
            'headers' => $headers,
            'rows' => $mapped,
            'validation' => $validation,
            'filename' => $file->getClientOriginalName(),
        ]);
    }

    public function execute(Request $request): RedirectResponse
    {
        $request->validate([
            'import_type' => 'required|in:students,teachers,staff,marks,fees',
            'rows' => 'required|json',
        ]);

        $rows = json_decode($request->rows, true);
        $type = $request->import_type;
        $validation = $this->validateRows($rows, $type);
        $validRows = $validation['valid'];

        if (empty($validRows)) {
            return back()->with('error', 'No valid rows to import.');
        }

        $imported = 0;
        $errors = [];

        DB::beginTransaction();
        try {
            foreach ($validRows as $i => $row) {
                try {
                    $this->importRow($row, $type, $i + 1);
                    $imported++;
                } catch (\Exception $e) {
                    $errors[] = "Row " . ($i + 1) . ": " . $e->getMessage();
                }
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Import failed: ' . $e->getMessage());
        }

        $msg = "Imported {$imported} records successfully.";
        if (!empty($errors)) {
            $msg .= ' ' . count($errors) . ' row(s) failed.';
        }

        return redirect()->route('import.index')->with('success', $msg)->with('importErrors', $errors);
    }

    public function template(string $type): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $template = $this->getTemplate($type);
        $filename = "import_{$type}_template.csv";

        return response()->stream(function () use ($template) {
            $out = fopen('php://output', 'w');
            fputcsv($out, $template['headers']);
            if (!empty($template['example'])) {
                fputcsv($out, $template['example']);
            }
            fclose($out);
        }, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    /* ─── Helpers ─────────────────────────────────────────── */
    private function parseCsv($file): array
    {
        $content = file_get_contents($file->getRealPath());
        $lines = explode("\n", $content);
        $rows = [];
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line !== '') {
                $row = str_getcsv($line);
                $rows[] = array_map('trim', $row);
            }
        }
        return $rows;
    }

    private function mapRows(array $headers, array $rows, array $template): array
    {
        $map = $template['map'];
        $result = [];
        foreach ($rows as $row) {
            $mapped = [];
            foreach ($map as $csvCol => $dbField) {
                $idx = array_search($csvCol, $headers);
                $mapped[$dbField] = $idx !== false ? ($row[$idx] ?? '') : '';
            }
            $result[] = $mapped;
        }
        return $result;
    }

    private function getTemplate(string $type): array
    {
        return match ($type) {
            'students' => [
                'headers' => ['Name', 'Gender', 'DOB', 'Phone', 'Blood Group', 'Religion', 'Address', 'Emergency Contact', 'Class', 'Section', 'Roll', 'Previous School'],
                'example' => ['Rahim Uddin', 'male', '2010-05-15', '01712345678', 'B+', 'Islam', 'Dhaka', '01798765432', '1', 'A', '1', 'Dhaka Public School'],
                'map' => ['Name' => 'name', 'Gender' => 'gender', 'DOB' => 'dob', 'Phone' => 'phone', 'Blood Group' => 'blood_group', 'Religion' => 'religion', 'Address' => 'address', 'Emergency Contact' => 'emergency_contact', 'Class' => 'class_name', 'Section' => 'section_name', 'Roll' => 'roll', 'Previous School' => 'previous_school'],
            ],
            'teachers' => [
                'headers' => ['Name', 'Gender', 'Phone', 'Email', 'Designation', 'Qualification', 'Salary', 'Status'],
                'example' => ['Fatima Begum', 'female', '01712345679', 'fatima@school.com', 'Assistant Teacher', 'M.Ed', '25000', 'active'],
                'map' => ['Name' => 'name', 'Gender' => 'gender', 'Phone' => 'phone', 'Email' => 'email', 'Designation' => 'designation', 'Qualification' => 'qualification', 'Salary' => 'salary', 'Status' => 'status'],
            ],
            'staff' => [
                'headers' => ['Name', 'Gender', 'Phone', 'Email', 'Designation', 'Salary', 'Status'],
                'example' => ['Karim Ahmed', 'male', '01712345680', 'karim@school.com', 'Accountant', '20000', 'active'],
                'map' => ['Name' => 'name', 'Gender' => 'gender', 'Phone' => 'phone', 'Email' => 'email', 'Designation' => 'designation', 'Salary' => 'salary', 'Status' => 'status'],
            ],
            'marks' => [
                'headers' => ['Student ID', 'Exam Name', 'Subject Code', 'Obtained Marks'],
                'example' => ['STD-2024-0001', 'Mid Term', 'MATH-101', '75'],
                'map' => ['Student ID' => 'student_id', 'Exam Name' => 'exam_name', 'Subject Code' => 'subject_code', 'Obtained Marks' => 'obtained_marks'],
            ],
            'fees' => [
                'headers' => ['Student ID', 'Fee Type', 'Amount', 'Discount', 'Status'],
                'example' => ['STD-2024-0001', 'Monthly Fee', '3000', '0', 'pending'],
                'map' => ['Student ID' => 'student_id', 'Fee Type' => 'fee_type', 'Amount' => 'amount', 'Discount' => 'discount', 'Status' => 'status'],
            ],
        };
    }

    private function validateRows(array $rows, string $type): array
    {
        $valid = [];
        $invalid = [];
        $duplicates = [];
        $seen = [];

        $classes = SchoolClass::pluck('id', 'name')->toArray();
        $sections = Section::pluck('id', ['name'])->toArray();
        $studentIds = Student::pluck('id', 'student_id')->toArray();
        $teacherIds = Teacher::pluck('id', 'teacher_id')->toArray();
        $staffIds = Staff::pluck('id', 'staff_id')->toArray();

        foreach ($rows as $i => $row) {
            $errors = [];

            // Type-specific validation
            if ($type === 'students') {
                if (empty($row['name'])) $errors[] = 'Missing name';
                if (!in_array($row['gender'] ?? '', ['male', 'female', 'other'])) $errors[] = 'Invalid gender';
                if (!empty($row['dob']) && !strtotime($row['dob'])) $errors[] = 'Invalid date format';

                $classId = $classes[$row['class_name']] ?? null;
                if (!empty($row['class_name']) && !$classId) $errors[] = 'Invalid class: ' . $row['class_name'];
            }
            elseif ($type === 'teachers') {
                if (empty($row['name'])) $errors[] = 'Missing name';
                if (!empty($row['email']) && !filter_var($row['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email';
            }
            elseif ($type === 'staff') {
                if (empty($row['name'])) $errors[] = 'Missing name';
                if (!empty($row['email']) && !filter_var($row['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email';
            }
            elseif ($type === 'marks') {
                if (empty($row['student_id'])) $errors[] = 'Missing student ID';
                elseif (!isset($studentIds[$row['student_id']])) $errors[] = 'Student not found: ' . $row['student_id'];
                if (empty($row['exam_name'])) $errors[] = 'Missing exam name';
                if (empty($row['subject_code'])) $errors[] = 'Missing subject code';
                elseif (!Subject::where('code', $row['subject_code'])->exists()) $errors[] = 'Subject not found: ' . $row['subject_code'];
                if (!is_numeric($row['obtained_marks'] ?? '')) $errors[] = 'Invalid marks';
            }
            elseif ($type === 'fees') {
                if (empty($row['student_id'])) $errors[] = 'Missing student ID';
                elseif (!isset($studentIds[$row['student_id']])) $errors[] = 'Student not found: ' . $row['student_id'];
                if (empty($row['amount']) || !is_numeric($row['amount'])) $errors[] = 'Invalid amount';
            }

            // Duplicate detection
            $key = md5(serialize($row));
            if (isset($seen[$key])) {
                $duplicates[] = $i;
            } else {
                $seen[$key] = true;
            }

            if (!empty($errors)) {
                $invalid[$i] = ['row' => $row, 'errors' => $errors];
            } else {
                $valid[] = $row;
            }
        }

        return [
            'total' => count($rows),
            'valid' => $valid,
            'invalid' => $invalid,
            'duplicates' => $duplicates,
            'valid_count' => count($valid),
            'invalid_count' => count($invalid),
            'duplicate_count' => count($duplicates),
        ];
    }

    private function importRow(array $row, string $type, int $lineNum): void
    {
        match ($type) {
            'students' => $this->importStudent($row),
            'teachers' => $this->importTeacher($row),
            'staff' => $this->importStaff($row),
            'marks' => $this->importMark($row),
            'fees' => $this->importFee($row),
        };
    }

    private function importStudent(array $row): void
    {
        $classId = SchoolClass::where('name', $row['class_name'] ?? '')->first()?->id;
        $sectionId = null;
        if ($classId && !empty($row['section_name'])) {
            $sectionId = Section::where('class_id', $classId)->where('name', $row['section_name'])->first()?->id;
        }

        $last = Student::withTrashed()->orderByDesc('id')->value('student_id');
        $seq = $last ? ((int) substr($last, -4)) + 1 : 1;
        $studentId = 'STD-' . date('Y') . '-' . str_pad((string) $seq, 4, '0', STR_PAD_LEFT);

        $year = date('Y');
        $admCount = Student::withTrashed()->where('admission_number', 'like', 'ADM-' . $year . '-%')->count() + 1;
        $admNum = 'ADM-' . $year . '-' . str_pad((string) $admCount, 4, '0', STR_PAD_LEFT);

        Student::create([
            'student_id' => $studentId,
            'admission_number' => $admNum,
            'name' => $row['name'],
            'gender' => $row['gender'] ?? 'other',
            'dob' => !empty($row['dob']) ? $row['dob'] : null,
            'phone' => $row['phone'] ?? null,
            'blood_group' => $row['blood_group'] ?? null,
            'religion' => $row['religion'] ?? null,
            'address' => $row['address'] ?? null,
            'emergency_contact' => $row['emergency_contact'] ?? null,
            'class_id' => $classId,
            'section_id' => $sectionId,
            'roll' => !empty($row['roll']) ? (int) $row['roll'] : null,
            'previous_school' => $row['previous_school'] ?? null,
            'status' => 'active',
            'admission_date' => now(),
            'academic_year_id' => \App\Models\AcademicYear::where('is_active', true)->first()?->id,
        ]);
    }

    private function importTeacher(array $row): void
    {
        $last = Teacher::orderByDesc('id')->value('teacher_id');
        $seq = $last ? ((int) substr($last, -4)) + 1 : 1;

        Teacher::create([
            'teacher_id' => 'TCH-' . date('Y') . '-' . str_pad((string) $seq, 4, '0', STR_PAD_LEFT),
            'name' => $row['name'],
            'gender' => $row['gender'] ?? 'other',
            'phone' => $row['phone'] ?? null,
            'email' => $row['email'] ?? null,
            'designation' => $row['designation'] ?? 'Teacher',
            'qualification' => $row['qualification'] ?? null,
            'salary' => $row['salary'] ?? 0,
            'status' => $row['status'] ?? 'active',
            'joining_date' => now(),
        ]);
    }

    private function importStaff(array $row): void
    {
        $last = Staff::orderByDesc('id')->value('staff_id');
        $seq = $last ? ((int) substr($last, -4)) + 1 : 1;

        Staff::create([
            'staff_id' => 'STF-' . date('Y') . '-' . str_pad((string) $seq, 4, '0', STR_PAD_LEFT),
            'name' => $row['name'],
            'gender' => $row['gender'] ?? 'other',
            'phone' => $row['phone'] ?? null,
            'email' => $row['email'] ?? null,
            'designation' => $row['designation'] ?? 'Staff',
            'salary' => $row['salary'] ?? 0,
            'status' => $row['status'] ?? 'active',
            'joining_date' => now(),
        ]);
    }

    private function importMark(array $row): void
    {
        $student = Student::where('student_id', $row['student_id'])->first();
        $subject = Subject::where('code', $row['subject_code'])->first();
        $exam = Exam::where('name', $row['exam_name'])->first();

        if (!$student || !$subject || !$exam) {
            throw new \Exception('Referenced record not found');
        }

        $obtained = (int) $row['obtained_marks'];
        if ($obtained > $subject->full_marks) $obtained = $subject->full_marks;
        $pct = $subject->full_marks > 0 ? $obtained / $subject->full_marks * 100 : 0;

        Mark::updateOrCreate(
            ['exam_id' => $exam->id, 'student_id' => $student->id, 'subject_id' => $subject->id],
            [
                'obtained_marks' => $obtained,
                'theory_marks' => $obtained,
                'grade' => \App\Support\Grade::letter($pct),
                'entered_by' => auth()->id(),
            ]
        );
    }

    private function importFee(array $row): void
    {
        $student = Student::where('student_id', $row['student_id'])->first();
        if (!$student) throw new \Exception('Student not found');

        $structures = \App\Models\FeeStructure::where('name', $row['fee_type'] ?? '')->first();

        FeeAssignment::create([
            'fee_structure_id' => $structures?->id,
            'student_id' => $student->id,
            'amount' => $row['amount'] ?? 0,
            'discount' => $row['discount'] ?? 0,
            'status' => $row['status'] ?? 'pending',
            'due_date' => now()->addMonth(),
        ]);
    }
}
