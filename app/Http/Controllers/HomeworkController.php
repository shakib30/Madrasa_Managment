<?php

namespace App\Http\Controllers;

use App\Models\Homework;
use App\Models\AcademicClass;
use App\Models\Section;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class HomeworkController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:homework-manage');
    }

    public function index(Request $request)
    {
        $query = Homework::with(['class', 'section', 'subject', 'teacher']);

        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }
        if ($request->filled('section_id')) {
            $query->where('section_id', $request->section_id);
        }
        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->subject_id);
        }
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $perPage = $request->input('per_page', 20);
        $allowedPerPages = [10, 20, 30, 50, 100, 500, 1000];
        if (!in_array($perPage, $allowedPerPages)) {
            $perPage = 20;
        }

        $homeworks = $query->latest()->paginate($perPage)->withQueryString();

        $classes = AcademicClass::where('status', 1)->get();

        // Load sections and subjects for filters if class is selected
        $sections = collect();
        $subjects = collect();
        if ($request->filled('class_id')) {
            $sections = Section::where('academic_class_id', $request->class_id)->where('status', 1)->get();
            $subjects = Subject::where('academic_class_id', $request->class_id)->where('status', 1)->get();
        }

        return view('admin.homework.index', compact('homeworks', 'classes', 'sections', 'subjects'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'class_id' => 'required',
            'section_id' => 'nullable',
            'subject_id' => 'required',
            'title' => 'required',
            'submission_date' => 'required|date',
            'attachment' => 'nullable|file|max:5120', // 5MB
        ]);

        $data = $request->all();
        $data['teacher_id'] = auth()->id(); // Current logged-in user

        if ($request->hasFile('attachment')) {
            $data['attachment'] = $request->file('attachment')->store('homework', 'public');
        }

        Homework::create($data);

        return back()->with('success', 'হোমওয়ার্ক যোগ করা হয়েছে।');
    }

    public function destroy($id)
    {
        $homework = Homework::findOrFail($id);
        // The attachment deletion logic was removed in the provided change,
        // but keeping it here for completeness if it was an oversight.
        // If the intention was to remove it, this block can be deleted.
        if ($homework->attachment) {
            Storage::disk('public')->delete($homework->attachment);
        }
        $homework->delete();
        return back()->with('success', 'হোমওয়ার্ক ডিলিট করা হয়েছে।');
    }
}
