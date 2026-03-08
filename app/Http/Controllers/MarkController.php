<?php
namespace App\Http\Controllers;
use App\Models\Mark;
use App\Models\Exam;
use App\Models\AcademicClass;
use App\Models\Student;
use Illuminate\Http\Request;
use App\Models\Grade;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MarkController extends Controller
{
    public function create(Request $request)
    {
        $user = Auth::user();
        $exams = \App\Models\Exam::where('is_active', 1)->get();
        $classes = collect();

        if ($user->hasRole('Admin')) {
            $classes = \App\Models\AcademicClass::where('status', 1)->get();
        } elseif ($user->hasRole('Teacher')) {
            $assignedClassIds = DB::table('teacher_assignments')->where('teacher_id', $user->id)->distinct()->pluck('academic_class_id');
            $classes = \App\Models\AcademicClass::whereIn('id', $assignedClassIds)->where('status', 1)->get();
        }

        $students = collect();
        $existingMarks = collect();

        if ($request->filled(['exam_id', 'academic_class_id', 'subject_id'])) {
            if ($user->hasRole('Teacher')) {
                $isAssignedToSubject = DB::table('teacher_assignments')->where('teacher_id', $user->id)->where('academic_class_id', $request->academic_class_id)->where('subject_id', $request->subject_id)->exists();
                $isClassTeacher = DB::table('teacher_assignments')->where('teacher_id', $user->id)->where('academic_class_id', $request->academic_class_id)->whereNull('subject_id')->exists();
                if (!$isAssignedToSubject && !$isClassTeacher) {
                    return redirect()->back()->with('error', 'You are not authorized to enter marks for this subject.');
                }
            }
            $students = \App\Models\Student::where('academic_class_id', $request->academic_class_id)->orderBy('roll_no', 'asc')->get();
            $existingMarks = \App\Models\Mark::where('exam_id', $request->exam_id)->where('academic_class_id', $request->academic_class_id)->where('subject_id', $request->subject_id)->pluck('total_mark', 'student_id');
        }

        return view('exams.marks.create', compact('exams', 'classes', 'students', 'existingMarks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'exam_id' => 'required|exists:exams,id',
            'academic_class_id' => 'required|exists:academic_classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'marks' => 'required|array',
        ]);

        foreach ($request->marks as $studentId => $markData) {
            // We only save if a mark is entered.
            if (isset($markData['total_mark'])) {
                Mark::updateOrCreate(
                    [
                        'student_id' => $studentId,
                        'exam_id' => $request->exam_id,
                        'subject_id' => $request->subject_id,
                    ],
                    [
                        'academic_class_id' => $request->academic_class_id,
                        'total_mark' => $markData['total_mark'],
                        // You can add other mark fields here if you have them
                    ]
                );
            }
        }

        return redirect()->back()->with('success', 'Marks have been saved successfully!');
    }

    /**
     * Show the form to search for a student's result.
     */
    public function showResultSearchForm()
    {
        $exams = Exam::where('is_active', 1)->get();
        $classes = AcademicClass::where('status', 1)->get();
        return view('exams.results.search', compact('exams', 'classes'));
    }

    /**
     * Generate and display the marksheet for a student.
     */
    public function generateMarksheet(Request $request)
    {
        $request->validate([
            'exam_id' => 'required|exists:exams,id',
            'academic_class_id' => 'required|exists:academic_classes,id',
            'student_id' => 'required|exists:students,id',
        ]);

        $student = Student::with(['academicClass', 'section'])
            ->find($request->student_id);

        $exam = Exam::find($request->exam_id);

        $marks = Mark::with('subject')
            ->where('student_id', $request->student_id)
            ->where('exam_id', $request->exam_id)
            ->get();

        $grades = Grade::orderBy('mark_from', 'desc')->get();

        // If no marks found, redirect back with an error
        if ($marks->isEmpty()) {
            return redirect()->back()->with('error', 'No marks found for this student in the selected exam.');
        }

        // --- Result Processing Logic ---
        $processedResults = [];
        $totalMarks = 0;
        $totalGpa = 0;
        $subjectCount = 0;
        $isFail = false;

        foreach ($marks as $mark) {
            $gradeInfo = $this->getGrade($grades, $mark->total_mark);

            $processedResults[] = [
                'subject_name' => $mark->subject->name,
                'total_mark' => $mark->total_mark,
                'grade_name' => $gradeInfo['grade_name'],
                'grade_point' => $gradeInfo['grade_point'],
            ];

            $totalMarks += $mark->total_mark;
            $totalGpa += $gradeInfo['grade_point'];
            $subjectCount++;

            if ($gradeInfo['grade_name'] === 'F') { // Assuming 'F' is the fail grade
                $isFail = true;
            }
        }

        $finalResult = [];
        if ($isFail) {
            $finalResult['final_gpa'] = 0.00;
            $finalResult['final_grade'] = 'F';
            $finalResult['status'] = 'Failed';
        } else {
            $finalResult['final_gpa'] = number_format($totalGpa / $subjectCount, 2);
            $finalGradeInfo = $this->getGradeByGPA($grades, $finalResult['final_gpa']);
            $finalResult['final_grade'] = $finalGradeInfo['grade_name'];
            $finalResult['status'] = 'Passed';
        }

        $finalResult['total_marks'] = $totalMarks;

        return view('exams.results.marksheet', compact('student', 'exam', 'processedResults', 'finalResult', 'grades'));
    }

    /**
     * Helper function to find the grade for a given mark.
     */
    private function getGrade($grades, $mark)
    {
        foreach ($grades as $grade) {
            if ($mark >= $grade->mark_from && $mark <= $grade->mark_to) {
                return [
                    'grade_name' => $grade->grade_name,
                    'grade_point' => (float) $grade->grade_point,
                ];
            }
        }
        // Return a default fail grade if no range matches
        return ['grade_name' => 'F', 'grade_point' => 0.00];
    }

    /**
     * Helper function to find the grade for a given GPA.
     */
    private function getGradeByGPA($grades, $gpa)
    {
        // Find the closest grade point without going over.
        $bestGrade = ['grade_name' => 'F', 'grade_point' => 0.00];
        foreach ($grades as $grade) {
            if ($gpa >= (float) $grade->grade_point) {
                return [
                    'grade_name' => $grade->grade_name,
                    'grade_point' => (float) $grade->grade_point,
                ];
            }
        }
        return $bestGrade;
    }

}