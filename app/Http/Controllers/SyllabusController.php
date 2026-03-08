<?php

namespace App\Http\Controllers;

use App\Models\Syllabus;
use App\Models\AcademicClass;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SyllabusController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:syllabus-manage');
    }

    public function index()
    {
        $syllabi = Syllabus::with(['academicClass', 'subject', 'uploader'])->latest()->paginate(15);
        return view('syllabus.index', compact('syllabi'));
    }

    public function create()
    {
        $classes = AcademicClass::all();
        $subjects = Subject::all();
        return view('syllabus.create', compact('classes', 'subjects'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'academic_class_id' => 'required|exists:academic_classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'file' => 'required|file|mimes:pdf,doc,docx|max:10240',
            'academic_year' => 'required|string'
        ]);

        $filePath = $request->file('file')->store('syllabi', 'public');

        Syllabus::create([
            'academic_class_id' => $request->academic_class_id,
            'subject_id' => $request->subject_id,
            'title' => $request->title,
            'description' => $request->description,
            'file_path' => $filePath,
            'academic_year' => $request->academic_year,
            'uploaded_by' => Auth::id()
        ]);

        return redirect()->route('admin.syllabus.index')->with('success', 'সিলেবাস আপলোড করা হয়েছে।');
    }

    public function download($id)
    {
        $syllabus = Syllabus::findOrFail($id);
        return Storage::disk('public')->download($syllabus->file_path, $syllabus->title . '.pdf');
    }

    public function destroy($id)
    {
        $syllabus = Syllabus::findOrFail($id);
        Storage::disk('public')->delete($syllabus->file_path);
        $syllabus->delete();

        return back()->with('success', 'সিলেবাস ডিলিট করা হয়েছে।');
    }
}
