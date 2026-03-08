<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Staff;
use App\Models\StaffAttendance;
use App\Models\Salary;
use App\Models\Notice;

class TeacherPortalController extends Controller
{
    private function getStaff()
    {
        return Staff::where('user_id', Auth::id())->firstOrFail();
    }

    public function myAttendance()
    {
        $staff = $this->getStaff();
        $attendances = StaffAttendance::where('staff_id', $staff->id)
            ->orderBy('date', 'desc')
            ->paginate(15);

        // Calculate stats for current month
        $currentMonth = now()->month;
        $present = StaffAttendance::where('staff_id', $staff->id)
            ->whereMonth('date', $currentMonth)
            ->where('status', 'present')
            ->count();
        $absent = StaffAttendance::where('staff_id', $staff->id)
            ->whereMonth('date', $currentMonth)
            ->where('status', 'absent')
            ->count();
        $late = StaffAttendance::where('staff_id', $staff->id)
            ->whereMonth('date', $currentMonth)
            ->where('status', 'late')
            ->count();
        $leave = StaffAttendance::where('staff_id', $staff->id)
            ->whereMonth('date', $currentMonth)
            ->where('status', 'leave')
            ->count();

        return view('teacher.attendance', compact('attendances', 'present', 'absent', 'late', 'leave'));
    }

    public function mySalary()
    {
        $staff = $this->getStaff();
        $salaries = Salary::where('staff_id', $staff->id)
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->paginate(12);

        return view('teacher.salary', compact('salaries'));
    }

    public function notices()
    {
        // Fetch notices for 'all' or 'teacher' or 'staff'
        $notices = Notice::whereIn('audience', ['all', 'teacher', 'staff'])
            ->orderBy('published_at', 'desc')
            ->paginate(10);

        return view('teacher.notices', compact('notices'));
    }

    public function profile()
    {
        $staff = Staff::where('user_id', Auth::id())->with('user')->first();
        if (!$staff) {
            return redirect()->route('dashboard')->with('error', 'Staff profile not found.');
        }
        return view('teacher.profile', compact('staff'));
    }

    public function messages()
    {
        $user = Auth::user();
        $userId = $user->id;
        $userType = get_class($user);

        // Get all messages where auth user is sender OR receiver
        $messages = \App\Models\Message::where(function ($q) use ($userId, $userType) {
            $q->where('receiver_id', $userId)->where('receiver_type', $userType);
        })->orWhere(function ($q) use ($userId, $userType) {
            $q->where('sender_id', $userId)->where('sender_type', $userType);
        })
            ->with(['sender', 'receiver'])
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy(function ($msg) use ($userId, $userType) {
                // Group by the OTHER party
                if ($msg->sender_id == $userId && $msg->sender_type == $userType) {
                    return $msg->receiver_type . '_' . $msg->receiver_id;
                }
                return $msg->sender_type . '_' . $msg->sender_id;
            });

        // Get unread count
        $unreadCount = \App\Models\Message::where('receiver_id', $userId)
            ->where('receiver_type', $userType)
            ->whereNull('read_at')
            ->count();

        // Get lists for dropdowns
        $students = \App\Models\Student::select('id', 'name', 'roll_no')->get(); // Optimize if too many
        $guardians = \App\Models\Guardian::select('id', 'name', 'phone')->get();
        // $users = \App\Models\User::where('id', '!=', $userId)->select('id', 'name')->get(); // If needed

        return view('teacher.messages', compact('messages', 'unreadCount', 'students', 'guardians'));
    }

    public function sendMessage(Request $request)
    {
        $request->validate([
            'recipient_type' => 'required|in:student,guardian,user',
            'receiver_id' => 'required|integer',
            'message' => 'required',
        ]);

        $receiverType = match ($request->recipient_type) {
            'student' => \App\Models\Student::class,
            'guardian' => \App\Models\Guardian::class,
            default => \App\Models\User::class,
        };

        // verify receiver exists
        if (!$receiverType::find($request->receiver_id)) {
            return back()->with('error', 'Recipient not found.');
        }

        \App\Models\Message::create([
            'sender_id' => Auth::id(),
            'sender_type' => get_class(Auth::user()),
            'receiver_id' => $request->receiver_id,
            'receiver_type' => $receiverType,
            'message' => $request->message,
        ]);

        return back()->with('success', 'বার্তা পাঠানো হয়েছে।');
    }
    public function discipline(Request $request)
    {
        $staff = $this->getStaff();

        // Fetch classes assigned to this teacher (or all if no strict assignment logic yet)
        // For now, let's fetch all classes/sections to allow reporting
        $classes = \App\Models\AcademicClass::all();
        $sections = \App\Models\Section::all();

        // Recent records added by this teacher
        $records = \App\Models\Discipline::where('recorded_by', Auth::id())
            ->latest()
            ->paginate(15);

        return view('teacher.discipline', compact('classes', 'sections', 'records'));
    }

    public function storeDiscipline(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'date' => 'required|date',
            'type' => 'required|in:reward,warning,punishment,note',
            'title' => 'required|string|max:255',
        ]);

        $discipline = \App\Models\Discipline::create(array_merge($request->all(), ['recorded_by' => Auth::id()]));

        // Prepare Notification Data
        $student = \App\Models\Student::find($request->student_id);
        $typeLabels = [
            'reward' => 'পুরস্কার (Reward)',
            'warning' => 'সতর্কতা (Warning)',
            'punishment' => 'শাস্তি (Punishment)',
            'note' => 'নোট (Note)'
        ];
        $typeIcons = [
            'reward' => 'bi-trophy',
            'warning' => 'bi-exclamation-triangle',
            'punishment' => 'bi-x-circle',
            'note' => 'bi-journal-text'
        ];
        $typeText = $typeLabels[$request->type] ?? $request->type;
        $icon = $typeIcons[$request->type] ?? 'bi-bell';

        // 1. Notify Student
        \App\Models\Notification::send(
            $typeText,
            "শিক্ষক " . Auth::user()->name . " একটি নতুন আচরণ রেকর্ড যুক্ত করেছেন: {$request->title}",
            null,
            $request->type,
            route('portal.discipline'),
            $icon,
            $student->id,
            null
        );

        // 2. Notify Guardian
        if ($student->guardian_id) {
            \App\Models\Notification::send(
                $typeText,
                "শিক্ষক " . Auth::user()->name . " আপনার সন্তান {$student->name}-এর একটি নতুন রেকর্ড যুক্ত করেছেন: {$request->title}",
                null,
                $request->type,
                route('guardian.discipline'),
                $icon,
                null,
                $student->guardian_id
            );
        }

        // 3. Notify Other Teachers & Admins
        $teachers = \App\Models\User::role(['Teacher', 'Admin'])->where('id', '!=', Auth::id())->get();
        foreach ($teachers as $teacher) {
            \App\Models\Notification::send(
                $typeText, // Title
                "শিক্ষক " . Auth::user()->name . " একটি নতুন আচরণ রেকর্ড যুক্ত করেছেন: {$request->title} ({$student->name})", // Message
                $teacher->id, // User ID
                $request->type, // Type
                route('admin.discipline.index'), // Link
                $icon // Icon
            );
        }

        // Notify Guardian Logic (WhatsApp)
        if ($request->has('notify_guardian')) {
            if ($student && $student->phone) {
                $message = "আসসালামু আলাইকুম,\nআপনার সন্তান {$student->name}-এর ব্যাপারে শিক্ষক একটি নোট যুক্ত করেছেন।\nবিষয়: {$typeText}\nকারণ: {$request->title}\nবিস্তারিত: {$request->description}";
                \App\Http\Controllers\WhatsAppController::sendMessage($student->phone, $message);
            }
        }

        return redirect()->back()->with('success', 'রেকর্ড সফলভাবে যুক্ত করা হয়েছে।');
    }

    public function editDiscipline($id)
    {
        $discipline = \App\Models\Discipline::where('recorded_by', Auth::id())->findOrFail($id);

        // Fetch necessary data for edit view
        // Ideally we shouldn't allow changing student, but let's allow basic edits
        return view('teacher.discipline_edit', compact('discipline'));
    }

    public function updateDiscipline(Request $request, $id)
    {
        $discipline = \App\Models\Discipline::where('recorded_by', Auth::id())->findOrFail($id);

        $request->validate([
            'date' => 'required|date',
            'type' => 'required|in:reward,warning,punishment,note',
            'title' => 'required|string|max:255',
        ]);

        $discipline->update($request->only(['date', 'type', 'title', 'description']));

        return redirect()->route('admin.teacher.discipline')->with('success', 'রেকর্ড সফলভাবে আপডেট করা হয়েছে।');
    }
}
