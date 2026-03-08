<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\AcademicClass;
use App\Models\Section;
use App\Models\Subject;
use App\Models\Exam;
use App\Models\ExamRoutine;
use App\Models\SeatPlan;
use App\Models\Homework;
use App\Models\HostelMember;
use App\Models\Application;
use App\Models\PaymentMethod;
use App\Models\Student;
use App\Models\Attendance;
use App\Models\Invoice;
use App\Models\BookIssue;

class PortalController extends Controller
{
    // 1. Login Form
    public function loginForm()
    {
        if (Auth::guard('student')->check()) {
            return redirect()->route('portal.dashboard');
        }
        return view('portal.auth.login');
    }

    // 2. Login Logic
    public function login(Request $request)
    {
        $request->validate([
            'registration_id' => 'required',
            'password' => 'required',
        ]);

        if (Auth::guard('student')->attempt(['registration_id' => $request->registration_id, 'password' => $request->password])) {
            return redirect()->route('portal.dashboard');
        }

        return back()->with('error', 'রেজিস্ট্রেশন আইডি বা পাসওয়ার্ড ভুল।');
    }

    // 3. Dashboard
    public function dashboard()
    {
        $student = Auth::guard('student')->user();

        // Stats
        $totalPresent = Attendance::where('student_id', $student->id)->where('status', 'present')->count();
        $totalAbsent = Attendance::where('student_id', $student->id)->where('status', 'absent')->count();
        $totalLate = Attendance::where('student_id', $student->id)->where('status', 'late')->count();

        $dueInvoices = Invoice::where('student_id', $student->id)->where('status', '!=', 'paid')->sum('due_amount');
        $issuedBooks = BookIssue::where('student_id', $student->id)->where('status', 'issued')->count();

        // Hifz Progress (Latest)
        $hifzRecord = \App\Models\HifzProgress::where('student_id', $student->id)->latest()->first();

        // Recent Attendance
        $recentAttendance = Attendance::where('student_id', $student->id)->latest()->take(5)->get();

        // 1. Next Day Class Routine
        $tomorrow = Carbon::tomorrow()->format('l');
        $nextClassRoutine = \App\Models\ClassRoutine::where('academic_class_id', $student->academic_class_id)
            ->where('day', $tomorrow)
            ->with(['subject', 'teacher'])
            ->orderBy('start_time')
            ->get();

        // 2. Upcoming Exam
        $nextExam = ExamRoutine::where('academic_class_id', $student->academic_class_id)
            ->where('date', '>=', Carbon::today())
            ->orderBy('date')
            ->with('subject')
            ->first();

        // 3. Active Notices
        $notices = \App\Models\Notice::where('type', 'info') // Assuming 'info' or check audience
            ->latest()
            ->take(5)
            ->get();

        // 4. Discipline Alerts
        $disciplineAlerts = \App\Models\Notification::where('student_id', $student->id)
            ->where('is_read', false)
            ->whereIn('type', ['reward', 'warning', 'punishment'])
            ->latest()
            ->get();

        return view('portal.dashboard', compact('student', 'totalPresent', 'totalAbsent', 'totalLate', 'dueInvoices', 'issuedBooks', 'recentAttendance', 'hifzRecord', 'nextClassRoutine', 'nextExam', 'notices', 'disciplineAlerts'));
    }

    // 4. Class Routine
    public function routine()
    {
        $student = Auth::guard('student')->user();
        $routines = \App\Models\ClassRoutine::with(['subject', 'teacher'])
            ->where('academic_class_id', $student->academic_class_id)
            ->orderBy('day')
            ->orderBy('start_time')
            ->get()
            ->groupBy('day');

        return view('portal.routine', compact('routines'));
    }

    // 4.1 Discipline
    public function discipline()
    {
        $student = Auth::guard('student')->user();
        $records = \App\Models\Discipline::where('student_id', $student->id)
            ->latest('date')
            ->paginate(15);

        // Mark as read
        \App\Models\Notification::where('student_id', $student->id)
            ->whereIn('type', ['reward', 'warning', 'punishment'])
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return view('portal.discipline', compact('student', 'records'));
    }

    // 5. Exam Results
    public function results(Request $request)
    {
        $student = Auth::guard('student')->user();

        $query = \App\Models\Exam::whereHas('marks', function ($q) use ($student) {
            $q->where('student_id', $student->id);
        });

        if ($request->filled('exam_id')) {
            $query->where('id', $request->exam_id);
        }

        $exams = $query->with([
            'marks' => function ($q) use ($student) {
                $q->where('student_id', $student->id)->with('subject');
            }
        ])->latest()->get();

        $grades = \App\Models\Grade::orderBy('mark_from', 'desc')->get();

        foreach ($exams as $exam) {
            foreach ($exam->marks as $mark) {
                $mark->obtained_mark = $mark->total_mark;

                // Calculate Grade
                $gradeInfo = ['grade_name' => 'F', 'grade_point' => 0.00];
                foreach ($grades as $grade) {
                    if ($mark->total_mark >= $grade->mark_from && $mark->total_mark <= $grade->mark_to) {
                        $gradeInfo = [
                            'grade_name' => $grade->grade_name,
                            'grade_point' => (float) $grade->grade_point,
                        ];
                        break;
                    }
                }
                $mark->grade = $gradeInfo['grade_name'];
                $mark->grade_point = $gradeInfo['grade_point'];
            }
        }

        return view('portal.results', compact('exams'));
    }

    // 6. Payment / Invoices
    public function invoices(Request $request)
    {
        $student = Auth::guard('student')->user();
        $query = Invoice::where('student_id', $student->id)->with('payments');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $invoices = $query->latest()->paginate(10);
        $paymentMethods = PaymentMethod::where('is_active', true)->get();
        // All payment submissions (for history tab)
        $paymentHistory = \App\Models\Payment::where('student_id', $student->id)
            ->with('invoice')->latest()->get();
        // Overdue = from previous months, still unpaid/partial
        $currentMonth = now()->format('F');
        $currentYear = now()->year;
        $overdueInvoices = Invoice::where('student_id', $student->id)
            ->where('status', '!=', 'paid')
            ->where(function ($q) use ($currentMonth, $currentYear) {
                $q->where('year', '<', $currentYear)
                    ->orWhere(function ($q2) use ($currentMonth, $currentYear) {
                        $q2->where('year', $currentYear)->where('month', '!=', $currentMonth);
                    });
            })->get();
        return view('portal.invoices', compact('invoices', 'paymentMethods', 'paymentHistory', 'overdueInvoices'));
    }

    // 7. Exam Routine
    public function examRoutine()
    {
        $student = Auth::guard('student')->user();
        $routines = ExamRoutine::where('academic_class_id', $student->academic_class_id)
            ->with('subject')
            ->orderBy('date')
            ->get();
        return view('portal.exam_routine', compact('routines'));
    }

    // 8. Seat Plan
    public function seatPlan()
    {
        $student = Auth::guard('student')->user();

        // Find seat plan based on roll number range
        $seatPlan = SeatPlan::where('academic_class_id', $student->academic_class_id)
            ->where('start_roll', '<=', $student->roll_no)
            ->where('end_roll', '>=', $student->roll_no)
            ->first();

        return view('portal.seat_plan', compact('seatPlan'));
    }

    // 9. Homework
    public function homework()
    {
        $student = Auth::guard('student')->user();
        $homeworks = Homework::where('class_id', $student->academic_class_id)
            ->where('section_id', $student->section_id)
            ->latest()
            ->paginate(10);
        return view('portal.homework.index', compact('homeworks'));
    }

    // 10. Hostel
    public function hostel()
    {
        $student = Auth::guard('student')->user();
        $hostel = HostelMember::where('student_id', $student->id)->where('is_active', true)->with('room.hostel')->first();
        return view('portal.hostel', compact('hostel'));
    }

    // 11. ID Card
    public function idCard()
    {
        $student = Auth::guard('student')->user();
        $student->load(['academicClass', 'section']);
        $settings = \App\Models\Setting::getAll();
        return view('portal.id_card', compact('student', 'settings'));
    }

    // 12. Applications
    public function applications()
    {
        $student = Auth::guard('student')->user();
        $applications = Application::where('student_id', $student->id)->latest()->get();
        return view('portal.applications.index', compact('applications'));
    }

    // 13. Create Application
    public function createApplication()
    {
        return view('portal.applications.create');
    }

    // 14. Library History
    public function library(Request $request)
    {
        $student = Auth::guard('student')->user();
        $query = BookIssue::with('book')->where('student_id', $student->id);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->whereHas('book', function ($q) use ($request) {
                $q->where('title', 'LIKE', "%{$request->search}%");
            });
        }

        $bookIssues = $query->latest()->get();
        return view('portal.library', compact('bookIssues'));
    }

    // 15. Profile
    public function profile()
    {
        $student = Auth::guard('student')->user();
        return view('portal.profile', compact('student'));
    }

    // 9. Logout
    public function logout()
    {
        Auth::guard('student')->logout();
        return redirect()->route('portal.login');
    }

    // 16. Messages
    public function messages()
    {
        $student = Auth::guard('student')->user();
        $studentId = $student->id;
        $studentType = get_class($student);

        // Get conversations
        $messages = \App\Models\Message::where(function ($q) use ($studentId, $studentType) {
            $q->where('receiver_id', $studentId)->where('receiver_type', $studentType);
        })->orWhere(function ($q) use ($studentId, $studentType) {
            $q->where('sender_id', $studentId)->where('sender_type', $studentType);
        })
            ->with(['sender', 'receiver'])
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy(function ($msg) use ($studentId, $studentType) {
                if ($msg->sender_id == $studentId && $msg->sender_type == $studentType) {
                    return $msg->receiver_type . '_' . $msg->receiver_id;
                }
                return $msg->sender_type . '_' . $msg->sender_id;
            });

        // Get Teachers List
        $teachers = \App\Models\Staff::whereHas('user')->with('user')->get();

        return view('portal.messages', compact('student', 'messages', 'teachers'));
    }

    public function storeMessage(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|integer', // User ID of the teacher
            'message' => 'required',
        ]);

        \App\Models\Message::create([
            'sender_id' => Auth::guard('student')->id(),
            'sender_type' => get_class(Auth::guard('student')->user()),
            'receiver_id' => $request->receiver_id,
            'receiver_type' => 'App\Models\User',
            'message' => $request->message,
        ]);

        return back()->with('success', 'বার্তা পাঠানো হয়েছে।');
    }
    // 17. Scholarship Applications
    public function scholarships()
    {
        $student = Auth::guard('student')->user();
        $applications = \App\Models\ScholarshipApplication::where('student_id', $student->id)
            ->with('scholarship')
            ->latest()
            ->get();

        return view('portal.scholarships.index', compact('applications'));
    }

    public function createScholarship()
    {
        $student = Auth::guard('student')->user();
        // Load guardian info if exists
        $student->load('guardian');
        $scholarships = \App\Models\Scholarship::all();
        return view('portal.scholarships.create', compact('student', 'scholarships'));
    }

    public function storeScholarship(Request $request)
    {
        $request->validate([
            'guardian_name' => 'required|string',
            'guardian_phone' => 'required|string',
            'scholarship_id' => 'required|exists:scholarships,id',
            'amount_requested' => 'required|numeric',
            'reason' => 'required|string',
            'documents.*' => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:2048'
        ]);

        $student = Auth::guard('student')->user();

        // Update or Create Guardian Info linked to Student (Optional but good for data consistency)
        // For now, we just proceed with the application. If needed we can update the student's guardian record.
        // User asked to "take" the number.

        $documents = [];
        if ($request->hasFile('documents')) {
            foreach ($request->file('documents') as $file) {
                $path = $file->store('scholarship_docs', 'public');
                $documents[] = $path;
            }
        }

        \App\Models\ScholarshipApplication::create([
            'student_id' => $student->id,
            'scholarship_id' => $request->scholarship_id,
            'amount_requested' => $request->amount_requested,
            'reason' => $request->reason,
            'status' => 'pending',
            'documents' => $documents,
            // We might want to store the submitted guardian info if the table supports it, 
            // or we assume the admin sees the linked guardian. 
            // Since the user asked to INPUT guardian phone, we should probably save it if the student doesn't have one?
            // Or maybe just trust the linked guardian.
            // Let's rely on the INPUT logic: 
            // The user said: "Student details will give guardian number... then submit"
            // If the application table doesn't have guardian info columns, we might lose this specific input if we don't update the student's guardian or add columns.
            // For now, let's update the Student's Guardian relationship IF it exists, or create one? 
            // Simpler: Just rely on the student->guardian relationship. 
            // BUT, if the user explicitly inputs a DIFFERENT number in the form, we should probably update the Guardian record.
        ]);

        // Update Guardian Phone/Name if provided and different?
        if ($student->guardian) {
            $student->guardian->update([
                'name' => $request->guardian_name,
                'phone' => $request->guardian_phone,
                'occupation' => $request->guardian_profession
            ]);
        }

        return redirect()->route('portal.scholarships')->with('success', 'আবেদন সফলভাবে জমা দেওয়া হয়েছে।');
    }

    // 18. Transport
    public function transport()
    {
        $student = Auth::guard('student')->user();

        $activeApp = \App\Models\TransportApplication::with(['route', 'stop', 'vehicle'])
            ->where('student_id', $student->id)
            ->where('status', 'Approved')
            ->first();

        $pendingApp = \App\Models\TransportApplication::with(['route', 'stop'])
            ->where('student_id', $student->id)
            ->where('status', 'Pending')
            ->first();

        $routes = \App\Models\TransportRoute::where('status', 1)->with('stops')->get();

        return view('portal.transport', compact('activeApp', 'pendingApp', 'routes'));
    }

    public function storeTransport(Request $request)
    {
        $request->validate([
            'transport_route_id' => 'required|exists:transport_routes,id',
            'transport_stop_id' => 'required|exists:transport_stops,id',
            'start_month' => 'required|string|max:50',
        ]);

        $student = Auth::guard('student')->user();

        // Check if already has pending or approved application
        $existing = \App\Models\TransportApplication::where('student_id', $student->id)
            ->whereIn('status', ['Pending', 'Approved'])
            ->first();

        if ($existing) {
            return redirect()->back()->with('error', 'আপনার ইতিমধ্যে একটি সক্রিয় বা অপেক্ষমান আবেদন রয়েছে।');
        }

        \App\Models\TransportApplication::create([
            'student_id' => $student->id,
            'transport_route_id' => $request->transport_route_id,
            'transport_stop_id' => $request->transport_stop_id,
            'start_month' => $request->start_month,
            'application_date' => \Carbon\Carbon::today(),
            'status' => 'Pending',
        ]);

        return redirect()->back()->with('success', 'পরিবহন সুবিধা গ্রহণের আবেদন সফলভাবে জমা দেওয়া হয়েছে।');
    }
}
