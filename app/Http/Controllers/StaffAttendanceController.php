<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use App\Models\StaffAttendance;
use Illuminate\Http\Request;
use Carbon\Carbon;

class StaffAttendanceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $perPage = $request->input('per_page', 20);
        $date = $request->input('date', Carbon::today()->format('Y-m-d'));

        $attendances = StaffAttendance::whereDate('date', $date)
            ->with('staff')
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        return view('admin.staff_attendance.index', compact('attendances', 'date'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $staffs = Staff::where('status', 1)->get(); // Only active staff
        $date = $request->input('date', Carbon::today()->format('Y-m-d'));

        // Check if attendance already taken for today
        $existingAttendance = StaffAttendance::whereDate('date', $date)->exists();

        // Fetch existing records keyed by staff_id for easy access in view
        $attendanceRecords = StaffAttendance::whereDate('date', $date)
            ->get()
            ->keyBy('staff_id');

        return view('admin.staff_attendance.create', compact('staffs', 'date', 'existingAttendance', 'attendanceRecords'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'attendances' => 'required|array',
            'attendances.*.staff_id' => 'required|exists:staff,id',
            'attendances.*.status' => 'required|in:present,absent,late,leave',
            'attendances.*.leave_start_date' => 'nullable|date',
            'attendances.*.leave_end_date' => 'nullable|date',
        ]);

        $date = $request->date;

        foreach ($request->attendances as $staffId => $data) {
            StaffAttendance::updateOrCreate(
                [
                    'staff_id' => $staffId,
                    'date' => $date,
                ],
                [
                    'status' => $data['status'],
                    'note' => $data['note'] ?? null,
                    'check_in_time' => $data['check_in_time'] ?? null,
                    'check_out_time' => $data['check_out_time'] ?? null,
                    'leave_start_date' => $data['leave_start_date'] ?? null,
                    'leave_end_date' => $data['leave_end_date'] ?? null,
                ]
            );
        }

        return redirect()->route('admin.staff-attendance.index', ['date' => $date])
            ->with('success', 'Staff attendance updated successfully.');
    }

    /**
     * Display monthly report.
     */
    public function report(Request $request)
    {
        $month = $request->input('month', Carbon::now()->month);
        $year = $request->input('year', Carbon::now()->year);

        $staffs = Staff::with([
            'salaries' => function ($q) {
                // Maybe load something else? Not needed for now.
            }
        ])->get();

        // Load attendance for the whole month
        $attendances = StaffAttendance::whereMonth('date', $month)
            ->whereYear('date', $year)
            ->get()
            ->groupBy('staff_id');

        return view('admin.staff_attendance.report', compact('staffs', 'attendances', 'month', 'year'));
    }
}
