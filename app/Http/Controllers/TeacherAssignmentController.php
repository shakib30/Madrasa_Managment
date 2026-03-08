<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\AcademicClass;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

class TeacherAssignmentController extends Controller
{
    public function index(Request $request)
    {
        $teachers = User::role('Teacher')->get();
        $classes = AcademicClass::where('status', 1)->get();
        
        $query = DB::table('teacher_assignments')
            ->join('users', 'teacher_assignments.teacher_id', '=', 'users.id')
            ->join('academic_classes', 'teacher_assignments.academic_class_id', '=', 'academic_classes.id')
            ->join('sections', 'teacher_assignments.section_id', '=', 'sections.id')
            ->leftJoin('subjects', 'teacher_assignments.subject_id', '=', 'subjects.id')
            ->select('teacher_assignments.id', 'users.name as teacher_name', 'academic_classes.name as class_name', 'sections.name as section_name', 'subjects.name as subject_name');

        // --- ফিল্টার লজিক ---
        if ($request->filled('teacher_id')) {
            $query->where('teacher_assignments.teacher_id', $request->teacher_id);
        }
        if ($request->filled('class_id')) {
            $query->where('teacher_assignments.academic_class_id', $request->class_id);
        }
        
        $assignments = $query->get();

        return view('teacher.assignments', compact('teachers', 'classes', 'assignments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'teacher_id' => 'required|exists:users,id',
            'academic_class_id' => 'required|exists:academic_classes,id',
            'section_id' => 'required|exists:sections,id',
            'subject_id' => 'nullable|exists:subjects,id',
        ]);

        $exists = DB::table('teacher_assignments')->where($request->except('_token'))->exists();
        if ($exists) {
            return redirect()->back()->with('error', 'This assignment already exists.');
        }

        DB::table('teacher_assignments')->insert($request->except('_token'));

        return redirect()->back()->with('success', 'Teacher assigned successfully.');
    }

    public function destroy($id)
    {
        DB::table('teacher_assignments')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Assignment removed successfully.');
    }
}