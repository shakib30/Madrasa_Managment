<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Exam;
use App\Models\AcademicClass;
use App\Models\Subject;
use App\Models\ExamRoutine;
use App\Models\SeatPlan;
use App\Models\Student;
use PDF; // Assuming dompdf is installed, or we use print view

class ExamManagementController extends Controller
{
    // 0. Routine Dashboard (Index)
    public function routineIndex(Request $request)
    {
        $perPage = $request->input('per_page', 20);
        $query = ExamRoutine::with(['exam', 'class', 'subject'])->latest();

        if ($request->filled('exam_id')) {
            $query->where('exam_id', $request->exam_id);
        }

        if ($request->filled('class_id')) {
            $query->where('academic_class_id', $request->class_id);
        }

        $routines = $query->paginate($perPage)->withQueryString();

        $exams = Exam::where('is_active', true)->get();
        $classes = AcademicClass::all();

        return view('exams.routine.index', compact('routines', 'exams', 'classes'));
    }

    // 1. Routine Create Form
    public function routineCreate()
    {
        $exams = Exam::where('is_active', true)->get();
        $classes = AcademicClass::all();
        $subjects = Subject::all();
        return view('exams.routine.create', compact('exams', 'classes', 'subjects'));
    }

    // 2. Store Routine
    public function routineStore(Request $request)
    {
        $request->validate([
            'exam_id' => 'required',
            'academic_class_id' => 'required',
            'subject_id' => 'required',
            'date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required',
        ]);

        ExamRoutine::create($request->all());

        return back()->with('success', 'পরীক্ষার রুটিন যুক্ত করা হয়েছে।');
    }

    // 3. Admit Card Index (Filter)
    public function admitCardIndex()
    {
        $exams = Exam::where('is_active', true)->get();
        $classes = AcademicClass::all();
        return view('exams.admit.index', compact('exams', 'classes'));
    }

    // 4. Generate Admit Card (Print View)
    public function admitCardGenerate(Request $request)
    {
        $request->validate([
            'exam_id' => 'required',
            'academic_class_id' => 'required',
        ]);

        $exam = Exam::findOrFail($request->exam_id);
        $class = AcademicClass::findOrFail($request->academic_class_id);

        // Get Students
        $students = Student::where('academic_class_id', $class->id)->get();

        // Get Routine for this class and exam
        $routines = ExamRoutine::with('subject')
            ->where('exam_id', $exam->id)
            ->where('academic_class_id', $class->id)
            ->orderBy('date')
            ->orderBy('start_time')
            ->get();

        return view('exams.admit.print', compact('exam', 'class', 'students', 'routines'));
    }
}
