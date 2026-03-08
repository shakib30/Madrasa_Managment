<?php

namespace App\Http\Controllers;

use App\Models\HifzProgress;
use Illuminate\Http\Request;

class HifzController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:hifz-manage');
    }

    public function index(Request $request)
    {
        // Start building the query with student relationship
        $query = HifzProgress::with('student');

        // Date range filter
        if ($request->filled('date_from')) {
            $query->whereDate('date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('date', '<=', $request->date_to);
        }

        // Student search (by name or student_id)
        if ($request->filled('student_search')) {
            $search = $request->student_search;
            $query->whereHas('student', function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('roll_no', 'like', '%' . $search . '%');
            });
        }

        // Para number filter
        if ($request->filled('para_number')) {
            $query->where('para_number', $request->para_number);
        }

        // Class and Section Filters
        if ($request->filled('class_id') || $request->filled('section_id')) {
            $query->whereHas('student', function ($q) use ($request) {
                if ($request->filled('class_id')) {
                    $q->where('academic_class_id', $request->class_id);
                }
                if ($request->filled('section_id')) {
                    $q->where('section_id', $request->section_id);
                }
            });
        }

        // ডাইনামিক পেজিনেশন
        $perPage = $request->input('per_page', 20);
        $allowedPerPages = [10, 20, 30, 50, 100, 500, 1000];
        if (!in_array($perPage, $allowedPerPages)) {
            $perPage = 20;
        }

        // Get paginated results and append query parameters for pagination links
        $records = $query->latest()->paginate($perPage)->appends($request->query());

        return view('academics.hifz.index', compact('records'));
    }

    // নতুন রেকর্ড সেভ করা
    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'date' => 'required|date',
            'para_number' => 'nullable|integer|min:1|max:30',
            // বাকিগুলো অপশনাল হতে পারে
        ]);

        HifzProgress::create($request->all());

        return redirect()->back()->with('success', 'হিফজ রেকর্ড সফলভাবে যুক্ত হয়েছে।');
    }

    // HifzController.php এর ভেতরে

    public function update(Request $request, $id)
    {
        // ১. রেকর্ড খুঁজে বের করা
        $record = HifzProgress::findOrFail($id);

        // ২. ভ্যালিডেশন (para_number এর ম্যাক্সিমাম ভ্যালু ৩০ হতে হবে)
        $request->validate([
            'date' => 'required|date',
            'para_number' => 'nullable|integer|min:1|max:30',
            // বাকি ফিল্ডগুলো 'nullable' স্ট্রিং হিসেবে অটোমেটিক নিয়ে নেবে
        ]);

        // ৩. আপডেট করা
        $record->update([
            'date' => $request->date,
            'para_number' => $request->para_number,
            'page_number' => $request->page_number,
            'sabaq' => $request->sabaq,
            'sabaq_para' => $request->sabaq_para,
            'amukhuta' => $request->amukhuta,
            'teacher_comment' => $request->teacher_comment,
        ]);

        return redirect()->back()->with('success', 'হিফজ রেকর্ড আপডেট করা হয়েছে।');
    }

    // রেকর্ড ডিলিট করা
    public function destroy($id)
    {
        $record = HifzProgress::findOrFail($id);
        $record->delete();
        return redirect()->back()->with('success', 'রেকর্ড ডিলিট করা হয়েছে।');
    }
}