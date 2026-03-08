<?php
namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Mark;
use App\Models\Attendance;
use App\Models\Setting;
use Illuminate\Http\Request;

class ReportCardController extends Controller
{
    public function index()
    {
        return view('admin.report-card.index');
    }

    public function generate(Request $request)
    {
        $request->validate([
            'registration_id' => 'required|exists:students,registration_id',
            'exam_id' => 'required',
        ]);

        $student = Student::with('academicClass', 'section')->where('registration_id', $request->registration_id)->firstOrFail();
        $marks = Mark::where('student_id', $student->id)
            ->where('exam_id', $request->exam_id)
            ->with('subject')
            ->get();

        // Calculate attendance for the academic session
        $totalDays = Attendance::where('student_id', $student->id)->count();
        $presentDays = Attendance::where('student_id', $student->id)->where('status', 'present')->count();

        $settings = Setting::getAll();

        $exam = \App\Models\Exam::findOrFail($request->exam_id);

        return view('admin.report-card.print', compact('student', 'marks', 'totalDays', 'presentDays', 'settings', 'request', 'exam'));
    }
}
