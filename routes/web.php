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
use App\Http\Controllers\ReportController;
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
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

// Language preference (English / Bangla) — stored in a long-lived cookie
Route::get('/locale/{lang}', [LocaleController::class, 'switch'])->name('locale.switch');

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

    // JSON lookups used by dependent dropdowns
    Route::get('/api/sections-of-class/{schoolClass}', [SectionController::class, 'sectionsOfClass'])
        ->name('api.sections-of-class');
    Route::get('/api/subjects-of-class/{schoolClass}', [SubjectController::class, 'subjectsOfClass'])
        ->name('api.subjects-of-class');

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
});

require __DIR__.'/auth.php';
