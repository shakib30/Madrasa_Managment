<?php
namespace App\Http\Controllers;

use App\Models\Guardian;
use App\Models\Student;
use App\Models\Attendance;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Validation;
use App\Models\Notification;
use App\Models\DailyActivity;
use App\Models\Exam;
use App\Models\Mark;
use App\Models\LeaveApplication;
use App\Models\ContactMessage;
use Carbon\Carbon;
use App\Models\PaymentMethod;
use App\Models\Payment;

class GuardianController extends Controller
{
    // Admin: manage guardians
    public function index(Request $request)
    {
        $query = Guardian::withCount('students')->latest();

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('phone', 'LIKE', "%{$search}%");
            });
        }

        $guardians = $query->paginate(25);
        return view('admin.guardians.index', compact('guardians'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|unique:guardians,phone',
            'password' => 'required|string|min:4',
        ]);

        $guardian = Guardian::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'relation' => $request->relation ?? 'father',
            'occupation' => $request->occupation,
            'address' => $request->address,
        ]);

        if ($request->linked_student_id) {
            $student = Student::find($request->linked_student_id);
            if ($student) {
                $student->update(['guardian_id' => $guardian->id]);
            }
        }

        return redirect()->back()->with('success', 'গার্ডিয়ান সফলভাবে যোগ করা হয়েছে।');
    }

    public function destroy($id)
    {
        Guardian::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'গার্ডিয়ান মুছে ফেলা হয়েছে।');
    }

    public function show($id)
    {
        $guardian = Guardian::with('students.academicClass', 'students.section')->findOrFail($id);
        return view('admin.guardians.show', compact('guardian'));
    }

    public function edit($id)
    {
        $guardian = Guardian::findOrFail($id);
        return view('admin.guardians.edit', compact('guardian'));
    }

    public function update(Request $request, $id)
    {
        $guardian = Guardian::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|unique:guardians,phone,' . $id,
        ]);

        $guardian->update([
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'relation' => $request->relation,
            'occupation' => $request->occupation,
            'address' => $request->address,
        ]);

        return redirect()->route('admin.guardians.index')->with('success', 'তথ্য আপডেট করা হয়েছে।');
    }

    // Guardian Portal
    public function loginForm()
    {
        return view('guardian.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'phone' => 'required',
            'password' => 'required',
        ]);

        if (Auth::guard('guardian')->attempt(['phone' => $request->phone, 'password' => $request->password])) {
            return redirect()->route('guardian.dashboard');
        }

        return back()->withErrors(['phone' => 'ফোন নম্বর বা পাসওয়ার্ড সঠিক নয়।']);
    }

    public function logout()
    {
        Auth::guard('guardian')->logout();
        return redirect()->route('guardian.login');
    }

    public function dashboard(Request $request)
    {
        $guardian = Auth::guard('guardian')->user();
        $students = Student::where('guardian_id', $guardian->id)->with('academicClass', 'section')->get();

        if ($students->isEmpty()) {
            return view('guardian.dashboard', compact('guardian', 'students'));
        }

        $studentId = $request->student_id ?? $students->first()->id;
        $selectedStudent = $students->where('id', $studentId)->first();

        if (!$selectedStudent) {
            return redirect()->route('guardian.dashboard');
        }

        // Stats Logic

        // 1. Attendance (Current Month)
        $currentMonth = now()->month;
        $attendanceQuery = Attendance::where('student_id', $selectedStudent->id)
            ->whereMonth('attendance_date', $currentMonth);
        $presentCount = (clone $attendanceQuery)->where('status', 'present')->count();
        $absentCount = (clone $attendanceQuery)->where('status', 'absent')->count();

        // 2. Financials (Total Due)
        $totalDue = Invoice::where('student_id', $selectedStudent->id)
            ->where('status', '!=', 'paid')
            ->sum('total_amount');

        // 3. Recent Hifz Activity
        $hifzUpdate = DailyActivity::where('student_id', $selectedStudent->id)
            ->where('type', 'hifz')
            ->latest('date')
            ->first();

        // 4. Global Notices
        $notices = Notification::where('is_global', true)
            ->latest()
            ->take(5)
            ->get();

        // 5. Discipline Alerts
        $disciplineAlerts = Notification::where('guardian_id', $guardian->id)
            ->where('is_read', false)
            ->whereIn('type', ['reward', 'warning', 'punishment'])
            ->latest()
            ->get();

        return view('guardian.dashboard', compact(
            'guardian',
            'students',
            'selectedStudent',
            'presentCount',
            'absentCount',
            'totalDue',
            'hifzUpdate',
            'notices',
            'disciplineAlerts'
        ));
    }

    public function childDetails($studentId)
    {
        $guardian = Auth::guard('guardian')->user();
        $student = Student::where('id', $studentId)->where('guardian_id', $guardian->id)->with('academicClass', 'section')->firstOrFail();

        // Recent attendance
        $attendance = Attendance::where('student_id', $student->id)->latest('attendance_date')->take(30)->get();
        // Recent invoices
        $invoices = Invoice::where('student_id', $student->id)->latest('invoice_date')->take(10)->get();

        return view('guardian.child-details', compact('student', 'attendance', 'invoices'));
    }
    public function examResults(Request $request)
    {
        $guardian = Auth::guard('guardian')->user();
        $students = Student::where('guardian_id', $guardian->id)->get();

        if ($students->isEmpty()) {
            return redirect()->route('guardian.dashboard');
        }

        $studentId = $request->student_id ?? $students->first()->id;
        $selectedStudent = $students->where('id', $studentId)->firstOrFail();

        // Get exams participated by student
        $exams = Exam::whereHas('marks', function ($q) use ($selectedStudent) {
            $q->where('student_id', $selectedStudent->id);
        })->latest('start_date')->get();

        $selectedExam = null;
        $marks = collect();
        $obtainedMarks = 0;

        if ($exams->isNotEmpty()) {
            $examId = $request->exam_id ?? $exams->first()->id;
            $selectedExam = $exams->where('id', $examId)->first();

            if ($selectedExam) {
                $marks = Mark::where('student_id', $selectedStudent->id)
                    ->where('exam_id', $selectedExam->id)
                    ->with('subject')
                    ->get();

                $obtainedMarks = $marks->sum('total_mark');
            }
        }

        return view('guardian.results', compact('guardian', 'students', 'selectedStudent', 'exams', 'selectedExam', 'marks', 'obtainedMarks'));
    }

    public function attendance(Request $request)
    {
        $guardian = Auth::guard('guardian')->user();
        $students = Student::where('guardian_id', $guardian->id)->get();

        if ($students->isEmpty()) {
            return redirect()->route('guardian.dashboard');
        }

        $studentId = $request->student_id ?? $students->first()->id;
        $selectedStudent = $students->where('id', $studentId)->firstOrFail();

        $currentMonth = $request->month ? Carbon::parse($request->month) : now();

        $attendanceData = Attendance::where('student_id', $selectedStudent->id)
            ->whereMonth('attendance_date', $currentMonth->month)
            ->whereYear('attendance_date', $currentMonth->year)
            ->get()
            ->keyBy('attendance_date'); // Key by date for easy lookup

        // Calculate Summary for selected month
        $presentCount = $attendanceData->where('status', 'present')->count();
        $absentCount = $attendanceData->where('status', 'absent')->count();
        $lateCount = $attendanceData->where('status', 'late')->count();

        $leaveApplications = LeaveApplication::where('student_id', $selectedStudent->id)->latest()->paginate(5);

        return view('guardian.attendance', compact('guardian', 'students', 'selectedStudent', 'attendanceData', 'currentMonth', 'leaveApplications', 'presentCount', 'absentCount', 'lateCount'));
    }

    public function applyLeave(Request $request)
    {
        $request->validate([
            'student_id' => 'required',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required'
        ]);

        $guardian = Auth::guard('guardian')->user();
        $student = Student::where('id', $request->student_id)->where('guardian_id', $guardian->id)->firstOrFail();

        LeaveApplication::create([
            'guardian_id' => $guardian->id,
            'student_id' => $student->id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'reason' => $request->reason,
            'status' => 'pending'
        ]);

        return back()->with('success', 'ছুটির আবেদন জমা দেওয়া হয়েছে।');
    }

    public function financials(Request $request)
    {
        $guardian = Auth::guard('guardian')->user();
        $students = Student::where('guardian_id', $guardian->id)->get();

        if ($students->isEmpty()) {
            return redirect()->route('guardian.dashboard');
        }

        $studentId = $request->student_id ?? $students->first()->id;
        $selectedStudent = $students->where('id', $studentId)->firstOrFail();

        $invoices = Invoice::where('student_id', $selectedStudent->id)->with('payments')->latest()->get();
        $totalDue = $invoices->where('status', '!=', 'paid')->sum('total_amount');
        $paymentMethods = PaymentMethod::where('is_active', true)->get();
        $paymentHistory = \App\Models\Payment::where('student_id', $selectedStudent->id)
            ->with('invoice')->latest()->get();

        // Overdue = from previous months, still unpaid/partial
        $currentMonth = now()->format('F');
        $currentYear = now()->year;
        $overdueInvoices = Invoice::where('student_id', $selectedStudent->id)
            ->where('status', '!=', 'paid')
            ->where(function ($q) use ($currentMonth, $currentYear) {
                $q->where('year', '<', $currentYear)
                    ->orWhere(function ($q2) use ($currentMonth, $currentYear) {
                        $q2->where('year', $currentYear)->where('month', '!=', $currentMonth);
                    });
            })->get();

        return view('guardian.financials', compact('guardian', 'students', 'selectedStudent', 'invoices', 'totalDue', 'paymentMethods', 'paymentHistory', 'overdueInvoices'));
    }

    public function tarbiyah(Request $request)
    {
        $guardian = Auth::guard('guardian')->user();
        $students = Student::where('guardian_id', $guardian->id)->get();
        if ($students->isEmpty())
            return redirect()->route('guardian.dashboard');

        $studentId = $request->student_id ?? $students->first()->id;
        $selectedStudent = $students->where('id', $studentId)->firstOrFail();

        $date = $request->date ? Carbon::parse($request->date) : now();

        $activities = DailyActivity::where('student_id', $selectedStudent->id)
            ->whereDate('date', $date)
            ->get();

        return view('guardian.tarbiyah', compact('guardian', 'students', 'selectedStudent', 'date', 'activities'));
    }

    public function communication()
    {
        $guardian = Auth::guard('guardian')->user();
        $messages = ContactMessage::where('guardian_id', $guardian->id)->latest()->get();
        return view('guardian.communication', compact('guardian', 'messages'));
    }

    public function communicationStore(Request $request)
    {
        $request->validate([
            'subject' => 'required',
            'message' => 'required'
        ]);

        ContactMessage::create([
            'guardian_id' => Auth::guard('guardian')->id(),
            'subject' => $request->subject,
            'message' => $request->message,
            'status' => 'unread'
        ]);

        return back()->with('success', 'আপনার বার্তা পাঠানো হয়েছে।');
    }

    public function profile()
    {
        $guardian = Auth::guard('guardian')->user();
        $studentCount = Student::where('guardian_id', $guardian->id)->count();
        return view('guardian.profile', compact('guardian', 'studentCount'));
    }

    public function profileUpdate(Request $request)
    {
        $request->validate([
            'password' => 'required|confirmed|min:6'
        ]);

        $guardian = Auth::guard('guardian')->user();
        $guardian->password = Hash::make($request->password);
        $guardian->save();

        return back()->with('success', 'পাসওয়ার্ড সফলভাবে পরিবর্তন করা হয়েছে।');
    }

    public function routine(Request $request)
    {
        $guardian = Auth::guard('guardian')->user();
        $students = Student::where('guardian_id', $guardian->id)->get();
        if ($students->isEmpty())
            return redirect()->route('guardian.dashboard');

        $studentId = $request->student_id ?? $students->first()->id;
        $selectedStudent = $students->where('id', $studentId)->firstOrFail();

        // Assuming ClassRoutine model exists and linked to class/section
        // For now, fetching generic routine for the class
        $routines = \App\Models\ClassRoutine::where('academic_class_id', $selectedStudent->academic_class_id)
            ->where('section_id', $selectedStudent->section_id)
            ->get()
            ->groupBy('day');

        return view('guardian.routine', compact('guardian', 'students', 'selectedStudent', 'routines'));
    }

    public function calendar()
    {
        $guardian = Auth::guard('guardian')->user();
        return view('guardian.calendar', compact('guardian'));
    }

    public function calendarEvents()
    {
        $events = \App\Models\AcademicCalendar::all()->map(function ($e) {
            return [
                'title' => $e->title,
                'start' => $e->start_date,
                'end' => $e->end_date ? Carbon::parse($e->end_date)->addDay()->format('Y-m-d') : $e->start_date, // FullCalendar exclusive end date
                'color' => $e->type == 'holiday' ? '#ef4444' : '#3b82f6',
                'allDay' => true
            ];
        });
        return response()->json($events);
    }

    public function hifzProgress(Request $request)
    {
        $guardian = Auth::guard('guardian')->user();
        $students = Student::where('guardian_id', $guardian->id)->get();

        if ($students->isEmpty()) {
            return redirect()->route('guardian.dashboard');
        }

        $studentId = $request->student_id ?? $students->first()->id;
        $selectedStudent = $students->where('id', $studentId)->firstOrFail();

        $records = DailyActivity::where('student_id', $selectedStudent->id)
            ->where('type', 'hifz')
            ->latest('date')
            ->paginate(15);

        return view('guardian.hifz', compact('guardian', 'students', 'selectedStudent', 'records'));
    }

    public function notices()
    {
        $guardian = Auth::guard('guardian')->user();
        $notices = Notification::where('is_global', true)->latest()->paginate(10);
        return view('guardian.notices', compact('guardian', 'notices'));
    }

    public function discipline(Request $request)
    {
        $guardian = Auth::guard('guardian')->user();
        $students = Student::where('guardian_id', $guardian->id)->get();

        if ($students->isEmpty()) {
            return redirect()->route('guardian.dashboard');
        }

        $studentId = $request->student_id ?? $students->first()->id;
        $selectedStudent = $students->where('id', $studentId)->firstOrFail();

        $records = \App\Models\Discipline::where('student_id', $selectedStudent->id)
            ->latest('date')
            ->paginate(15);

        // Mark as read
        \App\Models\Notification::where('guardian_id', $guardian->id)
            ->whereIn('type', ['reward', 'warning', 'punishment'])
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return view('guardian.discipline', compact('guardian', 'students', 'selectedStudent', 'records'));
    }

    public function teacherMessages()
    {
        $guardian = Auth::guard('guardian')->user();
        $guardianId = $guardian->id;
        $guardianType = get_class($guardian);

        // Get conversations
        $messages = \App\Models\Message::where(function ($q) use ($guardianId, $guardianType) {
            $q->where('receiver_id', $guardianId)->where('receiver_type', $guardianType);
        })->orWhere(function ($q) use ($guardianId, $guardianType) {
            $q->where('sender_id', $guardianId)->where('sender_type', $guardianType);
        })
            ->with(['sender', 'receiver'])
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy(function ($msg) use ($guardianId, $guardianType) {
                if ($msg->sender_id == $guardianId && $msg->sender_type == $guardianType) {
                    return $msg->receiver_type . '_' . $msg->receiver_id;
                }
                return $msg->sender_type . '_' . $msg->sender_id;
            });

        // Get Teachers List (Staff linked to User)
        // Assuming we want to show all teachers
        $teachers = \App\Models\Staff::whereHas('user')->with('user')->get();

        return view('guardian.teacher_messages', compact('guardian', 'messages', 'teachers'));
    }

    public function storeTeacherMessage(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|integer', // User ID of the teacher
            'message' => 'required',
        ]);

        \App\Models\Message::create([
            'sender_id' => Auth::guard('guardian')->id(),
            'sender_type' => get_class(Auth::guard('guardian')->user()),
            'receiver_id' => $request->receiver_id,
            'receiver_type' => 'App\Models\User', // Always sending to a User (Teacher/Staff)
            'message' => $request->message,
        ]);

        return back()->with('success', 'বার্তা পাঠানো হয়েছে।');
    }

    public function transport(Request $request)
    {
        $guardian = Auth::guard('guardian')->user();
        $students = Student::where('guardian_id', $guardian->id)->get();

        if ($students->isEmpty()) {
            return redirect()->route('guardian.dashboard');
        }

        $studentId = $request->student_id ?? $students->first()->id;
        $selectedStudent = $students->where('id', $studentId)->firstOrFail();

        $activeApp = \App\Models\TransportApplication::with(['route', 'stop', 'vehicle'])
            ->where('student_id', $selectedStudent->id)
            ->where('status', 'Approved')
            ->first();

        $pendingApp = \App\Models\TransportApplication::with(['route', 'stop'])
            ->where('student_id', $selectedStudent->id)
            ->where('status', 'Pending')
            ->first();

        $routes = \App\Models\TransportRoute::where('status', 1)->with('stops')->get();

        return view('guardian.transport', compact('guardian', 'students', 'selectedStudent', 'activeApp', 'pendingApp', 'routes'));
    }

    public function storeTransport(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'transport_route_id' => 'required|exists:transport_routes,id',
            'transport_stop_id' => 'required|exists:transport_stops,id',
            'start_month' => 'required|string|max:50',
        ]);

        $guardian = Auth::guard('guardian')->user();

        // Ensure the student belongs to this guardian
        $student = Student::where('id', $request->student_id)->where('guardian_id', $guardian->id)->firstOrFail();

        // Check if already has pending or approved application
        $existing = \App\Models\TransportApplication::where('student_id', $student->id)
            ->whereIn('status', ['Pending', 'Approved'])
            ->first();

        if ($existing) {
            return redirect()->back()->with('error', 'এই শিক্ষার্থীর ইতিমধ্যে একটি সক্রিয় বা অপেক্ষমান আবেদন রয়েছে।');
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

    // Guardian submitting payment proof for child's invoice
    public function storePayment(Request $request)
    {
        $request->validate([
            'invoice_id' => 'required|exists:invoices,id',
            'amount' => 'required|numeric|min:1',
            'payment_method' => 'required|string',
            'transaction_id' => 'required|string',
            'proof_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $guardian = Auth::guard('guardian')->user();

        // Find the student who owns this invoice and belongs to this guardian
        $invoice = Invoice::findOrFail($request->invoice_id);
        $student = Student::where('id', $invoice->student_id)
            ->where('guardian_id', $guardian->id)
            ->firstOrFail();

        $proof_image = null;
        if ($request->hasFile('proof_image')) {
            $proof_image = $request->file('proof_image')->store('payment_proofs', 'public');
        }

        Payment::create([
            'student_id' => $student->id,
            'invoice_id' => $request->invoice_id,
            'amount' => $request->amount,
            'payment_method' => $request->payment_method,
            'transaction_id' => $request->transaction_id,
            'proof_image' => $proof_image,
            'status' => 'pending',
        ]);

        return redirect()->back()->with('success', 'পেমেন্ট তথ্য সফলভাবে জমা দেওয়া হয়েছে। কর্তৃপক্ষের অনুমোদনের পর ইনভয়েস আপডেট হবে।');
    }
}
