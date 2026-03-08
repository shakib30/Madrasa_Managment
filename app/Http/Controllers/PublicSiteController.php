<?php
namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\Setting;
use App\Models\Notice;
use App\Models\Student;
use App\Models\Staff;
use App\Models\AcademicClass;
use App\Models\AcademicCalendar;
use Illuminate\Http\Request;

class PublicSiteController extends Controller
{
    public function home()
    {
        $settings = Setting::getAll();
        $gallery = Gallery::where('is_public', true)->latest()->take(8)->get();
        $notices = Notice::latest()->take(5)->get();
        $paymentMethods = \App\Models\PaymentMethod::where('is_active', true)
            ->whereIn('assign_to', ['All', 'Donation'])
            ->orderBy('method_name')
            ->get();
        $fundSources = \App\Models\FundSource::where('status', true)->orderBy('name')->get();

        // Live stats
        $studentCount = Student::where('status', 'active')->count();
        $teacherCount = Staff::teachers()->count();
        $classCount = AcademicClass::where('status', 1)->count();

        // Teacher showcase
        $teachers = Staff::teachers()->with('user')->take(4)->get();

        // Upcoming events
        $events = AcademicCalendar::where('start_date', '>=', today())
            ->orderBy('start_date')
            ->take(5)
            ->get();

        return view('welcome', compact(
            'settings',
            'gallery',
            'notices',
            'studentCount',
            'teacherCount',
            'classCount',
            'teachers',
            'events',
            'paymentMethods',
            'fundSources'
        ));
    }

    public function about()
    {
        $settings = Setting::getAll();
        return view('public.about', compact('settings'));
    }

    public function contact()
    {
        $settings = Setting::getAll();
        return view('public.contact', compact('settings'));
    }

    public function gallery()
    {
        $photos = Gallery::where('is_public', true)->latest()->paginate(20);
        $settings = Setting::getAll();
        return view('public.gallery', compact('photos', 'settings'));
    }

    public function notices()
    {
        $notices = Notice::where('audience', 'all')->latest()->paginate(10);
        $settings = Setting::getAll();
        return view('public.notices', compact('notices', 'settings'));
    }

    public function donation()
    {
        $settings = Setting::getAll();
        $paymentMethods = \App\Models\PaymentMethod::where('is_active', true)
            ->whereIn('assign_to', ['All', 'Donation'])
            ->orderBy('method_name')
            ->get();
        $fundSources = \App\Models\FundSource::where('status', true)->orderBy('name')->get();

        return view('public.donation', compact('settings', 'paymentMethods', 'fundSources'));
    }

    public function resultSearch()
    {
        $exams = \App\Models\Exam::where('is_active', 1)->get();
        $classes = \App\Models\AcademicClass::where('status', 1)->get();
        $settings = Setting::getAll();
        return view('public.result_search', compact('exams', 'classes', 'settings'));
    }

    public function checkResult(Request $request)
    {
        $request->validate([
            'exam_id' => 'required|exists:exams,id',
            'academic_class_id' => 'required|exists:academic_classes,id',
            'student_id' => 'nullable|exists:students,id',
            'roll_no' => 'nullable|integer',
        ]);

        if ($request->student_id) {
            $student = \App\Models\Student::with(['academicClass', 'section'])->find($request->student_id);
        } else {
            $student = \App\Models\Student::where('academic_class_id', $request->academic_class_id)
                ->where('roll_no', $request->roll_no)
                ->with(['academicClass', 'section'])
                ->first();
        }

        if (!$student) {
            return back()->with('error', 'শিক্ষার্থী খুঁজে পাওয়া যায়নি (Student not found).')->withInput();
        }

        $exam = \App\Models\Exam::find($request->exam_id);

        $marks = \App\Models\Mark::with('subject')
            ->where('student_id', $student->id)
            ->where('exam_id', $request->exam_id)
            ->get();

        if ($marks->isEmpty()) {
            return back()->with('error', 'এই পরীক্ষার জন্য কোনো ফলাফল পাওয়া যায়নি (No results found).')->withInput();
        }

        // Calculate Result
        $grades = \App\Models\Grade::orderBy('mark_from', 'desc')->get();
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

            if ($gradeInfo['grade_name'] === 'F') {
                $isFail = true;
            }
        }

        $finalResult = [];
        if ($isFail) {
            $finalResult['final_gpa'] = 0.00;
            $finalResult['final_grade'] = 'F';
            $finalResult['status'] = 'Failed';
        } else {
            $finalResult['final_gpa'] = $subjectCount > 0 ? number_format($totalGpa / $subjectCount, 2) : 0;
            $finalGradeInfo = $this->getGradeByGPA($grades, $finalResult['final_gpa']);
            $finalResult['final_grade'] = $finalGradeInfo['grade_name'];
            $finalResult['status'] = 'Passed';
        }

        $finalResult['total_marks'] = $totalMarks;
        $settings = Setting::getAll();

        return view('public.result_view', compact('student', 'exam', 'processedResults', 'finalResult', 'settings', 'grades'));
    }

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
        return ['grade_name' => 'F', 'grade_point' => 0.00];
    }

    private function getGradeByGPA($grades, $gpa)
    {
        foreach ($grades as $grade) {
            if ($gpa >= (float) $grade->grade_point) {
                return [
                    'grade_name' => $grade->grade_name,
                    'grade_point' => (float) $grade->grade_point,
                ];
            }
        }
        return ['grade_name' => 'F', 'grade_point' => 0.00];
    }
}
