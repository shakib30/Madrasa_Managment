<?php
namespace App\Http\Controllers;
use App\Models\Attendance;
use App\Models\Student;
use App\Models\AcademicClass;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Section;
use App\Models\Subject;
use App\Services\SmsService;
use App\Models\Setting;

class AttendanceController extends Controller
{
    // --- For Taking Attendance ---

    public function create()
    {
        $user = Auth::user();
        $classes = collect();

        if ($user->hasRole('Admin')) {
            $classes = AcademicClass::where('status', 1)->get();
        } elseif ($user->hasRole('Teacher')) {
            // শিক্ষক যেসব ক্লাসে অ্যাসাইন করা আছে
            $assignedClassIds = DB::table('teacher_assignments')
                ->where('teacher_id', $user->id)
                ->pluck('academic_class_id');

            $classes = AcademicClass::whereIn('id', $assignedClassIds)->where('status', 1)->get();
        }

        return view('attendance.create', compact('classes'));
    }

    // সাবজেক্ট লোড করার জন্য নতুন API মেথড (বা create পেজে ব্যবহার করার জন্য)
    // এটি আমরা ভিউ ফাইলে AJAX দিয়ে হ্যান্ডেল করব

    public function getStudentsForAttendance(Request $request)
    {
        $request->validate([
            'class_id' => 'required',
            'section_id' => 'required',
            'date' => 'required'
        ]);

        $subjectId = $request->subject_id; // Nullable
        $user = Auth::user();

        // --- সিকিউরিটি চেক ---
        if (!$user->hasRole('Admin')) {
            $query = DB::table('teacher_assignments')
                ->where('teacher_id', $user->id)
                ->where('academic_class_id', $request->class_id)
                ->where('section_id', $request->section_id);

            // যদি সাবজেক্ট আইডি থাকে, চেক করো ওই সাবজেক্টে অ্যাসাইন কিনা
            if ($subjectId) {
                $query->where('subject_id', $subjectId);
            }
            // যদি সাবজেক্ট না থাকে (জেনারেল হাজিরা), চেক করো তিনি ক্লাস টিচার কিনা (subject_id = NULL assignment)
            else {
                $query->whereNull('subject_id');
            }

            if (!$query->exists()) {
                return response()->json(['error' => 'এই সাবজেক্ট বা জেনারেল হাজিরা নেওয়ার অনুমতি আপনার নেই।'], 403);
            }
        }

        // ছাত্র আনা
        $students = Student::where('academic_class_id', $request->class_id)
            ->where('section_id', $request->section_id)
            ->where('status', 1)
            ->orderBy('roll_no')
            ->get(['id', 'name', 'roll_no']);

        // হাজিরা চেক করা
        $attendanceQuery = Attendance::where('academic_class_id', $request->class_id)
            ->where('section_id', $request->section_id)
            ->where('attendance_date', $request->date);

        if ($subjectId) {
            $attendanceQuery->where('subject_id', $subjectId);
        } else {
            $attendanceQuery->whereNull('subject_id');
        }

        $existingAttendance = $attendanceQuery->pluck('status', 'student_id');

        return response()->json([
            'students' => $students,
            'attendance' => $existingAttendance
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'attendances' => 'required|array',
            'attendance_date' => 'required|date',
            'academic_class_id' => 'required',
            'section_id' => 'required',
            'subject_id' => 'nullable', // সাবজেক্ট আইডি অপশনাল
        ]);

        foreach ($request->attendances as $studentId => $status) {
            $attendance = Attendance::updateOrCreate(
                [
                    'student_id' => $studentId,
                    'attendance_date' => $request->attendance_date,
                    'subject_id' => $request->subject_id, // সাবজেক্ট অনুযায়ী ইউনিক হবে
                ],
                [
                    'academic_class_id' => $request->academic_class_id,
                    'section_id' => $request->section_id,
                    'status' => $status,
                ]
            );

            // Send SMS if student is marked Absent
            if ($status === 'Absent' && Setting::get('sms_is_active', '0') === '1' && $attendance->wasRecentlyCreated) {
                $student = Student::find($studentId);
                // Assume guardian phone is stored in the student or related guardian model. Adjust if needed.
                // Assuming student model has a direct phone number or guardian's phone for now.
                $phone = $student->phone ?? ($student->guardian ? $student->guardian->phone : null);

                if ($phone) {
                    $dateFormatted = Carbon::parse($request->attendance_date)->format('d M, Y');
                    $message = "সম্মানিত অভিভাবক, আপনার সন্তান {$student->name} আজ ({$dateFormatted}) মাদ্রাসায় অনুপস্থিত। - " . Setting::get('site_name');
                    SmsService::sendSms($phone, $message);
                }
            }
        }

        return response()->json(['success' => 'হাজিরা সফলভাবে সেভ হয়েছে।']);
    }

    // হাজিরা রিপোর্ট পেজ (View Report)
    public function index(Request $request)
    {
        $user = Auth::user();
        $perPage = $request->input('per_page', 20);
        $classes = AcademicClass::where('status', 1)->get();
        $class_id = $request->input('academic_class_id');
        $section_id = $request->input('section_id');
        $subject_id = $request->input('subject_id');
        $status = $request->input('status');
        $start_date = $request->input('start_date');
        $end_date = $request->input('end_date');
        $date = $request->input('date');

        // কুয়েরি বিল্ড করা
        $query = Attendance::with(['student', 'academicClass', 'section', 'subject']);

        // --- টিচার এক্সেস কন্ট্রোল ---
        if ($user->hasRole('Teacher')) {
            $assignedClassIds = DB::table('teacher_assignments')
                ->where('teacher_id', $user->id)
                ->pluck('academic_class_id');
            $query->whereIn('academic_class_id', $assignedClassIds);
        }

        // --- ফিল্টার লজিক ---
        if ($start_date && $end_date) {
            $query->whereBetween('attendance_date', [$start_date, $end_date]);
        } elseif ($start_date) {
            $query->where('attendance_date', $start_date);
        } elseif ($date) {
            $query->where('attendance_date', $date);
        } else {
            // Default to today if no date filter provided
            $query->where('attendance_date', date('Y-m-d'));
        }

        if ($class_id) {
            $query->where('academic_class_id', $class_id);
        }

        if ($section_id) {
            $query->where('section_id', $section_id);
        }

        if ($status) {
            $query->where('status', $status);
        }

        if ($subject_id) {
            $query->where('subject_id', $subject_id);
        }

        $attendances = $query->latest('attendance_date')->paginate($perPage)->withQueryString();

        // Required variables for view
        $sections = Section::when($class_id, fn($q) => $q->where('academic_class_id', $class_id))->get();
        $subjects = Subject::when($class_id, fn($q) => $q->where('academic_class_id', $class_id))->get();

        return view('attendance.report', compact('attendances', 'date', 'classes', 'sections', 'subjects', 'class_id', 'section_id', 'subject_id', 'status', 'start_date', 'end_date'));
    }


    // সাবজেক্ট লোড করার জন্য নতুন মেথড (টিচার ফিল্টার সহ)
    public function getSubjects(Request $request, $classId)
    {
        $user = Auth::user();
        $sectionId = $request->section_id; // সেকশন আইডিও লাগতে পারে ফিল্টারিং এর জন্য

        $subjects = Subject::where('academic_class_id', $classId)->where('status', 1)->get();
        $canTakeGeneralAttendance = false;

        if ($user->hasRole('Teacher')) {
            // ১. টিচার কোন কোন সাবজেক্টে অ্যাসাইনড?
            $assignedSubjectIds = DB::table('teacher_assignments')
                ->where('teacher_id', $user->id)
                ->where('academic_class_id', $classId)
                ->when($sectionId, function ($q) use ($sectionId) {
                    return $q->where('section_id', $sectionId);
                })
                ->whereNotNull('subject_id')
                ->pluck('subject_id')
                ->toArray();

            // ২. টিচার কি এই ক্লাসের জেনারেল/ক্লাস টিচার? (subject_id IS NULL)
            $isClassTeacher = DB::table('teacher_assignments')
                ->where('teacher_id', $user->id)
                ->where('academic_class_id', $classId)
                ->when($sectionId, function ($q) use ($sectionId) {
                    return $q->where('section_id', $sectionId);
                })
                ->whereNull('subject_id')
                ->exists();

            $canTakeGeneralAttendance = $isClassTeacher;

            // সাবজেক্ট ফিল্টার করা (শুধু অ্যাসাইন করা সাবজেক্ট দেখাবে)
            $subjects = $subjects->whereIn('id', $assignedSubjectIds)->values(); // values() to reset keys
        } else {
            // অ্যাডমিন সব পারে
            $canTakeGeneralAttendance = true;
        }

        return response()->json([
            'subjects' => $subjects,
            'can_take_general_attendance' => $canTakeGeneralAttendance
        ]);
    }
}