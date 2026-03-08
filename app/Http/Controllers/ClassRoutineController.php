<?php

namespace App\Http\Controllers;

use App\Models\ClassRoutine;
use App\Models\AcademicClass;
use App\Models\Section;
use App\Models\Subject;
use App\Models\Staff;
use Illuminate\Http\Request;

class ClassRoutineController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:routine-manage');
    }

    public function index(Request $request)
    {
        $classes = AcademicClass::all();
        $selectedClass = $request->class_id;
        $selectedSection = $request->section_id;

        $routines = [];
        if ($selectedClass) {
            $query = ClassRoutine::with(['subject', 'teacher', 'section'])
                ->where('academic_class_id', $selectedClass)
                ->where('is_active', true);

            if ($selectedSection) {
                $query->where('section_id', $selectedSection);
            }

            $routines = $query->orderBy('day')->orderBy('period')->get()->groupBy('day');
        }

        $sections = $selectedClass ? Section::where('academic_class_id', $selectedClass)->get() : [];

        return view('routine.index', compact('classes', 'routines', 'selectedClass', 'selectedSection', 'sections'));
    }

    public function create()
    {
        $classes = AcademicClass::all();
        $subjects = Subject::all();
        // Get all staff members with their user info
        $teachers = Staff::with('user')->get();

        return view('routine.create', compact('classes', 'subjects', 'teachers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'academic_class_id' => 'required|exists:academic_classes,id',
            'section_id' => 'nullable|exists:sections,id',
            'day' => 'required|in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday',
            'period' => 'required|integer|min:1',
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'required|exists:staff,id',
            'room' => 'nullable|string',
            'start_time' => 'required',
            'end_time' => 'required',
            'academic_year' => 'required|string'
        ]);

        ClassRoutine::create($validated);

        return redirect()->route('admin.routine.index')->with('success', 'রুটিন যোগ করা হয়েছে।');
    }

    public function print(Request $request)
    {
        $classId = $request->class_id;
        $sectionId = $request->section_id;

        $query = ClassRoutine::with(['subject', 'teacher', 'section'])
            ->where('academic_class_id', $classId)
            ->where('is_active', true);

        if ($sectionId) {
            $query->where('section_id', $sectionId);
        }

        $routines = $query->orderBy('day')->orderBy('period')->get()->groupBy('day');
        $class = AcademicClass::find($classId);
        $section = $sectionId ? Section::find($sectionId) : null;

        return view('routine.print', compact('routines', 'class', 'section'));
    }
}
