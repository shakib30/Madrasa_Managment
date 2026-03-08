<?php
namespace App\Http\Controllers;

use App\Models\DailyActivity;
use App\Models\Student;
use App\Models\AcademicClass;
use Illuminate\Http\Request;

class DailyActivityController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $isTeacher = $user->hasRole('Teacher') || (isset($user->role) && $user->role == 'Teacher');

        $assignedSectionIds = [];
        if ($isTeacher) {
            $assignedSectionIds = \App\Models\TeacherAssignment::where('teacher_id', $user->id)
                ->pluck('section_id')
                ->toArray();
        }

        // Dropdown data filtering
        if ($isTeacher) {
            $classes = AcademicClass::whereHas('sections', function ($q) use ($assignedSectionIds) {
                $q->whereIn('id', $assignedSectionIds);
            })->where('status', 1)->get();

            $sections = [];
            if ($request->class_id) {
                $sections = \App\Models\Section::where('academic_class_id', $request->class_id)
                    ->whereIn('id', $assignedSectionIds)
                    ->where('status', 1)
                    ->get();
            }
        } else {
            $classes = AcademicClass::where('status', 1)->get();
            $sections = [];
            if ($request->class_id) {
                $sections = \App\Models\Section::where('academic_class_id', $request->class_id)->where('status', 1)->get();
            }
        }

        $query = DailyActivity::with('student.academicClass', 'student.section');

        // Role-Based Filtering
        if ($isTeacher) {
            $query->whereHas('student', function ($q) use ($assignedSectionIds) {
                $q->whereIn('section_id', $assignedSectionIds);
            });
        }

        // Applied Filters
        $query->when($request->date, fn($q) => $q->whereDate('date', $request->date))
            ->when($request->type, fn($q) => $q->where('type', $request->type))
            ->when($request->class_id, function ($q) use ($request) {
                $q->whereHas('student', fn($sq) => $sq->where('academic_class_id', $request->class_id));
            })
            ->when($request->section_id, function ($q) use ($request) {
                $q->whereHas('student', fn($sq) => $sq->where('section_id', $request->section_id));
            });

        // Dynamic Pagination
        $perPage = $request->input('per_page', 10);
        $allowedPerPages = [10, 20, 30, 50, 100, 500, 1000];
        if (!in_array($perPage, $allowedPerPages)) {
            $perPage = 10;
        }

        $activities = $query->latest('date')
            ->paginate($perPage)
            ->withQueryString();

        return view('admin.daily-activities.index', compact('activities', 'classes', 'sections'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'date' => 'required|date',
            'type' => 'required|in:tilawat,namaz,adab,other',
            'rating' => 'required|in:excellent,good,average,poor',
        ]);

        $user = auth()->user();
        $isTeacher = $user->hasRole('Teacher') || (isset($user->role) && $user->role == 'Teacher');
        $isAdmin = $user->hasRole('Admin') || (isset($user->role) && $user->role == 'admin');

        if ($isTeacher && !$isAdmin) {
            $student = Student::find($request->student_id);
            $assignedSectionIds = \App\Models\TeacherAssignment::where('teacher_id', $user->id)
                ->pluck('section_id')
                ->toArray();

            if (!$student || !in_array($student->section_id, $assignedSectionIds)) {
                return redirect()->back()->with('error', 'আপনি এই শিক্ষার্থীর জন্য রেকর্ড করার অনুমতি নেই।');
            }
        }

        DailyActivity::create(array_merge($request->all(), ['recorded_by' => auth()->id()]));
        return redirect()->back()->with('success', 'কার্যক্রম রেকর্ড করা হয়েছে।');
    }

    public function destroy($id)
    {
        DailyActivity::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'রেকর্ড মুছে ফেলা হয়েছে।');
    }
}
