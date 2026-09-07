<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\Attendance;
use App\Models\Event;
use App\Models\Exam;
use App\Models\FeeInvoice;
use App\Models\FeePayment;
use App\Models\Mark;
use App\Models\Notice;
use App\Models\Promotion;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Staff;
use App\Models\Student;
use App\Models\StudentStatusHistory;
use App\Models\Subject;
use App\Models\Teacher;
use App\Support\Avatar;
use App\Support\Grade;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        mt_srand(20260907);

        $this->command?->info('Seeding academic structure…');
        $years = $this->seedAcademicYears();
        $classes = $this->seedClasses();
        $this->seedTeachersStaff();
        $this->seedSections();
        $this->seedSubjects($classes);

        $this->command?->info('Seeding students & attendance…');
        $sections = Section::with('schoolClass')->orderBy('class_id')->get();
        $students = $this->seedStudents($sections, $years);

        $this->command?->info('Seeding fees, exams & operations…');
        $this->seedFees($students, $years);
        $this->seedExams($students);
        $this->seedNoticesEvents();
        $this->seedLibrary($students);
        $this->seedNotifications();

        $this->command?->info('✔ Demo data ready — login with admin@shafiesta.edu / password');
    }

    protected function seedAcademicYears(): array
    {
        $years = [
            ['2024 – 2025', '2024-01-01', '2024-12-31', false],
            ['2025 – 2026', '2025-01-01', '2025-12-31', false],
            ['2026 – 2027', '2026-01-01', '2026-12-31', true],
        ];
        $out = [];
        foreach ($years as [$name, $start, $end, $active]) {
            $out[$name] = AcademicYear::create([
                'name' => $name, 'start_date' => $start, 'end_date' => $end, 'is_active' => $active,
            ]);
        }

        return $out;
    }

    protected function seedClasses(): array
    {
        $data = [
            ['Class One', 'I', 45, 'Foundation year — literacy & numeracy'],
            ['Class Two', 'II', 45, 'Foundation year — literacy & numeracy'],
            ['Class Three', 'III', 45, 'Middle primary — critical thinking'],
            ['Class Four', 'IV', 45, 'Middle primary — critical thinking'],
            ['Class Five', 'V', 45, 'Upper primary — board exam prep'],
            ['Class Six', 'VI', 45, 'Junior secondary'],
            ['Class Seven', 'VII', 45, 'Junior secondary'],
            ['Class Eight', 'VIII', 45, 'Junior secondary — PEC foundation'],
        ];

        $classes = [];
        foreach ($data as [$name, $code, $cap, $desc]) {
            $classes[$name] = SchoolClass::create([
                'name' => $name, 'code' => $code, 'capacity' => $cap, 'description' => $desc,
            ]);
        }

        return $classes;
    }

    protected function seedTeachersStaff(): void
    {
        $teachers = [
            ['Rezaul Karim', 'male', 'M.Sc in Mathematics, B.Ed', 'Senior Teacher — Mathematics', 'Mathematics'],
            ['Farhana Akter', 'female', 'M.A in English, B.Ed', 'Senior Teacher — English', 'English'],
            ['Mehedi Hasan', 'male', 'M.Sc in Physics, B.Ed', 'Teacher — Science', 'General Science'],
            ['Sabina Yasmin', 'female', 'M.A in Bengali, B.Ed', 'Teacher — Bengali', 'Bangla'],
            ['Tanvir Ahmed', 'male', 'B.Sc in CSE', 'Teacher — ICT', 'Information Technology'],
            ['Nusrat Chowdhury', 'female', 'M.A in Social Science', 'Teacher — Social Studies', 'Social Studies'],
            ['Shahidul Islam', 'male', 'M.Com, DIT', 'Assistant Teacher', 'English'],
            ['Rumana Pervin', 'female', 'M.A in Islamic Studies', 'Assistant Teacher', 'Bangla'],
        ];

        $pools = [
            'male' => ['Rahim Uddin', 'Rafiq Ahmed', 'Karim Mia', 'Jamal Hossain', 'Nazrul Islam', 'Shafiq Rahman', 'Kawsar Ali', 'Hasan Mahmud'],
            'female' => ['Fatema Begum', 'Ayesha Siddiqua', 'Nadia Rahman', 'Tania Islam', 'Shirin Akter', 'Rokeya Khatun', 'Sumaiya Karim', 'Marufa Chowdhury'],
        ];

        foreach ($teachers as $i => $t) {
            Teacher::create([
                'teacher_id' => 'TCH-2026-'.str_pad((string) ($i + 1), 4, '0', STR_PAD_LEFT),
                'name' => $t[0],
                'photo' => Avatar::make($t[0], $i, 256),
                'gender' => $t[1],
                'dob' => Carbon::create(rand(1975, 1990), rand(1, 12), rand(1, 28)),
                'phone' => '+880 17'.rand(10000000, 99999999),
                'email' => strtolower(str_replace(' ', '.', $t[0])).'@shafiesta.edu',
                'address' => 'Dhaka, Bangladesh',
                'qualification' => $t[2],
                'designation' => $t[3],
                'joining_date' => Carbon::create(rand(2012, 2024), rand(1, 6), rand(1, 28)),
                'salary' => rand(25000, 55000),
                'status' => 'active',
            ]);
        }

        $staffJobs = [
            ['Abdul Kader', 'Office Assistant', 'male'],
            ['Morshed Alam', 'Accountant', 'male'],
            ['Salma Khatun', 'Librarian', 'female'],
            ['Jahangir Alam', 'Lab Assistant', 'male'],
            ['Hasina Begum', 'Canteen Supervisor', 'female'],
        ];

        foreach ($staffJobs as $i => $s) {
            Staff::create([
                'staff_id' => 'STF-2026-'.str_pad((string) ($i + 1), 4, '0', STR_PAD_LEFT),
                'name' => $s[0],
                'photo' => Avatar::make($s[0], $i + 4, 256),
                'designation' => $s[1],
                'gender' => $s[2],
                'phone' => '+880 18'.rand(10000000, 99999999),
                'email' => strtolower(str_replace(' ', '.', $s[0])).'@shafiesta.edu',
                'joining_date' => Carbon::create(rand(2015, 2025), rand(1, 6), rand(1, 28)),
                'salary' => rand(15000, 30000),
                'status' => 'active',
            ]);
        }
    }

    protected function seedSections(): void
    {
        $teachers = Teacher::get();
        $t = 0;
        foreach (SchoolClass::orderBy('id')->get() as $i => $class) {
            foreach (['A', 'B'] as $suffix) {
                $section = Section::create([
                    'class_id' => $class->id,
                    'name' => $suffix,
                    'room' => 'Room '.($i * 20 + array_search($suffix, ['A', 'B']) + 101),
                    'capacity' => 40,
                    'class_teacher_id' => $teachers->get($t % $teachers->count())->id,
                ]);
                $t++;
            }
        }
    }

    protected function assignClassTeachers(): void
    {
        $teachers = Teacher::get();
        Section::all()->each(function (Section $section, $idx) use ($teachers) {
            $section->update(['class_teacher_id' => $teachers->get($idx % $teachers->count())->id]);
        });
    }

    protected function seedSubjects(array $classes): void
    {
        $plan = [
            ['English', 'ENG', 100, 33, 100, 0, 'theory'],
            ['Bangla', 'BAN', 100, 33, 100, 0, 'theory'],
            ['Mathematics', 'MATH', 100, 33, 100, 0, 'theory'],
            ['General Science', 'SCI', 100, 40, 70, 30, 'theory_practical'],
            ['Social Studies', 'SS', 100, 33, 100, 0, 'theory'],
            ['Information Technology', 'ICT', 100, 40, 60, 40, 'theory_practical'],
        ];

        foreach ($classes as $name => $class) {
            foreach ($plan as $i => $p) {
                Subject::create([
                    'name' => $p[0],
                    'code' => $p[1].'-'.$class->code,
                    'class_id' => $class->id,
                    'full_marks' => $p[2], 'pass_marks' => $p[3],
                    'theory_marks' => $p[4], 'practical_marks' => $p[5],
                    'type' => $p[6],
                ]);
            }
        }

        // Assign teachers to their subjects
        $teacherIdx = 0;
        foreach (Subject::get()->groupBy('name') as $name => $subjects) {
            $teacher = Teacher::get()->get($teacherIdx % Teacher::count());
            $ids = $subjects->pluck('id')->all();
            $teacher->subjects()->attach($ids);
            $teacher->classes()->attach($subjects->pluck('class_id')->unique()->all());
            $teacherIdx++;
        }
    }

    protected function seedStudents($sections, array $years): \Illuminate\Support\Collection
    {
        $males = ['Rafi', 'Arif', 'Sajid', 'Tanim', 'Nayeem', 'Fahim', 'Rudro', 'Shohan', 'Arko', 'Mahin', 'Sabbir', 'Ashik'];
        $females = ['Nusrat', 'Tanha', 'Mim', 'Sumi', 'Ritu', 'Mitu', 'Antara', 'Farzana', 'Sharmin', 'Nodi', 'Priya', 'Adiba'];
        $surnames = ['Hasan', 'Rahman', 'Islam', 'Ahmed', 'Chowdhury', 'Karim', 'Uddin', 'Hossain', 'Sarker', 'Mia'];
        $activeYear = $years['2026 – 2027'];
        $prevYear = $years['2025 – 2026'];
        $olderYear = $years['2024 – 2025'];
        $students = collect();
        $seq = 1;

        foreach ($sections as $section) {
            $count = rand(9, 13);
            for ($r = 1; $r <= $count; $r++) {
                $female = (bool) mt_rand(0, 1);
                $first = $female ? $females[mt_rand(0, 11)] : $males[mt_rand(0, 11)];
                $last = $surnames[mt_rand(0, 9)];
                $name = $first.' '.$last;
                $gender = $female ? 'female' : 'male';
                $classOrder = $section->schoolClass->name;
                $classIdx = (int) str_replace(['Class One', 'Class Two', 'Class Three', 'Class Four', 'Class Five', 'Class Six', 'Class Seven', 'Class Eight'], [1, 2, 3, 4, 5, 6, 7, 8], $classOrder);

                $admissionYear = mt_rand(1, 4) === 1 ? 2023 : (mt_rand(0, 1) ? 2025 : 2026);
                $student = Student::create([
                    'student_id' => 'STD-2026-'.str_pad((string) $seq, 4, '0', STR_PAD_LEFT),
                    'admission_number' => 'ADM-2026-'.str_pad((string) $seq, 4, '0', STR_PAD_LEFT),
                    'name' => $name,
                    'photo' => Avatar::make($name, $seq, 256),
                    'dob' => Carbon::create(now()->year - $classIdx - 5 - mt_rand(0, 2), mt_rand(1, 12), mt_rand(1, 28)),
                    'gender' => $gender,
                    'blood_group' => ['A+', 'B+', 'O+', 'AB+', 'O-'][mt_rand(0, 4)],
                    'religion' => mt_rand(0, 6) ? 'Islam' : 'Hinduism',
                    'phone' => '+880 19'.rand(10000000, 99999999),
                    'address' => 'Dhaka, Bangladesh',
                    'emergency_contact' => '+880 19'.rand(10000000, 99999999),
                    'admission_date' => Carbon::create($admissionYear, mt_rand(1, 12), mt_rand(1, 28))->min(now()),
                    'academic_year_id' => $activeYear->id,
                    'class_id' => $section->class_id,
                    'section_id' => $section->id,
                    'roll' => $r,
                    'previous_school' => mt_rand(0, 4) === 1 ? 'Dhanmondi Model School' : null,
                    'status' => 'active',
                ]);

                StudentStatusHistory::create([
                    'student_id' => $student->id,
                    'status' => 'admitted',
                    'academic_year_id' => AcademicYear::where('name', $admissionYear.' – '.($admissionYear + 1))->value('id') ?: $prevYear->id,
                    'class_id' => $student->class_id,
                    'section_id' => $student->section_id,
                    'roll' => $r,
                    'note' => 'Initial admission',
                    'changed_by' => 1,
                ]);

                StudentStatusHistory::create([
                    'student_id' => $student->id,
                    'status' => 'active',
                    'academic_year_id' => $activeYear->id,
                    'class_id' => $student->class_id,
                    'section_id' => $student->section_id,
                    'roll' => $r,
                    'note' => 'Enrolled for current session',
                    'changed_by' => 1,
                ]);

                $student->activities()->create([
                    'type' => 'admission',
                    'title' => 'Student admitted',
                    'description' => 'Admitted to '.$student->full_class_name.' (Roll '.$r.')',
                    'user_id' => 1,
                ]);

                // Journey: if class index >= 2, previous-year promotion; if >= 5 add another older step
                if ($classIdx >= 2) {
                    $this->addJourneyStep($student, $classIdx - 1, $prevYear, 2025);
                }
                if ($classIdx >= 4) {
                    $this->addJourneyStep($student, $classIdx - 2, $olderYear, 2024);
                }

                $students->push($student);
                $seq++;
            }
        }

        // Attendance for ~last 40 days
        $lowAttendance = $students->take(9)->each(fn ($s) => $s->setAttribute('__low', true));
        $lowIds = $lowAttendance->pluck('id')->all();
        $start = now()->subDays(40);
        $today = now();

        for ($day = $start->copy(); $day->lte($today); $day->addDay()) {
            if ($day->isWeekend()) {
                continue;
            }
            $date = $day->toDateString();
            $rows = [];
            foreach ($students as $student) {
                $isLow = in_array($student->id, $lowIds, true);
                $roll = $student->roll;
                $rand = mt_rand(1, 100);
                if ($isLow && in_array($roll % 5, [0, 1, 2], true)) {
                    $status = mt_rand(1, 10) <= 7 ? 'absent' : 'late';
                } else {
                    $status = $rand <= 82 ? 'present' : ($rand <= 90 ? 'late' : ($rand <= 96 ? 'leave' : 'absent'));
                }
                $rows[] = [
                    'student_id' => $student->id,
                    'academic_year_id' => $activeYear->id,
                    'class_id' => $student->class_id,
                    'section_id' => $student->section_id,
                    'date' => $date,
                    'status' => $status,
                    'remarks' => null,
                    'marked_by' => 1,
                    'created_at' => now(), 'updated_at' => now(),
                ];
            }
            Attendance::insert($rows);
        }

        return $students;
    }

    protected function addJourneyStep(Student $student, int $fromClassIdx, AcademicYear $year, int $yearNo): void
    {
        $classNames = ['', 'Class One', 'Class Two', 'Class Three', 'Class Four', 'Class Five', 'Class Six', 'Class Seven', 'Class Eight'];
        if (! isset($classNames[$fromClassIdx])) {
            return;
        }
        $from = SchoolClass::where('name', $classNames[$fromClassIdx])->first();
        if (! $from) {
            return;
        }
        $fromSection = $from->sections()->first();

        Promotion::firstOrCreate(
            ['student_id' => $student->id, 'from_class_id' => $from->id, 'to_class_id' => $student->class_id],
            [
                'academic_year_id' => $year->id,
                'from_section_id' => $fromSection?->id,
                'to_section_id' => $student->section_id,
                'note' => 'Passed the annual examination',
                'promoted_by' => 1,
                'created_at' => Carbon::create($yearNo, 12, mt_rand(10, 28)),
            ]
        );

        $student->statusHistories()->create([
            'status' => 'promoted',
            'academic_year_id' => $year->id,
            'class_id' => $student->class_id,
            'section_id' => $student->section_id,
            'roll' => $student->roll,
            'note' => 'Promoted from '.$from->name,
            'changed_by' => 1,
            'created_at' => Carbon::create($yearNo, 12, mt_rand(10, 28)),
        ]);
    }

    protected function seedFees($students, array $years): void
    {
        $year2026 = $years['2026 – 2027'];
        $seq = 1;
        $paymentHistory = [];

        foreach ($students as $student) {
            $amount = [18000, 20000, 22000, 24000][mt_rand(0, 3)];
            $inv = FeeInvoice::create([
                'invoice_no' => 'INV-2026-'.str_pad((string) $seq, 4, '0', STR_PAD_LEFT),
                'student_id' => $student->id,
                'academic_year_id' => $year2026->id,
                'title' => 'Annual Tuition Fee 2026',
                'amount' => $amount,
                'due_date' => Carbon::create(2026, mt_rand(2, 6), mt_rand(1, 28)),
                'note' => null,
                'created_by' => 1,
            ]);
            $seq++;

            $kind = $student->roll % 10;
            if ($kind <= 5) {          // fully paid
                $paid = $amount;
            } elseif ($kind <= 8) {     // partial
                $paid = round($amount * [0.4, 0.6, 0.75][$kind % 3]);
            } else {                    // unpaid
                $paid = 0;
            }

            if ($paid > 0) {
                $paidOn = Carbon::create(2026, mt_rand(1, 8), mt_rand(1, 28))->min(now());
                FeePayment::create([
                    'invoice_id' => $inv->id,
                    'amount' => $paid,
                    'method' => ['cash', 'bank', 'mobile'][mt_rand(0, 2)],
                    'paid_on' => $paidOn,
                    'reference' => 'REF'.mt_rand(1000, 9999),
                    'received_by' => 1,
                    'created_at' => $paidOn->copy()->setTime(10, 0),
                ]);
                $inv->refreshStatus();

                // scatter small monthly payments across the last 12 months for chart data
                if ($kind <= 3) {
                    foreach (range(0, 11) as $m) {
                        $d = now()->subMonths($m)->startOfMonth()->addDays(mt_rand(5, 22));
                        $paymentHistory[] = ['m' => $d->format('Y-m'), 'a' => mt_rand(60000, 160000)];
                    }
                }
            }
        }

        // historical payment points for the monthly collection chart
        $buckets = [];
        foreach ($paymentHistory as $p) {
            $buckets[$p['m']] = ($buckets[$p['m']] ?? 0) + $p['a'];
        }
        foreach ($buckets as $m => $amount) {
            $fakeInvoice = FeeInvoice::where('id', $seq % max(1, FeeInvoice::count()) + 1)->first() ?: FeeInvoice::first();
            if ($fakeInvoice) {
                FeePayment::create([
                    'invoice_id' => $fakeInvoice->id,
                    'amount' => $amount,
                    'method' => 'cash',
                    'paid_on' => Carbon::createFromFormat('Y-m', $m)->addDays(mt_rand(1, 20))->min(now()),
                    'reference' => null,
                    'received_by' => 1,
                ]);
            }
            $seq++;
        }
    }

    protected function seedExams($students): void
    {
        $classes = SchoolClass::with('subjects')->orderBy('id')->get();
        $year = AcademicYear::where('is_active', true)->first();

        $firstTerm = Exam::create([
            'name' => 'First Term Examination 2026',
            'academic_year_id' => $year->id,
            'class_id' => null,
            'starts_on' => '2026-03-01',
            'ends_on' => '2026-03-20',
            'status' => 'completed',
            'description' => 'First terminal exam of the session',
            'created_by' => 1,
        ]);

        // Marks for classes 1-3 in core subjects
        $targets = $classes->take(3);
        foreach ($students as $student) {
            if (! $targets->contains('id', $student->class_id)) {
                continue;
            }
            $class = $targets->firstWhere('id', $student->class_id);
            $core = $class->subjects->whereIn('name', ['English', 'Mathematics', 'General Science']);
            foreach ($core as $subject) {
                $pct = mt_rand(35, 99);
                $obtained = (int) round($subject->full_marks * $pct / 100);
                Mark::updateOrCreate(
                    ['exam_id' => $firstTerm->id, 'student_id' => $student->id, 'subject_id' => $subject->id],
                    [
                        'obtained_marks' => $obtained,
                        'theory_marks' => $obtained,
                        'practical_marks' => 0,
                        'grade' => Grade::letter($pct),
                        'entered_by' => 1,
                        'created_at' => now()->subMonths(4),
                    ]
                );
            }
        }

        Exam::create([
            'name' => 'Second Term Examination 2026',
            'academic_year_id' => $year->id,
            'class_id' => null,
            'starts_on' => now()->addDays(12)->toDateString(),
            'ends_on' => now()->addDays(26)->toDateString(),
            'status' => 'upcoming',
            'description' => 'Second terminal exam of the session',
            'created_by' => 1,
        ]);

        Exam::create([
            'name' => 'Half Yearly Examination 2026',
            'academic_year_id' => $year->id,
            'class_id' => null,
            'starts_on' => now()->subMonths(2)->toDateString(),
            'ends_on' => now()->subMonths(2)->addDays(15)->toDateString(),
            'status' => 'completed',
            'description' => 'Mid-session assessment',
            'created_by' => 1,
        ]);
    }

    protected function seedNoticesEvents(): void
    {
        $notices = [
            ['Notice: Annual Sports Day 2026', 'The Annual Sports Day will be held on the school playground. All students are requested to assemble in their class lines by 8:30 AM. Parents are cordially invited.', 'all'],
            ['Half Yearly Examination Routine Published', 'The examination routine for the Half Yearly Examination is now available from the school office. Students must bring their admit cards on exam days.', 'students'],
            ['Parent-Teacher Meeting', 'A parent-teacher meeting is scheduled for next Saturday in the school auditorium. Guardians of all students are requested to attend and collect the progress reports.', 'parents'],
            ['Science Fair Winners Announced', 'Congratulations to all participants of the Science Fair! Winners were awarded by the Principal during assembly.', 'students'],
        ];
        foreach ($notices as [$t, $b, $a]) {
            Notice::create([
                'title' => $t, 'body' => $b, 'audience' => $a,
                'publish_date' => now()->subDays(mt_rand(0, 20))->toDateString(),
                'is_published' => true,
                'created_by' => 1,
            ]);
        }

        $events = [
            ['Annual Science Fair', 'Class-wise science project exhibition across the playground.', now()->addDays(5)->toDateString(), '09:00', 'School Playground'],
            ['Inter-School Quiz Competition', 'Selected students represent the school in the district quiz.', now()->addDays(18)->toDateString(), '10:00', 'Town Hall Auditorium'],
            ['Cultural Program & Prize Day', 'Annual cultural night, prize giving and parents program.', now()->addDays(40)->toDateString(), '17:00', 'School Auditorium'],
            ['Book Fair', 'A week-long book fair in the school library premises.', now()->subDays(10)->toDateString(), null, 'School Library'],
        ];
        foreach ($events as [$t, $d, $date, $time, $loc]) {
            Event::create([
                'title' => $t, 'description' => $d, 'event_date' => $date,
                'start_time' => $time, 'location' => $loc, 'is_published' => true, 'created_by' => 1,
            ]);
        }
    }

    protected function seedLibrary($students): void
    {
        $catalog = [
            ['The Adventures of Sherlock Holmes', 'Arthur Conan Doyle', '9781508475972', 'Fiction', 'A-1'],
            ['A Brief History of Time', 'Stephen Hawking', '9780553380163', 'Science', 'B-2'],
            ['Fundamentals of Mathematics', 'S. K. Mapa', '9788126910148', 'Textbook', 'C-1'],
            ['English Grammar in Use', 'Raymond Murphy', '9781108457651', 'Textbook', 'C-2'],
            ['The Alchemist', 'Paulo Coelho', '9780062315007', 'Fiction', 'A-3'],
            ['Bangladesh: History & Culture', 'S. A. Karim', '9789843315340', 'History', 'D-1'],
            ['Encyclopedia of Science', 'DK Publishing', '9781465414355', 'Encyclopedia', 'D-3'],
            ['Computer Science Illuminated', 'Nell Dale', '9781284155617', 'Technology', 'E-2'],
            ['Stories for Children', 'Enid Blyton', '9781405278173', 'Children', 'F-1'],
            ['World Atlas', 'National Geographic', '9781426372285', 'Atlas', 'D-2'],
            ['The Prophet', 'Kahlil Gibran', '9780394404288', 'Fiction', 'A-4'],
            ['Chemistry Made Simple', 'John T. Moore', '9780767917021', 'Textbook', 'C-3'],
        ];

        $books = [];
        foreach ($catalog as $i => [$title, $author, $isbn, $cat, $loc]) {
            $books[] = \App\Models\Book::create([
                'title' => $title,
                'author' => $author,
                'isbn' => $isbn,
                'category' => $cat,
                'location' => $loc,
                'quantity' => [1, 2, 3][$i % 3],
                'available' => [1, 2, 3][$i % 3],
            ]);
        }

        $sample = $students->take(60)->values();
        $issued = 0;
        foreach (range(1, 14) as $i) {
            $book = $books[($i * 3) % count($books)];
            $student = $sample->get(($i * 7) % $sample->count());
            if (! $book || ! $student) {
                continue;
            }
            $issueDate = today()->subDays(10 + $i * 2);
            $overdue = $i % 3 === 0 || $i === 11 || $i === 13;
            $dueDate = $overdue ? $issueDate->copy()->addDays(10) : $issueDate->copy()->addDays(14 + $i);
            $returned = ! $overdue && $i % 4 === 0;
            $returnDate = $returned ? $dueDate->copy()->addDays(mt_rand(-2, 3)) : null;

            if ($book->available > 0 && $book->issues()->whereNull('return_date')->count() < $book->quantity) {
                \App\Models\BookIssue::create([
                    'book_id' => $book->id,
                    'student_id' => $student->id,
                    'issue_date' => $issueDate->toDateString(),
                    'due_date' => $dueDate->toDateString(),
                    'return_date' => $returnDate?->toDateString(),
                    'issued_by' => 1,
                ]);
                if (! $returned) {
                    $book->decrement('available');
                }
                $issued++;
            }
        }

        $this->command?->info('  · '.count($books).' book titles, '.$issued.' lending records seeded');
    }

    protected function seedNotifications(): void
    {
        $rows = [
            ['success', 'Welcome to SHAFIESTA', 'Your school management system is ready. Configure branding in Settings.', route('settings.index'), now()->subDays(2)],
            ['danger', 'Attendance alerts active', 'Several students are below the 75% attendance threshold — review them in Analytics.', route('attendance.analytics'), now()->subDay()],
            ['warning', 'Fee collection reminder', 'Invoices with pending balance need attention before the term ends.', route('finance.invoices'), now()->subHours(5)],
            ['info', 'Second Term Examination approaching', 'The exam begins in 12 days. Schedule subjects and prepare mark sheets.', route('exams.index'), now()->subHours(2)],
            ['success', 'Student promotion window open', 'End-of-session promotions can now be processed for the active classes.', route('students.promote'), now()->subHour()],
            ['danger', 'Overdue library books', 'Several borrowed books are past their due date — collect returns on the Issue & Returns screen.', route('library.issues', ['scope' => 'overdue']), now()->subMinutes(30)],
        ];

        foreach ($rows as [$type, $title, $body, $url, $time]) {
            \App\Models\Notification::create([
                'type' => $type, 'title' => $title, 'body' => $body,
                'url' => $url, 'user_id' => 1, 'read_at' => null, 'created_at' => $time,
            ]);
        }

        // ── Grading Rule ────────────────────────────────────────────
        $rule = \App\Models\GradingRule::create(['name' => 'Bangladesh Standard Grading', 'is_default' => true]);
        $rule->items()->createMany([
            ['grade_letter' => 'A+', 'min_pct' => 80, 'max_pct' => 100, 'grade_point' => 5.0, 'description' => 'Outstanding', 'sort_order' => 0],
            ['grade_letter' => 'A',  'min_pct' => 70, 'max_pct' => 79.99, 'grade_point' => 4.0, 'description' => 'Excellent', 'sort_order' => 1],
            ['grade_letter' => 'A-', 'min_pct' => 60, 'max_pct' => 69.99, 'grade_point' => 3.5, 'description' => 'Very Good', 'sort_order' => 2],
            ['grade_letter' => 'B',  'min_pct' => 50, 'max_pct' => 59.99, 'grade_point' => 3.0, 'description' => 'Good', 'sort_order' => 3],
            ['grade_letter' => 'C',  'min_pct' => 40, 'max_pct' => 49.99, 'grade_point' => 2.0, 'description' => 'Above Average', 'sort_order' => 4],
            ['grade_letter' => 'D',  'min_pct' => 33, 'max_pct' => 39.99, 'grade_point' => 1.0, 'description' => 'Pass', 'sort_order' => 5],
            ['grade_letter' => 'F',  'min_pct' => 0,  'max_pct' => 32.99, 'grade_point' => 0.0, 'description' => 'Fail', 'sort_order' => 6],
        ]);

        // ── Routines ─────────────────────────────────────────────────
        $ay = \App\Models\AcademicYear::first();
        $cls = \App\Models\SchoolClass::first();
        $sec = \App\Models\Section::where('class_id', $cls->id)->first();
        $subjects = \App\Models\Subject::where('class_id', $cls->id)->take(5)->get();
        $teacher = \App\Models\Teacher::first();
        $times = [['08:00','08:40'],['08:45','09:25'],['09:30','10:10'],['10:30','11:10'],['11:15','11:55']];
        $rooms = ['Room 101','Room 102','Room 103','Lab 1','Room 104'];
        $days = ['Sunday','Monday','Tuesday','Wednesday','Thursday'];
        foreach ($days as $di => $day) {
            foreach ($times as $ti => [$start, $end]) {
                if (!isset($subjects[$ti])) continue;
                \App\Models\Routine::create([
                    'academic_year_id' => $ay->id,
                    'class_id' => $cls->id,
                    'section_id' => $sec->id,
                    'day' => $day,
                    'start_time' => $start,
                    'end_time' => $end,
                    'subject_id' => $subjects[$ti]->id,
                    'teacher_id' => $teacher->id,
                    'room' => $rooms[$ti],
                ]);
            }
        }

        // ── Exam Subjects ────────────────────────────────────────────
        $exam = \App\Models\Exam::first();
        if ($exam) {
            foreach ($subjects as $subj) {
                \App\Models\ExamSubject::create([
                    'exam_id' => $exam->id,
                    'subject_id' => $subj->id,
                    'exam_date' => $exam->starts_on->addDays(rand(0, 10)),
                    'full_marks' => $subj->full_marks ?: 100,
                    'pass_marks' => $subj->pass_marks ?: 33,
                    'theory_marks' => $subj->theory_marks ?: 70,
                    'mcq_marks' => 15,
                    'practical_marks' => $subj->practical_marks ?: 15,
                ]);
            }
        }
    }
}
