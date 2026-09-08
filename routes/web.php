<?php

use App\Http\Controllers\AcademicYearController;
use App\Http\Controllers\AttendanceAnalyticsController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\ClassController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\FeeController;
use App\Http\Controllers\LibraryController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\NoticeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PromotionController;
use App\Http\Controllers\AnalyticsEngineController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\FeeStructureController;
use App\Http\Controllers\GlobalSearchController;
use App\Http\Controllers\GradingRuleController;
use App\Http\Controllers\ReportsCenterController;
use App\Http\Controllers\ResultController;
use App\Http\Controllers\RoutineController;
use App\Http\Controllers\SalaryController;
use App\Http\Controllers\TransportController;
use App\Http\Controllers\SectionController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\TeacherController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Website Routes (no auth required)
|--------------------------------------------------------------------------
*/
Route::get('/', [\App\Http\Controllers\Public\HomeController::class, 'index'])->name('public.home');
Route::get('/about', [\App\Http\Controllers\Public\AboutController::class, 'index'])->name('public.about');
Route::get('/our-teachers', [\App\Http\Controllers\Public\TeachersPublicController::class, 'index'])->name('public.teachers');
Route::get('/our-teachers/{teacher}', [\App\Http\Controllers\Public\TeachersPublicController::class, 'show'])->name('public.teacher.show');
Route::get('/school-news', [\App\Http\Controllers\Public\NewsPublicController::class, 'index'])->name('public.news');
Route::get('/school-news/{news}', [\App\Http\Controllers\Public\NewsPublicController::class, 'show'])->name('public.news.show');
Route::get('/school-events', [\App\Http\Controllers\Public\EventsPublicController::class, 'index'])->name('public.events');
Route::get('/gallery', [\App\Http\Controllers\Public\GalleryPublicController::class, 'index'])->name('public.gallery');
Route::get('/achievements', [\App\Http\Controllers\Public\AchievementsPublicController::class, 'index'])->name('public.achievements');
Route::get('/facilities', [\App\Http\Controllers\Public\FacilitiesPublicController::class, 'index'])->name('public.facilities');
Route::get('/videos', [\App\Http\Controllers\Public\VideosPublicController::class, 'index'])->name('public.videos');
Route::get('/school-notices', [\App\Http\Controllers\Public\NoticesPublicController::class, 'index'])->name('public.notices');
Route::get('/downloads', [\App\Http\Controllers\Public\DownloadsPublicController::class, 'index'])->name('public.downloads');
Route::get('/downloads/{download}/file', [\App\Http\Controllers\Public\DownloadsPublicController::class, 'download'])->name('public.downloads.file');
Route::get('/admission', [\App\Http\Controllers\Public\AdmissionPublicController::class, 'index'])->name('public.admission');
Route::post('/admission', [\App\Http\Controllers\Public\AdmissionPublicController::class, 'store'])->name('public.admission.store');
Route::get('/contact', [\App\Http\Controllers\Public\ContactPublicController::class, 'index'])->name('public.contact');
Route::post('/contact', [\App\Http\Controllers\Public\ContactPublicController::class, 'store'])->name('public.contact.store');

// Language preference
Route::get('/locale/{lang}', [LocaleController::class, 'switch'])->name('locale.switch');

/*
|--------------------------------------------------------------------------
| Admin Routes (auth required)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // In-app notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.read-all');

    // Settings
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::post('/settings/school', [SettingsController::class, 'updateSchool'])->name('settings.update');
    Route::post('/settings/branding', [SettingsController::class, 'updateBranding'])->name('settings.branding');
    Route::post('/settings/academic', [SettingsController::class, 'updateAcademic'])->name('settings.academic');
    Route::post('/settings/invoice', [SettingsController::class, 'updateInvoice'])->name('settings.invoice');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/photo', [ProfileController::class, 'updatePhoto'])->name('profile.photo');

    // ---------- Academics ----------
    Route::resource('academic-years', AcademicYearController::class)->except('show');
    Route::resource('classes', ClassController::class)->except('show')->parameters(['classes' => 'schoolClass']);
    Route::resource('sections', SectionController::class)->except('show');
    Route::resource('subjects', SubjectController::class)->except('show');

    // JSON lookups
    Route::get('/api/sections-of-class/{schoolClass}', [SectionController::class, 'sectionsOfClass'])->name('api.sections-of-class');
    Route::get('/api/subjects-of-class/{schoolClass}', [SubjectController::class, 'subjectsOfClass'])->name('api.subjects-of-class');

    // ---------- Teachers & Staff ----------
    Route::resource('teachers', TeacherController::class);
    Route::post('/teachers/{teacher}/documents', [TeacherController::class, 'storeDocument'])->name('teachers.documents.store');
    Route::delete('/teachers/{teacher}/documents/{document}', [TeacherController::class, 'destroyDocument'])->name('teachers.documents.destroy');

    Route::resource('staff', StaffController::class);
    Route::post('/staff/{staff}/documents', [StaffController::class, 'storeDocument'])->name('staff.documents.store');
    Route::delete('/staff/{staff}/documents/{document}', [StaffController::class, 'destroyDocument'])->name('staff.documents.destroy');

    // Shared document download
    Route::get('/documents/{document}/download', [DocumentController::class, 'download'])->name('documents.download');

    // ---------- Students ----------
    Route::get('/students/export', [StudentController::class, 'export'])->name('students.export');
    Route::get('/students/trash', [StudentController::class, 'trash'])->name('students.trash');
    Route::post('/students/{student}/restore', [StudentController::class, 'restore'])->name('students.restore');
    Route::delete('/students/{student}/force-delete', [StudentController::class, 'forceDestroy'])->name('students.force-delete');
    Route::post('/students/{student}/documents', [StudentController::class, 'storeDocument'])->name('students.documents.store');
    Route::delete('/students/{student}/documents/{document}', [StudentController::class, 'destroyDocument'])->name('students.documents.destroy');
    Route::post('/students/{student}/status', [StudentController::class, 'updateStatus'])->name('students.status');
    Route::get('/students/{student}/id-card', [StudentController::class, 'idCard'])->name('students.id-card');
    Route::get('/students/{student}/id-card-pdf', [StudentController::class, 'idCardPdf'])->name('students.id-card.pdf');
    Route::get('/students/promote', [PromotionController::class, 'create'])->name('students.promote');
    Route::post('/students/promote', [PromotionController::class, 'store'])->name('students.promote.store');
    Route::post('/students/{student}/achievements', [StudentController::class, 'storeAchievement'])->name('students.achievements.store');
    Route::delete('/students/{student}/achievements/{achievement}', [StudentController::class, 'destroyAchievement'])->name('students.achievements.destroy');
    Route::post('/students/{student}/certificates', [StudentController::class, 'storeCertificate'])->name('students.certificates.store');
    Route::delete('/students/{student}/certificates/{certificate}', [StudentController::class, 'destroyCertificate'])->name('students.certificates.destroy');
    Route::resource('students', StudentController::class);

    // ---------- Attendance ----------
    Route::get('/attendance/mark', [AttendanceController::class, 'mark'])->name('attendance.mark');
    Route::post('/attendance/mark', [AttendanceController::class, 'store'])->name('attendance.store');
    Route::get('/attendance/history', [AttendanceController::class, 'history'])->name('attendance.history');
    Route::delete('/attendance/{date}', [AttendanceController::class, 'destroy'])->name('attendance.destroy');
    Route::get('/attendance/analytics', [AttendanceAnalyticsController::class, 'index'])->name('attendance.analytics');
    Route::get('/attendance/reports', [AttendanceController::class, 'reportsIndex'])->name('attendance.reports');
    Route::get('/attendance/reports/daily', [AttendanceController::class, 'reportDaily'])->name('attendance.reports.daily');
    Route::get('/attendance/reports/class', [AttendanceController::class, 'reportClass'])->name('attendance.reports.class');
    Route::get('/attendance/reports/student', [AttendanceController::class, 'reportStudent'])->name('attendance.reports.student');
    Route::get('/attendance/reports/monthly', [AttendanceController::class, 'reportMonthly'])->name('attendance.reports.monthly');

    // ---------- Examination ----------
    Route::get('/exams/entry', [ExamController::class, 'entry'])->name('exams.entry');
    Route::resource('exams', ExamController::class)->except('show');
    Route::get('/exams/{exam}/marks', [ExamController::class, 'marksForm'])->name('exams.marks-form');
    Route::post('/exams/{exam}/marks', [ExamController::class, 'marksSave'])->name('exams.marks-save');
    Route::get('/exams/{exam}/result-sheet', [ExamController::class, 'resultSheet'])->name('exams.result-sheet');

    // ---------- Finance ----------
    Route::get('/finance/invoices', [FeeController::class, 'invoices'])->name('finance.invoices');
    Route::get('/finance/invoices/create', [FeeController::class, 'createInvoice'])->name('finance.invoices.create');
    Route::post('/finance/invoices', [FeeController::class, 'storeInvoice'])->name('finance.invoices.store');
    Route::get('/finance/generate', [FeeController::class, 'generate'])->name('finance.generate');
    Route::post('/finance/generate', [FeeController::class, 'generateStore'])->name('finance.generate.store');
    Route::post('/finance/invoices/{invoice}/pay', [FeeController::class, 'recordPayment'])->name('finance.invoices.pay');
    Route::get('/finance/invoices/{invoice}/print', [FeeController::class, 'printInvoice'])->name('finance.invoices.print');
    Route::get('/finance/invoices/{invoice}/pdf', [FeeController::class, 'invoicePdf'])->name('finance.invoices.pdf');
    Route::delete('/finance/invoices/{invoice}', [FeeController::class, 'destroyInvoice'])->name('finance.invoices.destroy');

    // ---------- Operations ----------
    Route::resource('notices', NoticeController::class)->except('show');
    Route::resource('events', EventController::class)->except('show');

    // ---------- Library ----------
    Route::get('/library', [LibraryController::class, 'index'])->name('library.index');
    Route::get('/library/create', [LibraryController::class, 'create'])->name('library.create');
    Route::post('/library', [LibraryController::class, 'store'])->name('library.store');
    Route::get('/library/{book}/edit', [LibraryController::class, 'edit'])->name('library.edit');
    Route::put('/library/{book}', [LibraryController::class, 'update'])->name('library.update');
    Route::delete('/library/{book}', [LibraryController::class, 'destroy'])->name('library.destroy');
    Route::get('/library/issues', [LibraryController::class, 'issues'])->name('library.issues');
    Route::post('/library/issue', [LibraryController::class, 'issue'])->name('library.issue');
    Route::post('/library/issues/{issue}/return', [LibraryController::class, 'returnBook'])->name('library.return');

    // ---------- Routines ----------
    Route::get('/routines', [RoutineController::class, 'index'])->name('routines.index');
    Route::get('/routines/create', [RoutineController::class, 'create'])->name('routines.create');
    Route::post('/routines', [RoutineController::class, 'store'])->name('routines.store');
    Route::get('/routines/{routine}/edit', [RoutineController::class, 'edit'])->name('routines.edit');
    Route::put('/routines/{routine}', [RoutineController::class, 'update'])->name('routines.update');
    Route::delete('/routines/{routine}', [RoutineController::class, 'destroy'])->name('routines.destroy');
    Route::post('/routines/{routine}/duplicate', [RoutineController::class, 'duplicate'])->name('routines.duplicate');
    Route::get('/routines/print', [RoutineController::class, 'print'])->name('routines.print');

    // ---------- Results & Analytics ----------
    Route::get('/results/analytics', [ResultController::class, 'analytics'])->name('results.analytics');
    Route::get('/results/student/{student}', [ResultController::class, 'studentResult'])->name('results.student');
    Route::get('/results/report-card/{student}', [ResultController::class, 'reportCard'])->name('results.report-card');
    Route::get('/results/batch-report-cards', [ResultController::class, 'batchReportCards'])->name('results.batch-report-cards');

    // ---------- Grading Rules ----------
    Route::get('/settings/grading', [GradingRuleController::class, 'index'])->name('grading-rules.index');
    Route::get('/settings/grading/create', [GradingRuleController::class, 'create'])->name('grading-rules.create');
    Route::post('/settings/grading', [GradingRuleController::class, 'store'])->name('grading-rules.store');
    Route::get('/settings/grading/{gradingRule}/edit', [GradingRuleController::class, 'edit'])->name('grading-rules.edit');
    Route::put('/settings/grading/{gradingRule}', [GradingRuleController::class, 'update'])->name('grading-rules.update');
    Route::delete('/settings/grading/{gradingRule}', [GradingRuleController::class, 'destroy'])->name('grading-rules.destroy');

    // ---------- Global Search ----------
    Route::get('/search', [GlobalSearchController::class, 'search'])->name('global-search');

    // ---------- Fee Management ----------
    Route::get('/finance/structures', [FeeStructureController::class, 'structures'])->name('finance.structures');
    Route::get('/finance/structures/create', [FeeStructureController::class, 'createStructure'])->name('finance.structures.create');
    Route::post('/finance/structures', [FeeStructureController::class, 'storeStructure'])->name('finance.structures.store');
    Route::get('/finance/structures/{structure}/edit', [FeeStructureController::class, 'editStructure'])->name('finance.structures.edit');
    Route::put('/finance/structures/{structure}', [FeeStructureController::class, 'updateStructure'])->name('finance.structures.update');
    Route::delete('/finance/structures/{structure}', [FeeStructureController::class, 'destroyStructure'])->name('finance.structures.destroy');
    Route::get('/finance/assign', [FeeStructureController::class, 'assign'])->name('finance.assign');
    Route::post('/finance/assign', [FeeStructureController::class, 'assignStore'])->name('finance.assign.store');
    Route::get('/finance/fee-invoices', [FeeStructureController::class, 'invoices'])->name('finance.invoices.fee');
    Route::post('/finance/fee-invoices/{assignment}/pay', [FeeStructureController::class, 'recordPayment'])->name('finance.invoices.pay');
    Route::get('/finance/fee-invoices/{assignment}/pdf', [FeeStructureController::class, 'invoicePdf'])->name('finance.invoices.pdf');
    Route::get('/finance/overdues', [FeeStructureController::class, 'overdues'])->name('finance.overdues');
    Route::get('/finance/dashboard', [ExpenseController::class, 'dashboard'])->name('finance.dashboard');

    // ---------- Expenses ----------
    Route::get('/expenses', [ExpenseController::class, 'index'])->name('expenses.index');
    Route::get('/expenses/create', [ExpenseController::class, 'create'])->name('expenses.create');
    Route::post('/expenses', [ExpenseController::class, 'store'])->name('expenses.store');
    Route::get('/expenses/{expense}/edit', [ExpenseController::class, 'edit'])->name('expenses.edit');
    Route::put('/expenses/{expense}', [ExpenseController::class, 'update'])->name('expenses.update');
    Route::delete('/expenses/{expense}', [ExpenseController::class, 'destroy'])->name('expenses.destroy');

    // ---------- Salaries ----------
    Route::get('/salaries', [SalaryController::class, 'index'])->name('salaries.index');
    Route::get('/salaries/create', [SalaryController::class, 'create'])->name('salaries.create');
    Route::post('/salaries', [SalaryController::class, 'store'])->name('salaries.store');
    Route::get('/salaries/{salary}/edit', [SalaryController::class, 'edit'])->name('salaries.edit');
    Route::put('/salaries/{salary}', [SalaryController::class, 'update'])->name('salaries.update');
    Route::delete('/salaries/{salary}', [SalaryController::class, 'destroy'])->name('salaries.destroy');
    Route::get('/salaries/{salary}/slip', [SalaryController::class, 'slip'])->name('salaries.slip');
    Route::get('/salaries/report', [SalaryController::class, 'report'])->name('salaries.report');

    // ---------- Transport ----------
    Route::get('/transport', [TransportController::class, 'index'])->name('transport.index');
    Route::get('/transport/create', [TransportController::class, 'create'])->name('transport.create');
    Route::post('/transport', [TransportController::class, 'store'])->name('transport.store');
    Route::get('/transport/{bus}/edit', [TransportController::class, 'edit'])->name('transport.edit');
    Route::put('/transport/{bus}', [TransportController::class, 'update'])->name('transport.update');
    Route::delete('/transport/{bus}', [TransportController::class, 'destroy'])->name('transport.destroy');
    Route::get('/transport/{bus}/assign', [TransportController::class, 'assign'])->name('transport.assign');
    Route::post('/transport/{bus}/assign', [TransportController::class, 'assignStore'])->name('transport.assign.store');
    Route::delete('/transport/{bus}/students/{student}', [TransportController::class, 'removeStudent'])->name('transport.remove-student');

    // ---------- Smart Analytics ----------
    Route::get('/analytics', [AnalyticsEngineController::class, 'index'])->name('analytics.index');

    // ---------- Reports Center ----------
    Route::get('/reports-center', [ReportsCenterController::class, 'index'])->name('reports.center');
    Route::get('/reports-center/generate', [ReportsCenterController::class, 'generate'])->name('reports.generate');
    Route::get('/reports-center/export-pdf', [ReportsCenterController::class, 'exportPdf'])->name('reports.export-pdf');

    // ---------- Monthly School Report ----------
    Route::get('/monthly-report', [\App\Http\Controllers\MonthlyReportController::class, 'index'])->name('reports.monthly');
    Route::get('/monthly-report/generate', [\App\Http\Controllers\MonthlyReportController::class, 'generate'])->name('reports.monthly.generate');
    Route::get('/monthly-report/pdf', [\App\Http\Controllers\MonthlyReportController::class, 'pdf'])->name('reports.monthly.pdf');

    // ---------- Smart Alert Center ----------
    Route::get('/alerts', [\App\Http\Controllers\AlertCenterController::class, 'index'])->name('alerts.center');
    Route::get('/alerts/stats', [\App\Http\Controllers\AlertCenterController::class, 'stats'])->name('alerts.stats');

    // ---------- Performance Intelligence ----------
    Route::get('/performance', [\App\Http\Controllers\PerformanceController::class, 'index'])->name('performance.index');

    // ---------- Import Center ----------
    Route::get('/import', [\App\Http\Controllers\ImportController::class, 'index'])->name('import.index');
    Route::post('/import/preview', [\App\Http\Controllers\ImportController::class, 'preview'])->name('import.preview');
    Route::post('/import/execute', [\App\Http\Controllers\ImportController::class, 'execute'])->name('import.execute');
    Route::get('/import/template/{type}', [\App\Http\Controllers\ImportController::class, 'template'])->name('import.template');

    // ---------- Data Quality ----------
    Route::get('/data-quality', [\App\Http\Controllers\DataQualityController::class, 'index'])->name('quality.index');

    // ---------- System Maintenance ----------
    Route::get('/system/maintenance', [\App\Http\Controllers\SystemController::class, 'maintenance'])->name('system.maintenance');
    Route::post('/system/backup/create', [\App\Http\Controllers\SystemController::class, 'createBackup'])->name('system.backup.create');
    Route::get('/system/backup/download/{filename}', [\App\Http\Controllers\SystemController::class, 'downloadBackup'])->name('system.backup.download');
    Route::delete('/system/backup/delete/{filename}', [\App\Http\Controllers\SystemController::class, 'deleteBackup'])->name('system.backup.delete');
    Route::post('/system/cache/clear', [\App\Http\Controllers\SystemController::class, 'clearCache'])->name('system.cache.clear');
    Route::post('/system/optimize', [\App\Http\Controllers\SystemController::class, 'optimize'])->name('system.optimize');

    // ---------- Bulk Operations Center ----------
    Route::get('/bulk', [\App\Http\Controllers\BulkController::class, 'index'])->name('bulk.index');
    Route::post('/bulk/import-students', [\App\Http\Controllers\BulkController::class, 'importStudents'])->name('bulk.import-students');
    Route::post('/bulk/fee-assign', [\App\Http\Controllers\BulkController::class, 'bulkFeeAssignment'])->name('bulk.fee-assign');
    Route::post('/bulk/attendance', [\App\Http\Controllers\BulkController::class, 'bulkAttendance'])->name('bulk.attendance');
    Route::patch('/bulk/status-update', [\App\Http\Controllers\BulkController::class, 'bulkStatusUpdate'])->name('bulk.status-update');
    Route::post('/bulk/import-marks', [\App\Http\Controllers\BulkController::class, 'importMarks'])->name('bulk.import-marks');
    Route::post('/bulk/id-cards', [\App\Http\Controllers\BulkController::class, 'bulkIdCards'])->name('bulk.id-cards');
    Route::get('/print-center', [\App\Http\Controllers\BulkController::class, 'printCenter'])->name('bulk.print-center');

    // ---------- School Calendar ----------
    Route::get('/calendar', [\App\Http\Controllers\CalendarController::class, 'index'])->name('calendar.index');

    // ---------- Document Generator ----------
    Route::get('/documents/student/{student}/id-card', [\App\Http\Controllers\DocumentGeneratorController::class, 'studentIdCard'])->name('documents.student-id-card');
    Route::get('/documents/student/{student}/id-card-pdf', [\App\Http\Controllers\DocumentGeneratorController::class, 'studentIdCardPdf'])->name('documents.student-id-card.pdf');
    Route::get('/documents/teacher/{teacher}/id-card', [\App\Http\Controllers\DocumentGeneratorController::class, 'teacherIdCard'])->name('documents.teacher-id-card');
    Route::get('/documents/teacher/{teacher}/id-card-pdf', [\App\Http\Controllers\DocumentGeneratorController::class, 'teacherIdCardPdf'])->name('documents.teacher-id-card.pdf');
    Route::get('/documents/staff/{staff}/id-card', [\App\Http\Controllers\DocumentGeneratorController::class, 'staffIdCard'])->name('documents.staff-id-card');
    Route::get('/documents/staff/{staff}/id-card-pdf', [\App\Http\Controllers\DocumentGeneratorController::class, 'staffIdCardPdf'])->name('documents.staff-id-card.pdf');

    Route::get('/documents/certificates', [\App\Http\Controllers\DocumentGeneratorController::class, 'index'])->name('documents.certificates');
    Route::get('/documents/certificates/create', [\App\Http\Controllers\DocumentGeneratorController::class, 'create'])->name('documents.certificate.create');
    Route::post('/documents/certificates', [\App\Http\Controllers\DocumentGeneratorController::class, 'store'])->name('documents.certificate.store');
    Route::get('/documents/certificates/{certificate}/preview', [\App\Http\Controllers\DocumentGeneratorController::class, 'preview'])->name('documents.certificate.preview');
    Route::get('/documents/certificates/{certificate}/pdf', [\App\Http\Controllers\DocumentGeneratorController::class, 'printPdf'])->name('documents.certificate.pdf');
    Route::delete('/documents/certificates/{certificate}', [\App\Http\Controllers\DocumentGeneratorController::class, 'destroy'])->name('documents.certificate.destroy');
    Route::post('/documents/certificates/bulk', [\App\Http\Controllers\DocumentGeneratorController::class, 'bulkCertificates'])->name('documents.certificates.bulk');
    Route::post('/documents/bulk-id-cards', [\App\Http\Controllers\DocumentGeneratorController::class, 'bulkStudentIdCards'])->name('documents.bulk-id-cards');

    // Entity lookup API
    Route::get('/api/entities/{type}', function (string $type) {
        $class = match($type) { 'student' => \App\Models\Student::class, 'teacher' => \App\Models\Teacher::class, 'staff' => \App\Models\Staff::class, default => null };
        if (!$class) return response()->json([]);
        $idField = match($type) { 'student' => 'student_id', 'teacher' => 'teacher_id', 'staff' => 'staff_id', default => 'id' };
        return response()->json($class::orderBy('name')->get()->map(fn($e) => ['id' => $e->id, 'name' => $e->name, 'id_field' => $e->$idField ?? $e->id]));
    })->name('api.entities');

    // ---------- Conflict Detection ----------
    Route::get('/conflicts', [\App\Http\Controllers\ConflictController::class, 'summary'])->name('conflicts.summary');
    Route::post('/conflicts/check-routine', [\App\Http\Controllers\ConflictController::class, 'checkRoutine'])->name('conflicts.check-routine');
    Route::post('/conflicts/check-exam', [\App\Http\Controllers\ConflictController::class, 'checkExam'])->name('conflicts.check-exam');

    // ---------- Class Health ----------
    Route::get('/health', [\App\Http\Controllers\ClassHealthController::class, 'index'])->name('health.index');
    Route::get('/health/class/{class}', [\App\Http\Controllers\ClassHealthController::class, 'show'])->name('health.show');

    // ---------- Advanced Student Search ----------
    Route::get('/search/students', [\App\Http\Controllers\AdvancedSearchController::class, 'index'])->name('search.index');
    Route::post('/search/save-filter', [\App\Http\Controllers\AdvancedSearchController::class, 'saveFilter'])->name('search.save-filter');
    Route::delete('/search/filter/{filter}', [\App\Http\Controllers\AdvancedSearchController::class, 'destroyFilter'])->name('search.destroy-filter');
    Route::get('/search/export', [\App\Http\Controllers\AdvancedSearchController::class, 'export'])->name('search.export');

    // ---------- Website Content Management (Admin CMS) ----------
    // News
    Route::get('/website/news', [\App\Http\Controllers\Website\NewsController::class, 'index'])->name('admin.news.index');
    Route::get('/website/news/create', [\App\Http\Controllers\Website\NewsController::class, 'create'])->name('admin.news.create');
    Route::post('/website/news', [\App\Http\Controllers\Website\NewsController::class, 'store'])->name('admin.news.store');
    Route::get('/website/news/{news}/edit', [\App\Http\Controllers\Website\NewsController::class, 'edit'])->name('admin.news.edit');
    Route::put('/website/news/{news}', [\App\Http\Controllers\Website\NewsController::class, 'update'])->name('admin.news.update');
    Route::delete('/website/news/{news}', [\App\Http\Controllers\Website\NewsController::class, 'destroy'])->name('admin.news.destroy');

    // Gallery
    Route::get('/website/gallery', [\App\Http\Controllers\Website\GalleryController::class, 'index'])->name('admin.gallery.index');
    Route::get('/website/gallery/create', [\App\Http\Controllers\Website\GalleryController::class, 'create'])->name('admin.gallery.create');
    Route::post('/website/gallery', [\App\Http\Controllers\Website\GalleryController::class, 'store'])->name('admin.gallery.store');
    Route::delete('/website/gallery/{image}', [\App\Http\Controllers\Website\GalleryController::class, 'destroy'])->name('admin.gallery.destroy');

    // Videos
    Route::get('/website/videos', [\App\Http\Controllers\Website\VideoController::class, 'index'])->name('admin.videos.index');
    Route::get('/website/videos/create', [\App\Http\Controllers\Website\VideoController::class, 'create'])->name('admin.videos.create');
    Route::post('/website/videos', [\App\Http\Controllers\Website\VideoController::class, 'store'])->name('admin.videos.store');
    Route::delete('/website/videos/{video}', [\App\Http\Controllers\Website\VideoController::class, 'destroy'])->name('admin.videos.destroy');

    // Facilities
    Route::get('/website/facilities', [\App\Http\Controllers\Website\FacilityController::class, 'index'])->name('admin.facilities.index');
    Route::get('/website/facilities/create', [\App\Http\Controllers\Website\FacilityController::class, 'create'])->name('admin.facilities.create');
    Route::post('/website/facilities', [\App\Http\Controllers\Website\FacilityController::class, 'store'])->name('admin.facilities.store');
    Route::get('/website/facilities/{facility}/edit', [\App\Http\Controllers\Website\FacilityController::class, 'edit'])->name('admin.facilities.edit');
    Route::put('/website/facilities/{facility}', [\App\Http\Controllers\Website\FacilityController::class, 'update'])->name('admin.facilities.update');
    Route::delete('/website/facilities/{facility}', [\App\Http\Controllers\Website\FacilityController::class, 'destroy'])->name('admin.facilities.destroy');

    // Downloads
    Route::get('/website/downloads', [\App\Http\Controllers\Website\DownloadController::class, 'index'])->name('admin.downloads.index');
    Route::get('/website/downloads/create', [\App\Http\Controllers\Website\DownloadController::class, 'create'])->name('admin.downloads.create');
    Route::post('/website/downloads', [\App\Http\Controllers\Website\DownloadController::class, 'store'])->name('admin.downloads.store');
    Route::delete('/website/downloads/{download}', [\App\Http\Controllers\Website\DownloadController::class, 'destroy'])->name('admin.downloads.destroy');

    // Admission Inquiries
    Route::get('/website/inquiries', [\App\Http\Controllers\Website\InquiryController::class, 'index'])->name('admin.inquiries.index');
    Route::get('/website/inquiries/{inquiry}', [\App\Http\Controllers\Website\InquiryController::class, 'show'])->name('admin.inquiries.show');
    Route::patch('/website/inquiries/{inquiry}/status', [\App\Http\Controllers\Website\InquiryController::class, 'updateStatus'])->name('admin.inquiries.update-status');
    Route::delete('/website/inquiries/{inquiry}', [\App\Http\Controllers\Website\InquiryController::class, 'destroy'])->name('admin.inquiries.destroy');

    // Contact Messages
    Route::get('/website/messages', [\App\Http\Controllers\Website\ContactMessageController::class, 'index'])->name('admin.messages.index');
    Route::get('/website/messages/{message}', [\App\Http\Controllers\Website\ContactMessageController::class, 'show'])->name('admin.messages.show');
    Route::patch('/website/messages/{message}/status', [\App\Http\Controllers\Website\ContactMessageController::class, 'updateStatus'])->name('admin.messages.update-status');
    Route::delete('/website/messages/{message}', [\App\Http\Controllers\Website\ContactMessageController::class, 'destroy'])->name('admin.messages.destroy');

    // Website Settings
    Route::get('/website/settings', [\App\Http\Controllers\Website\WebsiteSettingsController::class, 'index'])->name('admin.website-settings.index');
    Route::put('/website/settings', [\App\Http\Controllers\Website\WebsiteSettingsController::class, 'update'])->name('admin.website-settings.update');

    // Hero Sliders
    Route::get('/website/hero-sliders', [\App\Http\Controllers\Website\HeroSliderController::class, 'index'])->name('admin.hero-sliders.index');
    Route::get('/website/hero-sliders/create', [\App\Http\Controllers\Website\HeroSliderController::class, 'create'])->name('admin.hero-sliders.create');
    Route::post('/website/hero-sliders', [\App\Http\Controllers\Website\HeroSliderController::class, 'store'])->name('admin.hero-sliders.store');
    Route::get('/website/hero-sliders/{heroSlider}/edit', [\App\Http\Controllers\Website\HeroSliderController::class, 'edit'])->name('admin.hero-sliders.edit');
    Route::put('/website/hero-sliders/{heroSlider}', [\App\Http\Controllers\Website\HeroSliderController::class, 'update'])->name('admin.hero-sliders.update');
    Route::delete('/website/hero-sliders/{heroSlider}', [\App\Http\Controllers\Website\HeroSliderController::class, 'destroy'])->name('admin.hero-sliders.destroy');

    // School Statistics
    Route::get('/website/statistics', [\App\Http\Controllers\Website\SchoolStatisticController::class, 'index'])->name('admin.statistics.index');
    Route::get('/website/statistics/create', [\App\Http\Controllers\Website\SchoolStatisticController::class, 'create'])->name('admin.statistics.create');
    Route::post('/website/statistics', [\App\Http\Controllers\Website\SchoolStatisticController::class, 'store'])->name('admin.statistics.store');
    Route::get('/website/statistics/{statistic}/edit', [\App\Http\Controllers\Website\SchoolStatisticController::class, 'edit'])->name('admin.statistics.edit');
    Route::put('/website/statistics/{statistic}', [\App\Http\Controllers\Website\SchoolStatisticController::class, 'update'])->name('admin.statistics.update');
    Route::delete('/website/statistics/{statistic}', [\App\Http\Controllers\Website\SchoolStatisticController::class, 'destroy'])->name('admin.statistics.destroy');

    // Why Choose Us
    Route::get('/website/why-choose-us', [\App\Http\Controllers\Website\WhyChooseUsController::class, 'index'])->name('admin.why-choose-us.index');
    Route::get('/website/why-choose-us/create', [\App\Http\Controllers\Website\WhyChooseUsController::class, 'create'])->name('admin.why-choose-us.create');
    Route::post('/website/why-choose-us', [\App\Http\Controllers\Website\WhyChooseUsController::class, 'store'])->name('admin.why-choose-us.store');
    Route::get('/website/why-choose-us/{whyChooseUs}/edit', [\App\Http\Controllers\Website\WhyChooseUsController::class, 'edit'])->name('admin.why-choose-us.edit');
    Route::put('/website/why-choose-us/{whyChooseUs}', [\App\Http\Controllers\Website\WhyChooseUsController::class, 'update'])->name('admin.why-choose-us.update');
    Route::delete('/website/why-choose-us/{whyChooseUs}', [\App\Http\Controllers\Website\WhyChooseUsController::class, 'destroy'])->name('admin.why-choose-us.destroy');

    // Testimonials
    Route::get('/website/testimonials', [\App\Http\Controllers\Website\TestimonialController::class, 'index'])->name('admin.testimonials.index');
    Route::get('/website/testimonials/create', [\App\Http\Controllers\Website\TestimonialController::class, 'create'])->name('admin.testimonials.create');
    Route::post('/website/testimonials', [\App\Http\Controllers\Website\TestimonialController::class, 'store'])->name('admin.testimonials.store');
    Route::get('/website/testimonials/{testimonial}/edit', [\App\Http\Controllers\Website\TestimonialController::class, 'edit'])->name('admin.testimonials.edit');
    Route::put('/website/testimonials/{testimonial}', [\App\Http\Controllers\Website\TestimonialController::class, 'update'])->name('admin.testimonials.update');
    Route::delete('/website/testimonials/{testimonial}', [\App\Http\Controllers\Website\TestimonialController::class, 'destroy'])->name('admin.testimonials.destroy');
});

// Public QR verification (no auth)
Route::get('/verify/certificate/{number}', [\App\Http\Controllers\DocumentGeneratorController::class, 'verifyCertificate'])->name('verify.certificate');
Route::get('/verify/student/{studentId}', function (string $studentId) {
    $student = \App\Models\Student::where('student_id', $studentId)->first();
    return view('documents.verify-student', compact('student', 'studentId'));
})->name('verify.student');

require __DIR__.'/auth.php';
