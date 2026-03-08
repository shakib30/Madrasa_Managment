<?php

namespace App\Http\Controllers;

use App\Models\AcademicClass;
use Illuminate\Http\Request;

class AcademicClassController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:academic-setup');
    }

    public function index()
    {
        $classes = AcademicClass::orderBy('id', 'asc')->paginate(10);
        return view('academics.classes.index', compact('classes'));
    }

    public function create()
    {
        return view('academics.classes.create');
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required|string|unique:academic_classes,name']);

        AcademicClass::create($request->all());

        return redirect()->route('admin.classes.index')->with('success', 'Class created successfully.');
    }

    public function edit(AcademicClass $class)
    {
        return view('academics.classes.edit', compact('class'));
    }

    public function update(Request $request, AcademicClass $class)
    {
        $request->validate(['name' => 'required|string|unique:academic_classes,name,' . $class->id]);

        $class->update($request->all());

        return redirect()->route('admin.classes.index')->with('success', 'Class updated successfully.');
    }

    public function destroy(AcademicClass $class)
    {
        $class->delete();
        return redirect()->route('admin.classes.index')->with('success', 'Class deleted successfully.');
    }
}
