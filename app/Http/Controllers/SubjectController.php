<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use App\Models\AcademicClass;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:academic-setup');
    }

    public function index()
    {
        // Eager load the class relationship
        $subjects = Subject::with('academicClass')->orderBy('id', 'asc')->paginate(10);
        return view('academics.subjects.index', compact('subjects'));
    }

    public function create()
    {
        $classes = AcademicClass::where('status', 1)->get();
        return view('academics.subjects.create', compact('classes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'academic_class_id' => 'required|exists:academic_classes,id',
            'name' => 'required|string|max:255',
            'subject_code' => 'required|string|unique:subjects,subject_code',
        ]);

        Subject::create($request->all());

        return redirect()->route('admin.subjects.index')->with('success', 'Subject created successfully.');
    }

    public function edit(Subject $subject)
    {
        $classes = AcademicClass::where('status', 1)->get();
        return view('academics.subjects.edit', compact('subject', 'classes'));
    }

    public function update(Request $request, Subject $subject)
    {
        $request->validate([
            'academic_class_id' => 'required|exists:academic_classes,id',
            'name' => 'required|string|max:255',
            'subject_code' => 'required|string|unique:subjects,subject_code,' . $subject->id,
        ]);

        $subject->update($request->all());

        return redirect()->route('admin.subjects.index')->with('success', 'Subject updated successfully.');
    }

    public function destroy(Subject $subject)
    {
        $subject->delete();
        return redirect()->route('admin.subjects.index')->with('success', 'Subject deleted successfully.');
    }
}
