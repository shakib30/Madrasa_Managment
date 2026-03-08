<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApplicationController extends Controller
{
    // Admin Side
    public function index(Request $request)
    {
        $query = Application::with(['student.academicClass', 'student.section']);

        // Filters
        if ($request->filled('class_id')) {
            $query->whereHas('student', function ($q) use ($request) {
                $q->where('academic_class_id', $request->class_id);
            });
        }

        if ($request->filled('section_id')) {
            $query->whereHas('student', function ($q) use ($request) {
                $q->where('section_id', $request->section_id);
            });
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // ডাইনামিক পেজিনেশন
        $perPage = $request->input('per_page', 20);
        $allowedPerPages = [10, 20, 30, 50, 100, 500, 1000];
        if (!in_array($perPage, $allowedPerPages)) {
            $perPage = 20;
        }

        $applications = $query->latest()->paginate($perPage)->withQueryString();
        $classes = \App\Models\AcademicClass::all();
        // unique sections logic or just all sections:
        $sections = \App\Models\Section::all();

        return view('admin.applications.index', compact('applications', 'classes', 'sections'));
    }

    public function updateStatus(Request $request, $id)
    {
        $app = Application::findOrFail($id);
        $app->update([
            'status' => $request->status,
            'admin_note' => $request->admin_note,
        ]);

        return back()->with('success', 'আবেদন স্ট্যাটাস আপডেট করা হয়েছে।');
    }

    // Student Side
    public function storeStudent(Request $request)
    {
        $request->validate([
            'guardian_name' => 'required|string',
            'guardian_phone' => 'required|string',
            'type' => 'required',
            'subject' => 'required',
            'description' => 'required',
        ]);

        $student = Auth::guard('student')->user();

        // Update Guardian Info if provided
        if ($student->guardian) {
            $student->guardian->update([
                'name' => $request->guardian_name,
                'phone' => $request->guardian_phone,
            ]);
        }

        Application::create([
            'student_id' => $student->id,
            'type' => $request->type,
            'subject' => $request->subject,
            'description' => $request->description,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'status' => 'pending',
        ]);

        return back()->with('success', 'আবেদন জমা দেওয়া হয়েছে।');
    }
}
