<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class PasswordManagementController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:password-reset-manage');
    }

    /**
     * Display password management dashboard
     */
    public function index()
    {
        return view('password-management.index');
    }

    /**
     * Search for students
     */
    public function searchStudent(Request $request)
    {
        $query = $request->input('query');

        if (empty($query)) {
            return response()->json([]);
        }

        $students = Student::with(['academicClass', 'section'])
            ->where(function ($q) use ($query) {
                $q->where('roll_no', 'LIKE', "%{$query}%")
                    ->orWhere('registration_id', 'LIKE', "%{$query}%")
                    ->orWhere('name', 'LIKE', "%{$query}%");
            })
            ->limit(10)
            ->get()
            ->map(function ($student) {
                return [
                    'id' => $student->id,
                    'roll_no' => $student->roll_no,
                    'registration_id' => $student->registration_id,
                    'name' => $student->name,
                    'class' => $student->academicClass ? $student->academicClass->name : 'N/A',
                    'section' => $student->section ? $student->section->name : 'N/A',
                    'has_password' => !empty($student->password),
                ];
            });

        return response()->json($students);
    }

    /**
     * Set or reset student password
     */
    public function setStudentPassword(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $student = Student::findOrFail($validated['student_id']);
        $student->password = Hash::make($validated['password']);
        $student->save();

        return response()->json([
            'success' => true,
            'message' => 'পাসওয়ার্ড সফলভাবে সেট করা হয়েছে।',
            'student' => [
                'roll_no' => $student->roll_no,
                'name' => $student->name,
            ]
        ]);
    }

    /**
     * Generate random password
     */
    public function generatePassword()
    {
        // Generate 8 character password with letters and numbers
        $password = Str::random(4) . rand(1000, 9999);

        return response()->json([
            'password' => $password
        ]);
    }
    public function searchGuardian(Request $request)
    {
        $query = $request->input('query');

        if (empty($query)) {
            return response()->json([]);
        }

        $guardians = \App\Models\Guardian::where('name', 'LIKE', "%{$query}%")
            ->orWhere('phone', 'LIKE', "%{$query}%")
            ->limit(10)
            ->get()
            ->map(function ($g) {
                return [
                    'id' => $g->id,
                    'name' => $g->name,
                    'phone' => $g->phone,
                    'relation' => $g->relation,
                    'has_password' => !empty($g->password),
                ];
            });

        return response()->json($guardians);
    }

    public function setGuardianPassword(Request $request)
    {
        $validated = $request->validate([
            'guardian_id' => 'required|exists:guardians,id',
            'password' => 'required|string|min:4|confirmed',
        ]);

        $guardian = \App\Models\Guardian::findOrFail($validated['guardian_id']);
        $guardian->password = Hash::make($validated['password']);
        $guardian->save();

        return response()->json([
            'success' => true,
            'message' => 'পাসওয়ার্ড সফলভাবে সেট করা হয়েছে।',
            'guardian' => [
                'name' => $guardian->name,
                'phone' => $guardian->phone,
            ]
        ]);
    }

    /**
     * Search for staff members (by name, email, designation)
     */
    public function searchStaff(Request $request)
    {
        $query = $request->input('query');

        if (empty($query)) {
            return response()->json([]);
        }

        $staffList = \App\Models\Staff::with('user')
            ->whereHas('user', function ($q) use ($query) {
                $q->where('name', 'LIKE', "%{$query}%")
                    ->orWhere('email', 'LIKE', "%{$query}%");
            })
            ->orWhere('designation', 'LIKE', "%{$query}%")
            ->orWhere('phone', 'LIKE', "%{$query}%")
            ->limit(10)
            ->get()
            ->map(function ($staff) {
                return [
                    'id' => $staff->id,
                    'user_id' => $staff->user_id,
                    'name' => $staff->user ? $staff->user->name : 'N/A',
                    'email' => $staff->user ? $staff->user->email : 'N/A',
                    'designation' => $staff->designation ?? '',
                    'phone' => $staff->phone ?? '',
                    'has_password' => !empty($staff->user?->password),
                ];
            });

        return response()->json($staffList);
    }

    /**
     * Reset staff password (resets the user account password)
     */
    public function setStaffPassword(Request $request)
    {
        $validated = $request->validate([
            'staff_id' => 'required|exists:staff,id',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $staff = \App\Models\Staff::with('user')->findOrFail($validated['staff_id']);

        if (!$staff->user) {
            return response()->json(['success' => false, 'message' => 'User account not found.'], 404);
        }

        $staff->user->password = Hash::make($validated['password']);
        $staff->user->save();

        return response()->json([
            'success' => true,
            'message' => 'পাসওয়ার্ড সফলভাবে রিসেট করা হয়েছে।',
            'staff' => [
                'name' => $staff->user->name,
                'designation' => $staff->designation ?? '',
            ]
        ]);
    }
}
