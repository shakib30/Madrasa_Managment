<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TransportApplicationController extends Controller
{
    public function index(Request $request)
    {
        $query = \App\Models\TransportApplication::with(['student.academicClass', 'student.section', 'route.vehicles', 'stop', 'vehicle']);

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

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->whereHas('student', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('roll_no', 'like', '%' . $request->search . '%');
            })->orWhere('id', 'like', '%' . $request->search . '%');
        }

        $applications = $query->latest()->paginate(20);
        $classes = \App\Models\AcademicClass::all();

        return view('admin.transport_applications.index', compact('applications', 'classes'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Approved,Rejected,Pending',
            'vehicle_id' => 'required_if:status,Approved|nullable|exists:vehicles,id',
        ]);

        $application = \App\Models\TransportApplication::findOrFail($id);

        $application->status = $request->status;
        if ($request->status == 'Approved') {
            $application->vehicle_id = $request->vehicle_id;

            // Generate Fee based on stop's monthly fee if necessary, 
            // In the implementation plan, we just link it so the next time fees are generated it will include transport fee, 
            // or the existing logic for fee collection will look up the student's transport allocation.
        } elseif ($request->status == 'Rejected') {
            $application->vehicle_id = null;
        }

        $application->save();

        return redirect()->back()->with('success', 'আবেদনের স্ট্যাটাস আপডেট করা হয়েছে।');
    }
}
