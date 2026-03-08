<?php
namespace App\Http\Controllers;

use App\Models\Discipline;
use App\Models\Setting;
use App\Services\SmsService;
use Illuminate\Http\Request;

class DisciplineController extends Controller
{
    public function index(Request $request)
    {
        // Query Construction
        $query = Discipline::with(['student.academicClass', 'student.section', 'recorder']);

        // Filters
        if ($request->filled('date_from')) {
            $query->whereDate('date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('date', '<=', $request->date_to);
        }
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        if ($request->filled('class_id')) {
            $query->whereHas('student', function ($q) use ($request) {
                $q->where('academic_class_id', $request->class_id);
            });
        }

        // Fetch Records
        $records = $query->latest('date')->paginate(20)->withQueryString();

        // Analytics Data (Global or Filtered?) -> Lets do global context for now, or minimal filtered
        // Counts by Type
        $counts = Discipline::selectRaw('type, count(*) as total')
            ->groupBy('type')
            ->pluck('total', 'type');

        // Top 5 Students with Issues (Warning/Punishment)
        $topStudents = \App\Models\Student::withCount([
            'disciplineRecords as total_issues' => function ($q) {
                $q->whereIn('type', ['reward', 'warning', 'punishment', 'note']);
            }
        ])
            ->orderByDesc('total_issues')
            ->take(5)
            ->get()
            ->filter(fn($s) => $s->total_issues > 0);

        // Dropdown Data
        $classes = \App\Models\AcademicClass::all();
        $sections = \App\Models\Section::all();

        return view('admin.discipline.index', compact('records', 'counts', 'topStudents', 'classes', 'sections'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'date' => 'required|date',
            'type' => 'required|in:reward,warning,punishment,note',
            'title' => 'required|string|max:255',
        ]);

        $discipline = Discipline::create(array_merge($request->all(), ['recorded_by' => auth()->id()]));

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
            "আপনার একটি নতুন আচরণ রেকর্ড যুক্ত হয়েছে: {$request->title}",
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
                "আপনার সন্তান {$student->name}-এর একটি নতুন আচরণ রেকর্ড যুক্ত হয়েছে: {$request->title}",
                null,
                $request->type,
                route('guardian.discipline'),
                $icon,
                null,
                $student->guardian_id
            );
        }

        // 3. Notify Teachers & Admins (excluding self)
        $teachers = \App\Models\User::role(['Teacher', 'Admin'])->where('id', '!=', auth()->id())->get();
        foreach ($teachers as $teacher) {
            \App\Models\Notification::send(
                $typeText, // Title
                "অ্যাডমিন একটি নতুন আচরণ রেকর্ড যুক্ত করেছেন: {$request->title} ({$student->name})", // Message
                $teacher->id, // User ID
                $request->type, // Type
                route('admin.discipline.index'), // Link
                $icon // Icon
            );
        }


        // Notify Guardian Logic (WhatsApp & SMS)
        if ($request->has('notify_guardian')) {
            if ($student && $student->phone) {
                $message = "আসসালামু আলাইকুম,\nআপনার সন্তান {$student->name}-এর ব্যাপারে একটি নোট যুক্ত করা হয়েছে।\nবিষয়: {$typeText}\nকারণ: {$request->title}\nবিস্তারিত: {$request->description}\n- " . Setting::get('site_name');

                // WhatsApp
                \App\Http\Controllers\WhatsAppController::sendMessage($student->phone, $message);

                // SMS
                if (Setting::get('sms_is_active', '0') === '1') {
                    // For SMS, we might want a slightly shorter message if needed, but we'll use the same for now to ensure all info is conveyed.
                    SmsService::sendSms($student->phone, $message);
                }
            }
        }

        return redirect()->back()->with('success', 'রেকর্ড সেভ হয়েছে এবং নোটিফিকেশন পাঠানো হয়েছে।');
    }

    public function edit($id)
    {
        $discipline = Discipline::findOrFail($id);
        $classes = \App\Models\AcademicClass::all();
        $sections = \App\Models\Section::all();
        $students = \App\Models\Student::all(); // Potentially heavy, consider optimizing if needed

        return view('admin.discipline.edit', compact('discipline', 'classes', 'sections', 'students'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'date' => 'required|date',
            'type' => 'required|in:reward,warning,punishment,note',
            'title' => 'required|string|max:255',
        ]);

        $discipline = Discipline::findOrFail($id);
        $discipline->update($request->all());

        return redirect()->route('admin.discipline.index')->with('success', 'রেকর্ড সফলভাবে আপডেট করা হয়েছে।');
    }

    public function destroy($id)
    {
        Discipline::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'রেকর্ড মুছে ফেলা হয়েছে।');
    }
}
