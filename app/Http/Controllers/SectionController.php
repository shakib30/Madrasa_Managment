<?php

namespace App\Http\Controllers;

use App\Models\Section;
use App\Models\AcademicClass;
use Illuminate\Http\Request;

class SectionController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:academic-setup');
    }

    public function index()
    {
        // Eager load the class relationship to avoid N+1 problem
        $sections = Section::with('academicClass')->orderBy('id', 'asc')->paginate(10);
        return view('academics.sections.index', compact('sections'));
    }

    public function create()
    {
        $classes = AcademicClass::where('status', 1)->get();
        return view('academics.sections.create', compact('classes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'academic_class_id' => 'required|exists:academic_classes,id',
            'name' => 'required|string|max:255',
        ]);

        Section::create($request->all());

        return redirect()->route('admin.sections.index')->with('success', 'Section created successfully.');
    }

    public function edit(Section $section)
    {
        $classes = AcademicClass::where('status', 1)->get();
        return view('academics.sections.edit', compact('section', 'classes'));
    }

    public function update(Request $request, Section $section)
    {
        $request->validate([
            'academic_class_id' => 'required|exists:academic_classes,id',
            'name' => 'required|string|max:255',
        ]);

        $section->update($request->all());

        return redirect()->route('admin.sections.index')->with('success', 'Section updated successfully.');
    }

    public function destroy(Section $section)
    {
        if ($section->students()->exists()) {
            return back()->with('error', 'Cannot delete section because it has assigned students.');
        }

        $section->delete();
        return redirect()->route('admin.sections.index')->with('success', 'Section deleted successfully.');
    }
}
