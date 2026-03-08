<?php
namespace App\Http\Controllers;
use App\Models\Grade;
use Illuminate\Http\Request;

class GradeController extends Controller
{
    public function index()
    {
        // Order by highest mark first
        $grades = Grade::orderBy('mark_from', 'desc')->get();
        return view('exams.grades.index', compact('grades'));
    }

    public function create()
    {
        return view('exams.grades.create');
    }



    public function store(Request $request)
    {
        $request->validate([
            'grade_name' => 'required|string',
            'grade_point' => 'required|string',
            'mark_from' => 'required|integer',
            'mark_to' => 'required|integer',
        ]);
        
        Grade::create($request->all());
        
        return redirect()->route('admin.grades.index')->with('success', 'Grade created successfully.');
    }

    public function edit(Grade $grade)
    {
        return view('exams.grades.edit', compact('grade'));
    }

    public function update(Request $request, Grade $grade)
    {
        $request->validate([
            'grade_name' => 'required|string',
            'grade_point' => 'required|string',
            'mark_from' => 'required|integer',
            'mark_to' => 'required|integer',
        ]);

        $grade->update($request->all());
        
        return redirect()->route('admin.grades.index')->with('success', 'Grade updated successfully.');
    }

    public function destroy(Grade $grade)
    {
        $grade->delete();
        return redirect()->route('admin.grades.index')->with('success', 'Grade deleted successfully.');
    }
}