<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SeatPlan;
use App\Models\Exam;
use App\Models\AcademicClass;
use App\Models\Student;

class SeatPlanController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:seat-plan-manage');
    }

    /**
     * Display a listing of seat plans with optional filters
     */
    public function index(Request $request)
    {
        $query = SeatPlan::with(['exam', 'class']);

        // Filter by exam
        if ($request->filled('exam_id')) {
            $query->where('exam_id', $request->exam_id);
        }

        // Filter by class
        if ($request->filled('academic_class_id')) {
            $query->where('academic_class_id', $request->academic_class_id);
        }

        $seatPlans = $query->orderBy('room_number')->get();

        // Get all active exams and classes for filter dropdowns
        $exams = Exam::where('is_active', true)->get();
        $classes = AcademicClass::all();

        return view('exams.seat-plan.index', compact('seatPlans', 'exams', 'classes'));
    }

    /**
     * Show the form for creating a new seat plan
     */
    public function create()
    {
        $exams = Exam::where('is_active', true)->get();
        $classes = AcademicClass::all();

        return view('exams.seat-plan.create', compact('exams', 'classes'));
    }

    /**
     * Store a newly created seat plan
     */
    public function store(Request $request)
    {
        $request->validate([
            'exam_id' => 'required|exists:exams,id',
            'academic_class_id' => 'required|exists:academic_classes,id',
            'room_number' => 'required|string',
            'start_roll' => 'required|integer|min:1',
            'end_roll' => 'required|integer|min:1|gte:start_roll',
        ], [
            'end_roll.gte' => 'End roll must be greater than or equal to start roll.',
        ]);

        SeatPlan::create($request->all());

        return redirect()->route('admin.seat-plan.index')
            ->with('success', 'রুম সফলভাবে যুক্ত করা হয়েছে।');
    }

    /**
     * Show the form for editing the specified seat plan
     */
    public function edit($id)
    {
        $seatPlan = SeatPlan::findOrFail($id);
        $exams = Exam::where('is_active', true)->get();
        $classes = AcademicClass::all();

        return view('exams.seat-plan.edit', compact('seatPlan', 'exams', 'classes'));
    }

    /**
     * Update the specified seat plan
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'exam_id' => 'required|exists:exams,id',
            'academic_class_id' => 'required|exists:academic_classes,id',
            'room_number' => 'required|string',
            'start_roll' => 'required|integer|min:1',
            'end_roll' => 'required|integer|min:1|gte:start_roll',
        ], [
            'end_roll.gte' => 'End roll must be greater than or equal to start roll.',
        ]);

        $seatPlan = SeatPlan::findOrFail($id);
        $seatPlan->update($request->all());

        return redirect()->route('admin.seat-plan.index')
            ->with('success', 'রুম আপডেট করা হয়েছে।');
    }

    /**
     * Remove the specified seat plan
     */
    public function destroy($id)
    {
        $seatPlan = SeatPlan::findOrFail($id);
        $seatPlan->delete();

        return back()->with('success', 'রুম ডিলিট করা হয়েছে।');
    }

    /**
     * Auto-assign students to rooms
     */
    public function autoAssign(Request $request)
    {
        $request->validate([
            'exam_id' => 'required|exists:exams,id',
            'academic_class_id' => 'required|exists:academic_classes,id',
            'students_per_room' => 'nullable|integer|min:1|max:100',
        ]);

        $examId = $request->exam_id;
        $classId = $request->academic_class_id;
        $studentsPerRoom = $request->students_per_room ?? 30;

        // Get all students in the class, ordered by roll_no
        $students = Student::where('academic_class_id', $classId)
            ->orderBy('roll_no')
            ->get();

        if ($students->isEmpty()) {
            return back()->with('error', 'এই ক্লাসে কোনো ছাত্র নেই।');
        }

        // Delete existing seat plans for this exam+class combination
        SeatPlan::where('exam_id', $examId)
            ->where('academic_class_id', $classId)
            ->delete();

        // Create seat plans in chunks
        $chunks = $students->chunk($studentsPerRoom);
        $roomNumber = 1;

        foreach ($chunks as $chunk) {
            SeatPlan::create([
                'exam_id' => $examId,
                'academic_class_id' => $classId,
                'room_number' => 'Room-' . $roomNumber,
                'start_roll' => $chunk->first()->roll_no,
                'end_roll' => $chunk->last()->roll_no,
            ]);
            $roomNumber++;
        }

        $totalRooms = $chunks->count();
        $totalStudents = $students->count();

        return back()->with('success', "সফলভাবে {$totalStudents} জন ছাত্রকে {$totalRooms} টি রুমে বসানো হয়েছে।");
    }
}
