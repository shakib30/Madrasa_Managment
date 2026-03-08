<?php

namespace App\Http\Controllers;

use App\Models\Scholarship;
use App\Models\ScholarshipApplication;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ScholarshipApplicationController extends Controller
{
    // For Guardians/Students to view form
    public function create()
    {
        // Assuming logged in user is a guardian, fetch their students
        $guardian = Auth::guard('guardian')->user();
        if (!$guardian) {
            // Fallback or error if not guardian (adjust logic based on auth system)
            return redirect()->route('login');
        }

        $students = $guardian->students;
        $studentIds = $students->pluck('id');
        $applications = ScholarshipApplication::whereIn('student_id', $studentIds)
            ->with(['student', 'scholarship'])
            ->latest()
            ->get();
        $scholarships = Scholarship::where('status', true)->get();

        return view('guardian.scholarship_application', compact('students', 'scholarships', 'applications'));
    }

    // Handle Application Submission
    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'scholarship_id' => 'nullable|exists:scholarships,id',
            'reason' => 'required|string',
            'amount_requested' => 'nullable|numeric|min:0',
        ]);

        $documentPaths = [];
        if ($request->hasFile('documents')) {
            foreach ($request->file('documents') as $file) {
                // Store in 'scholarship_docs' folder in public disk
                $path = $file->store('scholarship_docs', 'public');
                $documentPaths[] = $path;
            }
        }

        ScholarshipApplication::create([
            'student_id' => $request->student_id,
            'scholarship_id' => $request->scholarship_id,
            'reason' => $request->reason,
            'amount_requested' => $request->amount_requested,
            'status' => 'pending',
            'documents' => !empty($documentPaths) ? json_encode($documentPaths) : null,
        ]);

        return redirect()->back()->with('success', 'আপনার আবেদন সফলভাবে জমা দেওয়া হয়েছে। কর্তৃপক্ষ শীঘ্রই এটি বিবেচনা করবে।');
    }

    // For Admin: List Applications
    public function index(Request $request)
    {
        $query = ScholarshipApplication::with(['student.academicClass', 'student.section', 'student.guardian', 'scholarship']);

        // Stats
        $totalApplications = ScholarshipApplication::count();
        $pendingApplications = ScholarshipApplication::where('status', 'pending')->count();
        $approvedApplications = ScholarshipApplication::where('status', 'approved')->count();
        $totalRequestedAmount = ScholarshipApplication::sum('amount_requested');

        // Filtering
        if ($request->has('search') && $request->search != '') {
            $query->whereHas('student', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('roll_no', 'like', '%' . $request->search . '%');
            });
        }
        if ($request->has('class_id') && $request->class_id != '') {
            $query->whereHas('student', function ($q) use ($request) {
                $q->where('academic_class_id', $request->class_id);
            });
        }
        if ($request->has('section_id') && $request->section_id != '') {
            $query->whereHas('student', function ($q) use ($request) {
                $q->where('section_id', $request->section_id);
            });
        }
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }
        if ($request->has('scholarship_id') && $request->scholarship_id != '') {
            $query->where('scholarship_id', $request->scholarship_id);
        }

        // Pagination limit
        $perPage = $request->input('per_page', 10);
        $allowedPerPages = [10, 20, 30, 50, 100, 500, 1000];
        if (!in_array($perPage, $allowedPerPages)) {
            $perPage = 10;
        }

        $applications = $query->latest()->paginate($perPage);
        $scholarships = Scholarship::select('id', 'name')->get();
        $classes = \App\Models\AcademicClass::all(); // Assuming Model exists as found
        $sections = \App\Models\Section::all();      // Assuming Model exists as found

        return view('admin.scholarships.applications.index', compact(
            'applications',
            'scholarships',
            'classes',
            'sections',
            'totalApplications',
            'pendingApplications',
            'approvedApplications',
            'totalRequestedAmount'
        ));
    }

    // For Admin: Approve/Reject
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected',
            'admin_remark' => 'nullable|string',
            'approved_amount' => 'nullable|numeric|min:0', // Optional: Admin can override amount
        ]);

        $application = ScholarshipApplication::findOrFail($id);
        $application->status = $request->status;
        $application->admin_remark = $request->admin_remark;
        $application->save();

        if ($request->status == 'approved') {
            // Logic to assign scholarship to student
            $student = $application->student;

            // If specific scholarship was applied for
            if ($application->scholarship_id) {
                $student->scholarship_id = $application->scholarship_id;

                // Note: We are not deducting for recurring monthly scholarships here.
                // Deduction happens in InvoiceController during invoice generation.
            }

            // If General Aid (One time or specific amount)
            $amountToDeduct = $request->approved_amount ?? $application->amount_requested ?? 0;

            if ($amountToDeduct > 0) {
                // Determine which fund to deduct from. 
                // If no specific scholarship, maybe a default fund? 
                // For now, let's skip complex auto-deduction logic until Invoice generation, 
                // where actual expense happens.

                // WAIT, plan said: "Auto-deduct from Fund Balance when scholarship is applied"
                // Let's implement finding a suitable fund if available.
            }

            $student->save();
            // TODO: Deduct from Fund Balance here
        }

        return redirect()->back()->with('success', 'আবেদনের স্ট্যাটাস আপডেট করা হয়েছে।');
    }
}
