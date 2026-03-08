<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Invoice;
use App\Models\Attendance;
use App\Models\Staff;
use App\Models\Expense;
use App\Models\Income;
use App\Models\Salary;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->hasRole('Admin')) {
            return $this->adminDashboard();
        } elseif ($user->hasRole('Teacher')) {
            return $this->teacherDashboard($user);
        } else {
            return redirect()->route('profile.edit')->with('message', 'You do not have a dashboard.');
        }
    }

    private function adminDashboard()
    {
        // === Basic Stats ===
        $totalStudents = Student::count();
        $totalStaff = Staff::count();
        $totalTeachers = Staff::whereHas('user', fn($q) => $q->role('Teacher'))->count();
        $totalClasses = \App\Models\AcademicClass::count();

        // === Fee Stats ===
        $todayFeeCollection = Invoice::whereDate('invoice_date', Carbon::today())->sum('paid_amount');
        $thisMonthFeeCollection = Invoice::whereYear('invoice_date', Carbon::now()->year)
            ->whereMonth('invoice_date', Carbon::now()->month)
            ->sum('paid_amount');
        $totalDue = Invoice::sum('due_amount');

        // === Attendance Stats ===
        $todayPresent = Attendance::whereDate('attendance_date', Carbon::today())->where('status', 'present')->count();
        $todayAbsent = Attendance::whereDate('attendance_date', Carbon::today())->where('status', 'absent')->count();
        $todayTotal = $todayPresent + $todayAbsent;
        $attendancePercent = $todayTotal > 0 ? round(($todayPresent / $todayTotal) * 100, 1) : 0;

        // === Monthly Income vs Expense (last 6 months for chart) ===
        $monthlyData = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $month = $date->format('M Y');
            $monthNum = $date->month;
            $year = $date->year;

            $feeIncome = Invoice::whereYear('invoice_date', $year)
                ->whereMonth('invoice_date', $monthNum)
                ->sum('paid_amount');
            $otherIncome = Income::whereYear('date', $year)
                ->whereMonth('date', $monthNum)
                ->sum('amount');
            $expenses = Expense::whereYear('date', $year)
                ->whereMonth('date', $monthNum)
                ->sum('amount');
            $salaries = Salary::whereYear('payment_date', $year)
                ->whereMonth('payment_date', $monthNum)
                ->sum('amount');

            $monthlyData[] = [
                'month' => $month,
                'income' => $feeIncome + $otherIncome,
                'expense' => $expenses + $salaries,
            ];
        }

        // === Student count by class (for chart) ===
        $classwiseStudents = DB::table('students')
            ->join('academic_classes', 'students.academic_class_id', '=', 'academic_classes.id')
            ->select('academic_classes.name as class_name', DB::raw('count(*) as total'))
            ->groupBy('academic_classes.name')
            ->orderBy('academic_classes.id')
            ->get();

        // === Recent activities (latest 10) ===
        $recentActivities = collect();

        // Recent invoices
        $recentInvoices = Invoice::with('student')->latest('invoice_date')->take(5)->get()
            ->map(fn($i) => [
                'icon' => 'bi-receipt',
                'color' => 'success',
                'text' => ($i->student->name ?? 'N/A') . ' - ইনভয়েস #' . $i->id . ' (৳' . number_format($i->paid_amount) . ')',
                'time' => Carbon::parse($i->invoice_date)->diffForHumans(),
                'timestamp' => $i->invoice_date,
            ]);

        // Recent students
        $recentStudents = Student::latest()->take(5)->get()
            ->map(fn($s) => [
                'icon' => 'bi-person-plus',
                'color' => 'primary',
                'text' => $s->name . ' ভর্তি হয়েছে',
                'time' => $s->created_at->diffForHumans(),
                'timestamp' => $s->created_at,
            ]);

        $recentActivities = $recentInvoices->concat($recentStudents)
            ->sortByDesc('timestamp')
            ->take(8)
            ->values();

        // === Discipline Alerts ===
        $disciplineAlerts = \App\Models\Notification::where('user_id', Auth::id())
            ->where('is_read', false)
            ->whereIn('type', ['reward', 'warning', 'punishment', 'note'])
            ->latest()
            ->get();

        return view('dashboard', compact(
            'totalStudents',
            'totalStaff',
            'totalTeachers',
            'totalClasses',
            'todayFeeCollection',
            'thisMonthFeeCollection',
            'totalDue',
            'todayPresent',
            'todayAbsent',
            'attendancePercent',
            'monthlyData',
            'classwiseStudents',
            'classwiseStudents',
            'recentActivities',
            'disciplineAlerts'
        ));
    }

    private function teacherDashboard($user)
    {
        // === Discipline Alerts ===
        $disciplineAlerts = \App\Models\Notification::where('user_id', $user->id)
            ->where('is_read', false)
            ->whereIn('type', ['reward', 'warning', 'punishment', 'note'])
            ->latest()
            ->get();

        $assignedSections = \App\Models\TeacherAssignment::where('teacher_id', $user->id)
            ->pluck('section_id');

        $totalStudents = Student::whereIn('section_id', $assignedSections)->count();

        $todayName = Carbon::now()->format('l');
        $todaysClasses = \App\Models\ClassRoutine::where('teacher_id', $user->id)
            ->where('day', $todayName)
            ->with(['academicClass', 'section', 'subject'])
            ->orderBy('start_time')
            ->get();

        return view('teacher.dashboard', compact('totalStudents', 'todaysClasses', 'disciplineAlerts'));
    }
}