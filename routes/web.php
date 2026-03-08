<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

// --- Controller Imports ---
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\StudentCategoryController;
use App\Http\Controllers\AcademicClassController;
use App\Http\Controllers\SectionController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\FeeCategoryController;
use App\Http\Controllers\FeeSetupController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\MarkController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\TeacherAssignmentController;

// --- Model Imports (for API closures) ---
use App\Models\AcademicClass;
use App\Models\Student;
use App\Models\FeeSetup;
use App\Models\Subject;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1. Publicly Accessible Route
use App\Http\Controllers\OnlineAdmissionController;

// Installer Routes (No auth required, only accessible if NOT installed)
Route::group(['prefix' => 'install', 'middleware' => ['web', 'installer']], function () {
    Route::get('/', [\App\Http\Controllers\InstallerController::class, 'welcome'])->name('installer.welcome');
    Route::get('/requirements', [\App\Http\Controllers\InstallerController::class, 'requirements'])->name('installer.requirements');
    Route::get('/permissions', [\App\Http\Controllers\InstallerController::class, 'permissions'])->name('installer.permissions');

    Route::get('/database', [\App\Http\Controllers\InstallerController::class, 'databaseForm'])->name('installer.database');
    Route::post('/database', [\App\Http\Controllers\InstallerController::class, 'databaseSave'])->name('installer.database.save');

    Route::get('/admin', [\App\Http\Controllers\InstallerController::class, 'adminForm'])->name('installer.admin');
    Route::post('/admin', [\App\Http\Controllers\InstallerController::class, 'adminSave'])->name('installer.admin.save');

    Route::get('/finish', [\App\Http\Controllers\InstallerController::class, 'finish'])->name('installer.finish');
});

// Main App Routes (Require Installation)
Route::middleware([\App\Http\Middleware\RedirectIfNotInstalled::class])->group(function () {

    // 1. Publicly Accessible Route
    Route::get('/', [App\Http\Controllers\PublicSiteController::class, 'home']);
    Route::get('/site/donation', [App\Http\Controllers\PublicSiteController::class, 'donation'])->name('public.donation');

    // Utility Route for Shared Hosting
    Route::get('/storage-link', [App\Http\Controllers\StorageLinkController::class, 'link']);

    // Admission Routes
    Route::get('/admission', [OnlineAdmissionController::class, 'publicForm'])->name('public.admission');
    Route::post('/admission', [OnlineAdmissionController::class, 'publicStore'])->name('public.admission.store');
    Route::get('/admission/track', [OnlineAdmissionController::class, 'trackForm'])->name('public.admission.track');
    Route::post('/admission/track', [OnlineAdmissionController::class, 'track'])->name('public.admission.track.submit');
    Route::get('/admission/admit-card/{tracking_no}', [OnlineAdmissionController::class, 'downloadAdmitCard'])->name('public.admission.admit_card');
    Route::get('/admission/download/{tracking_no}', [OnlineAdmissionController::class, 'downloadApplicationForm'])->name('public.admission.download');
    Route::get('/admission/success/{tracking_no}', [OnlineAdmissionController::class, 'success'])->name('public.admission.success');

    // Staff Recruitment (Public)
    Route::get('/career', [App\Http\Controllers\StaffRecruitmentController::class, 'publicForm'])->name('public.staff_recruitment.form');
    Route::post('/career', [App\Http\Controllers\StaffRecruitmentController::class, 'publicStore'])->name('public.staff_recruitment.store');
    Route::get('/career/track', [App\Http\Controllers\StaffRecruitmentController::class, 'trackForm'])->name('public.staff_recruitment.track'); // New
    Route::post('/career/track', [App\Http\Controllers\StaffRecruitmentController::class, 'track'])->name('public.staff_recruitment.track.search'); // New
    Route::get('/career/success/{tracking_no}', [App\Http\Controllers\StaffRecruitmentController::class, 'success'])->name('public.staff_application.success');


    // 2. Routes for ALL Authenticated Users
    Route::middleware(['auth', 'verified'])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Profile routes from Breeze
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
        Route::patch('/profile/banking', [App\Http\Controllers\ProfileBankController::class, 'update'])->name('profile.banking.update'); // New
    });


    // 3. Routes for Admins ONLY (Using Spatie's Role Middleware)
    Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

        // Student Management
        Route::resource('students', StudentController::class);
        Route::get('students/{student}/id-card', [StudentController::class, 'generateIdCard'])->name('students.id-card');
        Route::get('students/{student}/tc', [StudentController::class, 'generateTransferCertificate'])->name('students.tc');
        Route::get('students/{student}/admission-form', [StudentController::class, 'downloadAdmissionForm'])->name('students.download-form');


        // Academic Management
        Route::resource('classes', AcademicClassController::class);
        Route::resource('sections', SectionController::class);
        Route::resource('subjects', SubjectController::class);

        // Staff Management
        Route::resource('staff', StaffController::class);

        // Staff Recruitment (Admin)
        Route::get('/recruitment', [App\Http\Controllers\StaffRecruitmentController::class, 'index'])->name('recruitment.index');
        Route::get('/recruitment/create', [App\Http\Controllers\StaffRecruitmentController::class, 'create'])->name('recruitment.create');
        Route::post('/recruitment', [App\Http\Controllers\StaffRecruitmentController::class, 'store'])->name('recruitment.store');
        Route::get('/recruitment/{id}', [App\Http\Controllers\StaffRecruitmentController::class, 'show'])->name('recruitment.show');
        Route::put('/recruitment/{id}/status', [App\Http\Controllers\StaffRecruitmentController::class, 'updateStatus'])->name('recruitment.status.update');
        Route::post('/recruitment/{id}/approve', [App\Http\Controllers\StaffRecruitmentController::class, 'approve'])->name('recruitment.approve');
        Route::post('/recruitment/{id}/reject', [App\Http\Controllers\StaffRecruitmentController::class, 'reject'])->name('recruitment.reject');
        Route::get('/recruitment/{id}/pdf', [App\Http\Controllers\StaffRecruitmentController::class, 'downloadPdf'])->name('recruitment.pdf');
        Route::get('/recruitment/{id}/preview', [App\Http\Controllers\StaffRecruitmentController::class, 'preview'])->name('recruitment.preview');
        Route::delete('/recruitment/{id}', [App\Http\Controllers\StaffRecruitmentController::class, 'destroy'])->name('recruitment.destroy');

        // Staff Attendance
        Route::get('staff-attendance/report', [App\Http\Controllers\StaffAttendanceController::class, 'report'])->name('staff-attendance.report');
        Route::resource('staff-attendance', App\Http\Controllers\StaffAttendanceController::class);

        // Fee Management
        Route::resource('fee-categories', FeeCategoryController::class);
        Route::get('/fee-setup', [FeeSetupController::class, 'index'])->name('fee-setup.index');
        Route::post('/fee-setup', [FeeSetupController::class, 'store'])->name('fee-setup.store');
        Route::put('/fee-setup/{feeSetup}', [FeeSetupController::class, 'update'])->name('fee-setup.update');
        Route::delete('/fee-setup/{feeSetup}', [FeeSetupController::class, 'destroy'])->name('fee-setup.destroy');

        // Fee Collection & Invoicing
        Route::get('/fee-collection/create', [InvoiceController::class, 'create'])->name('fee-collection.create');
        Route::post('/fee-collection', [InvoiceController::class, 'store'])->name('fee-collection.store');
        Route::get('/invoices', [InvoiceController::class, 'index'])->name('invoices.index');
        Route::get('/invoices/{invoice}', [InvoiceController::class, 'show'])->name('invoices.show');
        Route::resource('student-categories', StudentCategoryController::class)->only(['index', 'store', 'destroy']);
        // Invoice Routes
        Route::get('/invoices/{id}/edit', [App\Http\Controllers\InvoiceController::class, 'edit'])->name('invoices.edit');
        Route::put('/invoices/{id}', [App\Http\Controllers\InvoiceController::class, 'update'])->name('invoices.update');
        Route::delete('/invoices/{id}', [App\Http\Controllers\InvoiceController::class, 'destroy'])->name('invoices.destroy');

        // Attendance Management
        Route::get('/attendance', [AttendanceController::class, 'create'])->name('attendance.create');
        Route::post('/attendance', [AttendanceController::class, 'store'])->name('attendance.store');
        Route::get('/attendance/report', [AttendanceController::class, 'index'])->name('attendance.report');



        // Exam & Result Management
        Route::resource('grades', GradeController::class);
        Route::resource('exams', ExamController::class);
        Route::get('/marks-entry', [MarkController::class, 'create'])->name('marks.create');
        Route::post('/marks-entry', [MarkController::class, 'store'])->name('marks.store');
        Route::get('/results', [MarkController::class, 'showResultSearchForm'])->name('results.search');
        Route::get('/results/marksheet', [MarkController::class, 'generateMarksheet'])->name('results.marksheet');

        // --- Role & Permission Management ---
        Route::resource('roles', RoleController::class);
        Route::get('/teacher-assignments', [TeacherAssignmentController::class, 'index'])->name('teacher-assignments.index');
        Route::post('/teacher-assignments', [TeacherAssignmentController::class, 'store'])->name('teacher-assignments.store');
        Route::delete('/teacher-assignments/{id}', [TeacherAssignmentController::class, 'destroy'])->name('teacher-assignments.destroy');

        // --- Admin Message Routes ---
        Route::get('/messages', [\App\Http\Controllers\AdminMessageController::class, 'index'])->name('messages.index');
        Route::get('/messages/{type}/{id}', [\App\Http\Controllers\AdminMessageController::class, 'show'])->name('messages.show');
        Route::post('/messages', [\App\Http\Controllers\AdminMessageController::class, 'store'])->name('messages.store');

        Route::get('/scholarship/apply', [App\Http\Controllers\ScholarshipApplicationController::class, 'create'])->name('guardian.scholarship.create');
        Route::post('/scholarship/apply', [App\Http\Controllers\ScholarshipApplicationController::class, 'store'])->name('guardian.scholarship.store');
        // --- Admin-Guardian Message Routes ---
        Route::get('/guardian-messages', [\App\Http\Controllers\AdminGuardianMessageController::class, 'index'])->name('guardian-messages.index');
        Route::get('/guardian-messages/{guardian_id}', [\App\Http\Controllers\AdminGuardianMessageController::class, 'show'])->name('guardian-messages.show');
        Route::post('/guardian-messages/{guardian_id}', [\App\Http\Controllers\AdminGuardianMessageController::class, 'store'])->name('guardian-messages.store');

        // --- Teacher Portal Routes ---
        Route::prefix('teacher')->name('teacher.')->group(function () {
            Route::get('/attendance', [\App\Http\Controllers\TeacherPortalController::class, 'myAttendance'])->name('attendance');
            Route::get('/salary', [\App\Http\Controllers\TeacherPortalController::class, 'mySalary'])->name('salary');
            Route::get('/notices', [\App\Http\Controllers\TeacherPortalController::class, 'notices'])->name('notices');
            Route::get('/profile', [\App\Http\Controllers\TeacherPortalController::class, 'profile'])->name('profile');

            // Messaging
            Route::get('/messages', [\App\Http\Controllers\TeacherPortalController::class, 'messages'])->name('messages');
            Route::post('/messages', [\App\Http\Controllers\TeacherPortalController::class, 'sendMessage'])->name('messages.send');

            // Discipline
            Route::get('/discipline', [\App\Http\Controllers\TeacherPortalController::class, 'discipline'])->name('discipline');
            Route::post('/discipline', [\App\Http\Controllers\TeacherPortalController::class, 'storeDiscipline'])->name('discipline.store');
            Route::get('/discipline/{id}/edit', [\App\Http\Controllers\TeacherPortalController::class, 'editDiscipline'])->name('discipline.edit');
            Route::put('/discipline/{id}', [\App\Http\Controllers\TeacherPortalController::class, 'updateDiscipline'])->name('discipline.update');
        });

        // Hifz Tracking Routes
        Route::get('/hifz-progress', [App\Http\Controllers\HifzController::class, 'index'])->name('hifz.index');
        Route::post('/hifz-progress', [App\Http\Controllers\HifzController::class, 'store'])->name('hifz.store');
        Route::put('/hifz-progress/{id}', [App\Http\Controllers\HifzController::class, 'update'])->name('hifz.update');
        Route::delete('/hifz-progress/{id}', [App\Http\Controllers\HifzController::class, 'destroy'])->name('hifz.destroy');

        // Hostel Routes
        Route::post('/hostel/assign', [App\Http\Controllers\HostelController::class, 'assign'])->name('hostel.assign');
        Route::get('/hostel/edit/{id}', [App\Http\Controllers\HostelController::class, 'edit'])->name('hostel.edit'); // Added
        Route::put('/hostel/update/{id}', [App\Http\Controllers\HostelController::class, 'update'])->name('hostel.update'); // Added
        Route::post('/hostel/vacate/{id}', [App\Http\Controllers\HostelController::class, 'vacate'])->name('hostel.vacate');
        Route::get('/hostel/fix-data', [App\Http\Controllers\HostelController::class, 'fixData'])->name('hostel.fix-data'); // Added this
        Route::get('/hostel', [App\Http\Controllers\HostelController::class, 'index'])->name('hostel.index');
        Route::get('/hostel/assign', [App\Http\Controllers\HostelController::class, 'create'])->name('hostel.create'); // ফর্ম পেজ
        Route::post('/hostel/store', [App\Http\Controllers\HostelController::class, 'store'])->name('hostel.store'); // সেভ করা
        Route::get('/hostel/setup', [App\Http\Controllers\HostelSetupController::class, 'index'])->name('hostel.setup');
        Route::post('/hostel/setup/hostel', [App\Http\Controllers\HostelSetupController::class, 'storeHostel'])->name('hostel.setup.store');
        Route::post('/hostel/setup/room', [App\Http\Controllers\HostelSetupController::class, 'storeRoom'])->name('hostel.setup.room.store');
        Route::put('/hostel/setup/room/{id}', [App\Http\Controllers\HostelSetupController::class, 'updateRoom'])->name('hostel.setup.room.update'); // Added this
        Route::delete('/hostel/setup/room/{id}', [App\Http\Controllers\HostelSetupController::class, 'destroyRoom'])->name('hostel.room.destroy');


        // Student Promotion Routes
        Route::get('/promotion', [App\Http\Controllers\PromotionController::class, 'index'])->name('promotion.index');
        Route::post('/promotion', [App\Http\Controllers\PromotionController::class, 'store'])->name('promotion.store');
        Route::get('/promotion/manage', [App\Http\Controllers\PromotionController::class, 'manage'])->name('promotion.manage');
        Route::post('/promotion/revert/{batch_id}', [App\Http\Controllers\PromotionController::class, 'revert'])->name('promotion.revert');

        // Accounts & Expenses Routes
        Route::get('/expenses', [App\Http\Controllers\ExpenseController::class, 'index'])->name('expenses.index');
        Route::post('/expenses', [App\Http\Controllers\ExpenseController::class, 'store'])->name('expenses.store');
        Route::delete('/expenses/{id}', [App\Http\Controllers\ExpenseController::class, 'destroy'])->name('expenses.destroy');
        Route::post('/expenses/category', [App\Http\Controllers\ExpenseController::class, 'storeCategory'])->name('expenses.category.store');

        // Expense Category Delete Route
        Route::delete('/expenses/category/{id}', [App\Http\Controllers\ExpenseController::class, 'destroyCategory'])->name('expenses.category.destroy');

        // Finance Routes
        Route::get('/finance/income', [App\Http\Controllers\FinanceController::class, 'incomeIndex'])->name('finance.income.index');
        Route::post('/finance/income', [App\Http\Controllers\FinanceController::class, 'incomeStore'])->name('finance.income.store');
        Route::get('/finance/salary', [App\Http\Controllers\FinanceController::class, 'salaryIndex'])->name('finance.salary.index');
        Route::post('/finance/salary', [App\Http\Controllers\FinanceController::class, 'salaryStore'])->name('finance.salary.store');
        Route::get('/finance/report', [App\Http\Controllers\FinanceController::class, 'report'])->name('finance.report');
        Route::delete('/finance/income/{id}', [App\Http\Controllers\FinanceController::class, 'incomeDestroy'])->name('finance.income.destroy');
        Route::get('/finance/report/export', [App\Http\Controllers\FinanceController::class, 'exportReport'])->name('finance.report.export');

        // Expense Category Delete Route (আলাদা কন্ট্রোলার না থাকলে ক্লোজার দিয়ে করা যায়, অথবা ExpenseController এ মেথড বানান)
        Route::delete('/expenses/category/{id}', [App\Http\Controllers\ExpenseController::class, 'destroyCategory'])->name('expenses.category.destroy');
        // Staff Promotion Route
        Route::post('/staff/promote', [App\Http\Controllers\StaffController::class, 'promote'])->name('staff.promote');

        // Inventory Routes
        Route::get('/inventory', [App\Http\Controllers\InventoryController::class, 'index'])->name('inventory.index');
        Route::get('/inventory/create', [App\Http\Controllers\InventoryController::class, 'create'])->name('inventory.create');
        Route::post('/inventory', [App\Http\Controllers\InventoryController::class, 'store'])->name('inventory.store');
        Route::get('/inventory/stock', [App\Http\Controllers\InventoryController::class, 'stockForm'])->name('inventory.stock');
        Route::post('/inventory/stock-in', [App\Http\Controllers\InventoryController::class, 'stockIn'])->name('inventory.stock.in');
        Route::post('/inventory/stock-out', [App\Http\Controllers\InventoryController::class, 'stockOut'])->name('inventory.stock.out');
        Route::post('/inventory/category', [App\Http\Controllers\InventoryController::class, 'storeCategory'])->name('inventory.category.store');

        // Class Routine Routes
        Route::get('/routine', [App\Http\Controllers\ClassRoutineController::class, 'index'])->name('routine.index');
        Route::get('/routine/create', [App\Http\Controllers\ClassRoutineController::class, 'create'])->name('routine.create');
        Route::post('/routine', [App\Http\Controllers\ClassRoutineController::class, 'store'])->name('routine.store');
        Route::get('/routine/print', [App\Http\Controllers\ClassRoutineController::class, 'print'])->name('routine.print');

        // Syllabus Routes
        Route::get('/syllabus', [App\Http\Controllers\SyllabusController::class, 'index'])->name('syllabus.index');
        Route::get('/syllabus/create', [App\Http\Controllers\SyllabusController::class, 'create'])->name('syllabus.create');
        Route::post('/syllabus', [App\Http\Controllers\SyllabusController::class, 'store'])->name('syllabus.store');
        Route::get('/syllabus/download/{id}', [App\Http\Controllers\SyllabusController::class, 'download'])->name('syllabus.download');
        Route::delete('/syllabus/{id}', [App\Http\Controllers\SyllabusController::class, 'destroy'])->name('syllabus.destroy');

        // Library Routes
        Route::get('/library', [App\Http\Controllers\LibraryController::class, 'index'])->name('library.index');
        Route::post('/library/store', [App\Http\Controllers\LibraryController::class, 'store'])->name('library.store');
        Route::get('/library/issue', [App\Http\Controllers\LibraryController::class, 'issueCreate'])->name('library.issue.create');
        Route::post('/library/issue', [App\Http\Controllers\LibraryController::class, 'issueStore'])->name('library.issue.store');
        Route::post('/library/return/{id}', [App\Http\Controllers\LibraryController::class, 'returnBook'])->name('library.return');
        Route::delete('/library/{id}', [App\Http\Controllers\LibraryController::class, 'destroy'])->name('library.destroy');
        Route::get('/library/history', [App\Http\Controllers\LibraryController::class, 'history'])->name('library.history');

        // Payment Management Routes (Admin)
        Route::get('/payments', [App\Http\Controllers\PaymentController::class, 'index'])->name('payments.index');
        Route::put('/payments/{id}', [App\Http\Controllers\PaymentController::class, 'updateStatus'])->name('payments.update');
        Route::post('/payments/{id}/revert', [App\Http\Controllers\PaymentController::class, 'revert'])->name('payments.revert');

        // Manually trigger overdue payment notifications (admin only)
        Route::post('/payments/run-overdue-check', function () {
            try {
                $output = new \Symfony\Component\Console\Output\BufferedOutput();

                // 1. Generate missing invoices for current month first
                \Illuminate\Support\Facades\Artisan::call('payments:generate-monthly', [], $output);

                // 2. Then check and send overdue notifications
                \Illuminate\Support\Facades\Artisan::call('payments:notify-overdue', [], $output);

                $result = $output->fetch();
                return response()->json([
                    'success' => true,
                    'message' => 'চলতি মাসের বকেয়া ইনভয়েস তৈরি ও নোটিফিকেশন পাঠানো সম্পন্ন হয়েছে।',
                    'output' => $result,
                ]);
            } catch (\Exception $e) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
            }
        })->name('payments.run-overdue-check');

        // Notice Management Routes (Admin)
        Route::get('/notices', [App\Http\Controllers\NoticeController::class, 'index'])->name('notices.index');
        Route::post('/notices', [App\Http\Controllers\NoticeController::class, 'store'])->name('notices.store');
        Route::delete('/notices/{id}', [App\Http\Controllers\NoticeController::class, 'destroy'])->name('notices.destroy');


        Route::delete('/library/{id}', [App\Http\Controllers\LibraryController::class, 'destroy'])->name('library.destroy');


        // Exam Management Routes
        Route::get('/exam/routine', [App\Http\Controllers\ExamManagementController::class, 'routineIndex'])->name('exam.routine.index');
        Route::get('/exam/routine/create', [App\Http\Controllers\ExamManagementController::class, 'routineCreate'])->name('exam.routine.create');
        Route::post('/exam/routine/store', [App\Http\Controllers\ExamManagementController::class, 'routineStore'])->name('exam.routine.store');
        Route::get('/exam/admit-card', [App\Http\Controllers\ExamManagementController::class, 'admitCardIndex'])->name('exam.admit.index');
        Route::get('/exam/admit-card/print', [App\Http\Controllers\ExamManagementController::class, 'admitCardGenerate'])->name('exam.admit.print');

        // Seat Plan (Exam Room) Management Routes
        Route::get('/seat-plan', [App\Http\Controllers\SeatPlanController::class, 'index'])->name('seat-plan.index');
        Route::get('/seat-plan/create', [App\Http\Controllers\SeatPlanController::class, 'create'])->name('seat-plan.create');
        Route::post('/seat-plan', [App\Http\Controllers\SeatPlanController::class, 'store'])->name('seat-plan.store');
        Route::get('/seat-plan/{id}/edit', [App\Http\Controllers\SeatPlanController::class, 'edit'])->name('seat-plan.edit');
        Route::put('/seat-plan/{id}', [App\Http\Controllers\SeatPlanController::class, 'update'])->name('seat-plan.update');
        Route::delete('/seat-plan/{id}', [App\Http\Controllers\SeatPlanController::class, 'destroy'])->name('seat-plan.destroy');
        Route::post('/seat-plan/auto-assign', [App\Http\Controllers\SeatPlanController::class, 'autoAssign'])->name('seat-plan.auto-assign');

        // Password Management Routes
        Route::get('/password-management', [App\Http\Controllers\PasswordManagementController::class, 'index'])->name('password.management.index');
        Route::post('/password-management/student/search', [App\Http\Controllers\PasswordManagementController::class, 'searchStudent'])->name('password.student.search');
        Route::post('/password-management/student/set', [App\Http\Controllers\PasswordManagementController::class, 'setStudentPassword'])->name('password.student.set');
        Route::post('/password-management/guardian/search', [App\Http\Controllers\PasswordManagementController::class, 'searchGuardian'])->name('password.guardian.search'); // Added
        Route::post('/password-management/guardian/set', [App\Http\Controllers\PasswordManagementController::class, 'setGuardianPassword'])->name('password.guardian.set'); // Added
        Route::post('/password-management/staff/search', [App\Http\Controllers\PasswordManagementController::class, 'searchStaff'])->name('password.staff.search');
        Route::post('/password-management/staff/set', [App\Http\Controllers\PasswordManagementController::class, 'setStaffPassword'])->name('password.staff.set');
        Route::get('/password-management/generate', [App\Http\Controllers\PasswordManagementController::class, 'generatePassword'])->name('password.generate');

        // Payment Methods (New)
        Route::get('/payment-methods', [App\Http\Controllers\PaymentMethodController::class, 'index'])->name('payment-methods.index');
        Route::post('/payment-methods', [App\Http\Controllers\PaymentMethodController::class, 'store'])->name('payment-methods.store');
        Route::post('/payment-methods/{id}/toggle', [App\Http\Controllers\PaymentMethodController::class, 'toggle'])->name('payment-methods.toggle');
        Route::delete('/payment-methods/{id}', [App\Http\Controllers\PaymentMethodController::class, 'destroy'])->name('payment-methods.destroy');

        // Homework Management (New)
        Route::get('/homework', [App\Http\Controllers\HomeworkController::class, 'index'])->name('homework.index');
        Route::post('/homework', [App\Http\Controllers\HomeworkController::class, 'store'])->name('homework.store');
        Route::delete('/homework/{id}', [App\Http\Controllers\HomeworkController::class, 'destroy'])->name('homework.destroy');

        // Applications Management (New)
        Route::get('/applications', [App\Http\Controllers\ApplicationController::class, 'index'])->name('applications.index');
        Route::put('/applications/{id}/status', [App\Http\Controllers\ApplicationController::class, 'updateStatus'])->name('applications.updateStatus');

        // Reports
        Route::get('/reports/finance', [App\Http\Controllers\FinancialReportController::class, 'index'])->name('reports.finance');

        // System Settings
        Route::get('/settings', [App\Http\Controllers\SettingController::class, 'index'])->name('settings.index');
        Route::put('/settings', [App\Http\Controllers\SettingController::class, 'update'])->name('settings.update');
        Route::get('/settings/backup/run', [App\Http\Controllers\SettingController::class, 'backup'])->name('settings.backup');
        Route::get('/settings/backup/download', [App\Http\Controllers\SettingController::class, 'downloadBackup'])->name('settings.backup.download');
        Route::post('/settings/backup/import', [App\Http\Controllers\SettingController::class, 'importBackup'])->name('settings.backup.import');

        // Academic Calendar
        Route::get('/calendar', [App\Http\Controllers\AcademicCalendarController::class, 'index'])->name('calendar.index');
        Route::post('/calendar', [App\Http\Controllers\AcademicCalendarController::class, 'store'])->name('calendar.store');
        Route::delete('/calendar/{id}', [App\Http\Controllers\AcademicCalendarController::class, 'destroy'])->name('calendar.destroy');
        Route::get('/api/calendar-events', [App\Http\Controllers\AcademicCalendarController::class, 'apiEvents'])->name('calendar.api');

        // Transport Management
        Route::resource('transport-vehicles', \App\Http\Controllers\VehicleController::class);
        Route::resource('transport-routes', \App\Http\Controllers\TransportRouteController::class);
        Route::get('/transport-applications', [\App\Http\Controllers\TransportApplicationController::class, 'index'])->name('transport-applications.index');
        Route::put('/transport-applications/{id}/status', [\App\Http\Controllers\TransportApplicationController::class, 'updateStatus'])->name('transport-applications.update-status');

        // Donation Management
        // Donation Management
        Route::get('/donations', [App\Http\Controllers\DonationController::class, 'index'])->name('donations.index');
        Route::get('/donations/history', [App\Http\Controllers\DonationController::class, 'history'])->name('donations.history');
        Route::post('/donations', [App\Http\Controllers\DonationController::class, 'store'])->name('donations.store');
        Route::post('/donations/receipt-settings', [App\Http\Controllers\DonationController::class, 'updateReceiptSettings'])->name('donations.receipt-settings');
        Route::post('/donations/public', [App\Http\Controllers\DonationController::class, 'storePublic'])->name('donations.public.store'); // Public Route BUT inside auth for now? No, needs to be outside. Fixing below.
        Route::post('/donations/{id}/approve', [App\Http\Controllers\DonationController::class, 'approve'])->name('donations.approve');
        Route::post('/donations/{id}/reject', [App\Http\Controllers\DonationController::class, 'reject'])->name('donations.reject');
        Route::post('/donations/{id}/reverse', [App\Http\Controllers\DonationController::class, 'reverse'])->name('donations.reverse');
        Route::post('/donations/bulk-approve', [App\Http\Controllers\DonationController::class, 'bulkApprove'])->name('donations.bulkApprove');
        Route::post('/donations/bulk-reject', [App\Http\Controllers\DonationController::class, 'bulkReject'])->name('donations.bulkReject');
        Route::delete('/donations/{id}', [App\Http\Controllers\DonationController::class, 'destroy'])->name('donations.destroy');
        Route::get('/donations/{id}/receipt', [App\Http\Controllers\DonationController::class, 'receipt'])->name('donations.receipt');

        // Daily Activities
        Route::get('/daily-activities', [App\Http\Controllers\DailyActivityController::class, 'index'])->name('daily-activities.index');
        Route::post('/daily-activities', [App\Http\Controllers\DailyActivityController::class, 'store'])->name('daily-activities.store');
        Route::delete('/daily-activities/{id}', [App\Http\Controllers\DailyActivityController::class, 'destroy'])->name('daily-activities.destroy');

        // Scholarships
        // Scholarships
        Route::get('/scholarships', [App\Http\Controllers\ScholarshipController::class, 'index'])->name('scholarships.index');
        Route::post('/scholarships', [App\Http\Controllers\ScholarshipController::class, 'store'])->name('scholarships.store');
        Route::put('/scholarships/{id}', [App\Http\Controllers\ScholarshipController::class, 'update'])->name('scholarships.update');
        Route::delete('/scholarships/{id}', [App\Http\Controllers\ScholarshipController::class, 'destroy'])->name('scholarships.destroy');
        Route::post('/scholarships/assign', [App\Http\Controllers\ScholarshipController::class, 'assign'])->name('scholarships.assign'); // Added
        Route::post('/scholarships/revoke/{student_id}', [App\Http\Controllers\ScholarshipController::class, 'revoke'])->name('scholarships.revoke'); // Added
        Route::get('/scholarships/{id}/recipients', [App\Http\Controllers\ScholarshipController::class, 'recipients'])->name('scholarships.recipients'); // Added

        // Scholarship Funds
        Route::get('/scholarship-funds', [App\Http\Controllers\ScholarshipFundController::class, 'index'])->name('scholarship-funds.index');
        Route::post('/scholarship-funds', [App\Http\Controllers\ScholarshipFundController::class, 'store'])->name('scholarship-funds.store');
        Route::post('/scholarship-funds/{id}/add-money', [App\Http\Controllers\ScholarshipFundController::class, 'addMoney'])->name('scholarship-funds.add-money'); // Added
        Route::get('/scholarship-funds/check-balance', [App\Http\Controllers\ScholarshipFundController::class, 'getSourceBalance'])->name('scholarship-funds.check-balance'); // Added
        Route::get('/scholarship-funds/{id}', [App\Http\Controllers\ScholarshipFundController::class, 'show'])->name('scholarship-funds.show'); // Added
        Route::put('/scholarship-funds/{id}', [App\Http\Controllers\ScholarshipFundController::class, 'update'])->name('scholarship-funds.update');
        Route::delete('/scholarship-funds/{id}', [App\Http\Controllers\ScholarshipFundController::class, 'destroy'])->name('scholarship-funds.destroy');

        // Cash Disbursement
        Route::get('/scholarships/cash/create', [App\Http\Controllers\CashDisbursementController::class, 'create'])->name('scholarships.cash.create');
        Route::post('/scholarships/cash', [App\Http\Controllers\CashDisbursementController::class, 'store'])->name('scholarships.cash.store');

        // Admin Scholarship Applications
        Route::get('/scholarship-applications', [App\Http\Controllers\ScholarshipApplicationController::class, 'index'])->name('scholarship-applications.index');
        Route::put('/scholarship-applications/{id}', [App\Http\Controllers\ScholarshipApplicationController::class, 'updateStatus'])->name('scholarship-applications.update');

        // Certificates
        Route::get('/certificates', [App\Http\Controllers\CertificateController::class, 'index'])->name('certificates.index');
        Route::post('/certificates/generate', [App\Http\Controllers\CertificateController::class, 'generate'])->name('certificates.generate');

        // Data Export
        Route::get('/export', [App\Http\Controllers\ExportController::class, 'index'])->name('export.index');
        Route::get('/export/students', [App\Http\Controllers\ExportController::class, 'students'])->name('export.students');
        Route::get('/export/staff', [App\Http\Controllers\ExportController::class, 'staff'])->name('export.staff');
        Route::get('/export/fee-collection', [App\Http\Controllers\ExportController::class, 'feeCollection'])->name('export.fee-collection');
        Route::get('/export/attendance', [App\Http\Controllers\ExportController::class, 'attendance'])->name('export.attendance');

        // Audit Logs
        Route::get('/audit-logs', [App\Http\Controllers\AuditLogController::class, 'index'])->name('audit-logs.index');

        // Bulk Sender (WhatsApp + Email)
        Route::get('/bulk-sender', [App\Http\Controllers\WhatsAppController::class, 'index'])->name('bulk-sender.index');
        Route::get('/whatsapp', [App\Http\Controllers\WhatsAppController::class, 'index'])->name('whatsapp.index');
        Route::post('/whatsapp/send', [App\Http\Controllers\WhatsAppController::class, 'send'])->name('whatsapp.send');
        Route::post('/whatsapp/bulk', [App\Http\Controllers\WhatsAppController::class, 'bulk'])->name('whatsapp.bulk');
        Route::post('/whatsapp/email/send', [App\Http\Controllers\WhatsAppController::class, 'sendEmail'])->name('whatsapp.email.send');
        Route::post('/whatsapp/email/bulk', [App\Http\Controllers\WhatsAppController::class, 'bulkEmail'])->name('whatsapp.email.bulk');

        // Guardian Management (Admin)
        Route::get('/guardians', [App\Http\Controllers\GuardianController::class, 'index'])->name('guardians.index');
        Route::get('/guardians/{id}', [App\Http\Controllers\GuardianController::class, 'show'])->name('guardians.show');
        Route::get('/guardians/{id}/edit', [App\Http\Controllers\GuardianController::class, 'edit'])->name('guardians.edit'); // Added
        Route::put('/guardians/{id}', [App\Http\Controllers\GuardianController::class, 'update'])->name('guardians.update'); // Added
        Route::post('/guardians', [App\Http\Controllers\GuardianController::class, 'store'])->name('guardians.store');
        Route::delete('/guardians/{id}', [App\Http\Controllers\GuardianController::class, 'destroy'])->name('guardians.destroy');

        // Online Admissions (Admin)
        Route::get('/online-admissions', [App\Http\Controllers\OnlineAdmissionController::class, 'index'])->name('online-admissions.index');
        Route::put('/online-admissions/{id}', [App\Http\Controllers\OnlineAdmissionController::class, 'updateStatus'])->name('online-admissions.update-status');
        Route::put('/online-admissions/{id}/exam', [App\Http\Controllers\OnlineAdmissionController::class, 'updateExamResult'])->name('online-admissions.update-exam');
        Route::post('/online-admissions/{id}/confirm', [App\Http\Controllers\OnlineAdmissionController::class, 'confirmAdmission'])->name('online-admissions.confirm');
        Route::post('/online-admissions/{id}/notify', [App\Http\Controllers\OnlineAdmissionController::class, 'notify'])->name('online-admissions.notify');
        Route::post('/online-admissions/notify/bulk', [App\Http\Controllers\OnlineAdmissionController::class, 'bulkNotify'])->name('online-admissions.notify-bulk');
        Route::delete('/online-admissions/{id}', [App\Http\Controllers\OnlineAdmissionController::class, 'destroy'])->name('online-admissions.destroy');

        // Gallery (Admin)
        Route::get('/gallery', [App\Http\Controllers\GalleryController::class, 'index'])->name('gallery.index');
        Route::post('/gallery', [App\Http\Controllers\GalleryController::class, 'store'])->name('gallery.store');
        Route::delete('/gallery/{id}', [App\Http\Controllers\GalleryController::class, 'destroy'])->name('gallery.destroy');

        // Student Discipline
        Route::get('/discipline', [App\Http\Controllers\DisciplineController::class, 'index'])->name('discipline.index');
        Route::post('/discipline', [App\Http\Controllers\DisciplineController::class, 'store'])->name('discipline.store');
        Route::get('/discipline/{id}/edit', [App\Http\Controllers\DisciplineController::class, 'edit'])->name('discipline.edit');
        Route::put('/discipline/{id}', [App\Http\Controllers\DisciplineController::class, 'update'])->name('discipline.update');
        Route::delete('/discipline/{id}', [App\Http\Controllers\DisciplineController::class, 'destroy'])->name('discipline.destroy');

        // Report Card
        Route::get('/report-card', [App\Http\Controllers\ReportCardController::class, 'index'])->name('report-card.index');
        Route::post('/report-card/generate', [App\Http\Controllers\ReportCardController::class, 'generate'])->name('report-card.generate');

        // Notifications
        Route::get('/notifications', [App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
        Route::post('/notifications', [App\Http\Controllers\NotificationController::class, 'store'])->name('notifications.store');
        Route::post('/notifications/mark-all-read', [App\Http\Controllers\NotificationController::class, 'markAllRead'])->name('notifications.mark-all-read');
        Route::delete('/notifications/{id}', [App\Http\Controllers\NotificationController::class, 'destroy'])->name('notifications.destroy');

        // Dark Mode Toggle
        Route::post('/toggle-dark-mode', function () {
            session(['dark_mode' => !session('dark_mode', false)]);
            return redirect()->back();
        })->name('toggle-dark-mode');

    });

    // Notification API (for dropdown)
    Route::middleware('auth')->group(function () {
        Route::get('/api/notifications/unread', [App\Http\Controllers\NotificationController::class, 'unread'])->name('api.notifications.unread');
        Route::post('/api/notifications/{id}/read', [App\Http\Controllers\NotificationController::class, 'markRead'])->name('api.notifications.read');
    });

    // Language Switch Route
    Route::get('/lang/{locale}', function ($locale) {
        if (in_array($locale, ['bn', 'en', 'ar'])) {
            session(['locale' => $locale]);

            $cookieValue = '/auto/' . $locale;
            // Set the cookie for the Google Translate widget
            setcookie('googtrans', $cookieValue, time() + (86400 * 30), '/'); // 30 days
            setcookie('googtrans', $cookieValue, time() + (86400 * 30), '/', '.' . request()->getHost());

            return redirect()->back()->withCookie(cookie('googtrans', $cookieValue, 43200, '/', null, false, false));
        }
        return redirect()->back();
    })->name('lang.switch');

    // Public Website Routes
    Route::get('/site', [App\Http\Controllers\PublicSiteController::class, 'home'])->name('public.home');
    Route::get('/site/about', [App\Http\Controllers\PublicSiteController::class, 'about'])->name('public.about');
    Route::get('/site/contact', [App\Http\Controllers\PublicSiteController::class, 'contact'])->name('public.contact');
    Route::get('/site/gallery', [App\Http\Controllers\PublicSiteController::class, 'gallery'])->name('public.gallery');
    Route::get('/site/results', [App\Http\Controllers\PublicSiteController::class, 'resultSearch'])->name('results.search');
    Route::post('/site/results/check', [App\Http\Controllers\PublicSiteController::class, 'checkResult'])->name('results.check');
    Route::get('/site/notices', [App\Http\Controllers\PublicSiteController::class, 'notices'])->name('public.notices');

    // Public APIs for Result Search
    Route::get('/api/public/get-sections/{class_id}', function ($class_id) {
        $class = AcademicClass::with(['sections' => fn($q) => $q->where('status', 1)])->find($class_id);
        return $class ? $class->sections : [];
    })->name('api.public.get-sections');

    Route::get('/api/public/search-students', function (Request $request) {
        $searchTerm = $request->q;
        $classId = $request->class_id;
        $sectionId = $request->section_id;

        $query = Student::query()->where('status', 1);
        if ($searchTerm) {
            $query->where(function ($q) use ($searchTerm) {
                $q->where('name', 'LIKE', "%{$searchTerm}%")->orWhere('roll_no', 'LIKE', "%{$searchTerm}%");
            });
        }
        if ($classId) {
            $query->where('academic_class_id', $classId);
        }
        if ($sectionId) {
            $query->where('section_id', $sectionId);
        }
        return response()->json($query->select('id', 'name', 'roll_no')->take(20)->get());
    })->name('api.public.search-students');

    // Online Admission (Public)


    // Public Donation Route
    Route::post('/donations/public', [App\Http\Controllers\DonationController::class, 'storePublic'])->name('donations.public.store');

    // Guardian Portal Routes
    Route::prefix('guardian')->name('guardian.')->group(function () {
        Route::get('/login', [App\Http\Controllers\GuardianController::class, 'loginForm'])->name('login');
        Route::post('/login', [App\Http\Controllers\GuardianController::class, 'login'])->name('login.submit')->middleware('throttle:5,1');
        Route::post('/logout', [App\Http\Controllers\GuardianController::class, 'logout'])->name('logout');

        Route::middleware('auth:guardian')->group(function () {
            Route::get('/exam-results', [App\Http\Controllers\GuardianController::class, 'examResults'])->name('results');
            Route::get('/attendance', [App\Http\Controllers\GuardianController::class, 'attendance'])->name('attendance');
            Route::post('/leave-apply', [App\Http\Controllers\GuardianController::class, 'applyLeave'])->name('leave.store');
            Route::get('/financials', [App\Http\Controllers\GuardianController::class, 'financials'])->name('financials');
            Route::get('/tarbiyah', [App\Http\Controllers\GuardianController::class, 'tarbiyah'])->name('tarbiyah');
            Route::get('/communication', [App\Http\Controllers\GuardianController::class, 'communication'])->name('communication');
            Route::post('/communication', [App\Http\Controllers\GuardianController::class, 'communicationStore'])->name('communication.store');
            Route::get('/profile', [App\Http\Controllers\GuardianController::class, 'profile'])->name('profile');
            Route::post('/profile', [App\Http\Controllers\GuardianController::class, 'profileUpdate'])->name('profile.update');
            Route::get('/routine', [App\Http\Controllers\GuardianController::class, 'routine'])->name('routine');
            Route::get('/calendar', [App\Http\Controllers\GuardianController::class, 'calendar'])->name('calendar');
            Route::get('/calendar/events', [App\Http\Controllers\GuardianController::class, 'calendarEvents'])->name('calendar.events');
            Route::get('/hifz', [App\Http\Controllers\GuardianController::class, 'hifzProgress'])->name('hifz');
            Route::get('/discipline', [App\Http\Controllers\GuardianController::class, 'discipline'])->name('discipline'); // Added
            Route::get('/notices', [App\Http\Controllers\GuardianController::class, 'notices'])->name('notices');
            Route::get('/teacher-messages', [App\Http\Controllers\GuardianController::class, 'teacherMessages'])->name('teacher-messages');
            Route::post('/teacher-messages', [App\Http\Controllers\GuardianController::class, 'storeTeacherMessage'])->name('teacher-messages.store');

            Route::get('/dashboard', [App\Http\Controllers\GuardianController::class, 'dashboard'])->name('dashboard');
            Route::get('/child/{id}', [App\Http\Controllers\GuardianController::class, 'childDetails'])->name('child');

            // Transport
            Route::get('/transport', [App\Http\Controllers\GuardianController::class, 'transport'])->name('transport');
            Route::post('/transport/apply', [App\Http\Controllers\GuardianController::class, 'storeTransport'])->name('transport.store');

            // Scholarship Application
            Route::get('/scholarship/apply', [App\Http\Controllers\ScholarshipApplicationController::class, 'create'])->name('scholarship.create');
            Route::post('/scholarship/apply', [App\Http\Controllers\ScholarshipApplicationController::class, 'store'])->name('scholarship.store');

            // Payment Submission by Guardian
            Route::post('/payment/submit', [App\Http\Controllers\GuardianController::class, 'storePayment'])->name('payment.store');
        });
    });

    // Student Portal Routes
    Route::prefix('portal')->name('portal.')->group(function () {
        Route::get('/login', [App\Http\Controllers\PortalController::class, 'loginForm'])->name('login');
        Route::post('/login', [App\Http\Controllers\PortalController::class, 'login'])->name('login.submit')->middleware('throttle:5,1');
        Route::post('/logout', [App\Http\Controllers\PortalController::class, 'logout'])->name('logout');

        Route::middleware('auth:student')->group(function () {
            Route::get('/dashboard', [App\Http\Controllers\PortalController::class, 'dashboard'])->name('dashboard');
            Route::get('/routine', [App\Http\Controllers\PortalController::class, 'routine'])->name('routine');
            Route::get('/results', [App\Http\Controllers\PortalController::class, 'results'])->name('results');
            Route::get('/invoices', [App\Http\Controllers\PortalController::class, 'invoices'])->name('invoices');
            Route::post('/application', [App\Http\Controllers\PortalController::class, 'storeApplication'])->name('application.store');
            Route::get('/library', [App\Http\Controllers\PortalController::class, 'library'])->name('library');

            // Messages
            Route::get('/messages', [App\Http\Controllers\PortalController::class, 'messages'])->name('messages');
            Route::post('/messages', [App\Http\Controllers\PortalController::class, 'storeMessage'])->name('messages.store');

            Route::get('/profile', [App\Http\Controllers\PortalController::class, 'profile'])->name('profile');

            // New Features
            Route::get('/homework', [App\Http\Controllers\PortalController::class, 'homework'])->name('homework');
            Route::get('/exam-routine', [App\Http\Controllers\PortalController::class, 'examRoutine'])->name('exam-routine');
            Route::get('/seat-plan', [App\Http\Controllers\PortalController::class, 'seatPlan'])->name('seat-plan'); // fixed
            Route::get('/hostel', [App\Http\Controllers\PortalController::class, 'hostel'])->name('hostel'); // fixed
            Route::get('/discipline', [App\Http\Controllers\PortalController::class, 'discipline'])->name('discipline'); // Fixed: was portal.discipline inside portal. group
            Route::get('/id-card', [App\Http\Controllers\PortalController::class, 'idCard'])->name('id-card');
            Route::get('/scholarships', [App\Http\Controllers\PortalController::class, 'scholarships'])->name('scholarships');
            Route::get('/scholarships/apply', [App\Http\Controllers\PortalController::class, 'createScholarship'])->name('scholarships.create');
            Route::post('/scholarships/apply', [App\Http\Controllers\PortalController::class, 'storeScholarship'])->name('scholarships.store');

            // Applications
            Route::get('/applications', [App\Http\Controllers\PortalController::class, 'applications'])->name('applications.index');
            Route::get('/applications/create', [App\Http\Controllers\PortalController::class, 'createApplication'])->name('applications.create');
            Route::post('/applications', [App\Http\Controllers\ApplicationController::class, 'storeStudent'])->name('applications.store');

            // Transport
            Route::get('/transport', [App\Http\Controllers\PortalController::class, 'transport'])->name('transport');
            Route::post('/transport/apply', [App\Http\Controllers\PortalController::class, 'storeTransport'])->name('transport.store');

            // Payment submission
            Route::post('/payment/submit', [App\Http\Controllers\PaymentController::class, 'store'])->name('payment.store');
        });
    });


    // 4. API Routes (Accessible only to authenticated users)
    Route::middleware(['auth'])->group(function () {

        Route::get('/api/get-sections/{class_id}', function ($class_id) {
            $user = auth()->user();
            $isTeacher = $user->hasRole('Teacher') || (isset($user->role) && $user->role == 'Teacher');
            $isAdmin = $user->hasRole('Admin') || (isset($user->role) && $user->role == 'admin');

            $class = AcademicClass::with(['sections' => fn($q) => $q->where('status', 1)])->find($class_id);
            if (!$class)
                return [];

            $sections = $class->sections;

            if ($isTeacher && !$isAdmin) {
                $assignedSectionIds = \App\Models\TeacherAssignment::where('teacher_id', $user->id)
                    ->pluck('section_id')
                    ->toArray();
                return $sections->whereIn('id', $assignedSectionIds)->values();
            }

            return $sections;
        })->name('api.get-sections');

        Route::get('/api/get-students/{class_id}/{section_id}', function ($class_id, $section_id) {
            $user = auth()->user();
            $isTeacher = $user->hasRole('Teacher') || (isset($user->role) && $user->role == 'Teacher');
            $isAdmin = $user->hasRole('Admin') || (isset($user->role) && $user->role == 'admin');

            if ($isTeacher && !$isAdmin) {
                $assignedSectionIds = \App\Models\TeacherAssignment::where('teacher_id', $user->id)
                    ->pluck('section_id')
                    ->toArray();
                if (!in_array($section_id, $assignedSectionIds)) {
                    return [];
                }
            }

            return Student::where('academic_class_id', $class_id)
                ->where('section_id', $section_id)
                ->where('status', 1)
                ->select('id', 'name', 'roll_no')
                ->orderBy('roll_no')
                ->get();
        })->name('api.get-students');

        Route::get('/api/get-subjects/{class_id}', [AttendanceController::class, 'getSubjects'])->name('api.get-subjects');

        Route::get('/api/get-student-fees/{student_id}', function ($student_id) {
            $student = \App\Models\Student::with('academicClass')->find($student_id);

            if (!$student)
                return response()->json(['error' => 'Student not found'], 404);

            // --- ক্যাটাগরি আইডি ফিক্স করার লজিক ---
            // --- ক্যাটাগরি আইডি ফিক্স করার লজিক (ROBUST) ---
            $categoryInput = $student->category; // এটি ID (1) অথবা নাম (Residential) হতে পারে
            $categoryId = null;
            $categoryName = 'Unknown';

            // ১. যদি ইনপুট নিউমেরিক হয় (মানে ID সেভ করা আছে)
            if (is_numeric($categoryInput)) {
                $catObj = \App\Models\StudentCategory::find($categoryInput);
                if ($catObj) {
                    $categoryId = $catObj->id;
                    $categoryName = $catObj->name;
                }
            }
            // ২. যদি স্ট্রিং হয় (পুরনো ডাটা)
            elseif (!empty($categoryInput)) {
                $catObj = \App\Models\StudentCategory::where('name', 'LIKE', '%' . $categoryInput . '%')->first(); // নাম দিয়ে খোঁজা
                if ($catObj) {
                    $categoryId = $catObj->id;
                    $categoryName = $catObj->name;
                }
            }

            // ৩. যদি সরাসরি category_id কলাম থাকে (ভবিষ্যতের জন্য)
            if (!$categoryId && isset($student->category_id)) {
                $catObj = \App\Models\StudentCategory::find($student->category_id);
                if ($catObj) {
                    $categoryId = $catObj->id;
                    $categoryName = $catObj->name;
                }
            }

            // --- ফি খুঁজে বের করা ---
            // এখন আমরা নিশ্চিত যে আমাদের কাছে $categoryId আছে
            $fees = \App\Models\FeeSetup::with('feeCategory')
                ->where('academic_class_id', $student->academic_class_id)
                ->where('student_category', $categoryId) // এখানে ফিক্স করা আইডি ব্যবহার করছি
                ->get();

            // ফ্রন্টএন্ডে দেখানোর জন্য নাম সেট করা
            $student->category_name = $categoryName;

            // --- Transport Fee Integration ---
            $transportApp = \App\Models\TransportApplication::with('stop')
                ->where('student_id', $student->id)
                ->where('status', 'Approved')
                ->first();

            if ($transportApp && $transportApp->stop) {
                // Find or create a 'Transport Fee' category
                $transportCategory = \App\Models\FeeCategory::firstOrCreate(
                    ['name' => 'Transport Fee'],
                    ['description' => 'Monthly Transport Fee']
                );

                $fees->push((object) [
                    'amount' => $transportApp->stop->monthly_fee,
                    'fee_category_id' => $transportCategory->id,
                    'fee_category' => $transportCategory
                ]);
            }

            // --- Scholarship Info ---
            // Students have scholarship_id on their own table; look it up that way
            $scholarship = null;
            if ($student->scholarship_id) {
                $scholarship = \App\Models\Scholarship::with('fund')->find($student->scholarship_id);
            }
            $scholarshipInfo = null;
            if ($scholarship) {
                $scholarshipInfo = [
                    'name' => 'Active Scholarship',
                    'discount_percent' => $scholarship->discount_percent,
                    'discount_amount' => $scholarship->discount_amount,
                    'fund_name' => $scholarship->fund->name ?? 'General Fund',
                ];
            }

            return response()->json(['student' => $student, 'fees' => $fees, 'scholarship' => $scholarshipInfo]);
        })->name('api.get-student-fees');


        Route::get('/api/search-students', function (Request $request) {
            $searchTerm = $request->q;
            $classId = $request->class_id;
            $sectionId = $request->section_id;

            $query = Student::query();
            if ($searchTerm) {
                $query->where(function ($q) use ($searchTerm) {
                    $q->where('name', 'LIKE', "%{$searchTerm}%")->orWhere('roll_no', 'LIKE', "%{$searchTerm}%");
                });
            }
            if ($classId) {
                $query->where('academic_class_id', $classId);
            }
            if ($sectionId) {
                $query->where('section_id', $sectionId);
            }
            return response()->json($query->select('id', 'name', 'roll_no', 'guardian_id')->take(15)->get());
        })->name('api.search-students');

        Route::get('/api/get-hostel-rooms/{hostel_id}', [App\Http\Controllers\HostelController::class, 'getRooms']);

        Route::get('/api/get-students-for-attendance', [AttendanceController::class, 'getStudentsForAttendance'])->name('api.get-students-for-attendance');

        Route::get('/api/get-student-details/{id}', function ($id) {
            $student = Student::findOrFail($id);
            return response()->json([
                'father_name' => $student->father_name,
                'mother_name' => $student->mother_name,
                'phone' => $student->phone,
                'address' => $student->address,
                'guardian_id' => $student->guardian_id,
            ]);
        })->name('api.get-student-details');

        // Payment filter: get sections by class
        Route::get('/api/sections-by-class', function (Request $request) {
            $sections = \App\Models\Section::where('academic_class_id', $request->class_id)
                ->orderBy('name')->get(['id', 'name']);
            return response()->json($sections);
        });

        // Payment filter: get students by class (+ optional section)
        Route::get('/api/students-by-class', function (Request $request) {
            $students = Student::where('academic_class_id', $request->class_id)
                ->when($request->filled('section_id'), fn($q) => $q->where('section_id', $request->section_id))
                ->orderBy('roll_no')
                ->get(['id', 'name', 'roll_no']);
            return response()->json($students);
        });
    });

}); // End of RedirectIfNotInstalled middleware group

// 5. Authentication routes provided by Breeze
require __DIR__ . '/auth.php';
