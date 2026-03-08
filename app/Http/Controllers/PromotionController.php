<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\AcademicClass;
use App\Models\PromotionLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str; // UUID এর জন্য

class PromotionController extends Controller
{
    // ১. প্রমোশন পেজ দেখানো
    public function index(Request $request)
    {
        $classes = AcademicClass::where('status', 1)->get();
        $students = collect(); // ফাঁকা কালেকশন

        // যদি সার্চ করা হয়
        if ($request->has('class_id') && $request->has('section_id')) {
            $students = Student::where('academic_class_id', $request->class_id)
                        ->where('section_id', $request->section_id)
                        ->where('status', 1) // শুধুমাত্র একটিভ ছাত্ররা
                        ->orderBy('roll_no')
                        ->get();
        }

        return view('students.promotion.index', compact('classes', 'students'));
    }

    // ২. প্রমোশন লজিক (আসল কাজ)
    public function store(Request $request)
    {
        $request->validate([
            'student_ids' => 'required|array',
            'next_session_year' => 'required|string',
            'next_class_id' => 'required|exists:academic_classes,id',
            'next_section_id' => 'required|exists:sections,id',
        ]);

        DB::beginTransaction();
        try {
            // একটি ইউনিক ব্যাচ আইডি তৈরি (যাতে এক ক্লিকে সবাইকে রোলব্যাক করা যায়)
            $batchId = (string) Str::uuid(); 

            foreach ($request->student_ids as $studentId) {
                $student = Student::find($studentId);
                
                if ($student) {
                    // ক. লগ টেবিলে আগের তথ্য সেভ রাখা
                    PromotionLog::create([
                        'batch_id' => $batchId,
                        'student_id' => $student->id,
                        'previous_class_id' => $student->academic_class_id,
                        'previous_section_id' => $student->section_id,
                        'previous_session_year' => $student->session_year,
                        
                        'new_class_id' => $request->next_class_id,
                        'new_section_id' => $request->next_section_id,
                        'new_session_year' => $request->next_session_year,
                        'promoted_by' => auth()->id(),
                    ]);

                    // খ. ছাত্র আপডেট করা
                    $student->update([
                        'academic_class_id' => $request->next_class_id,
                        'section_id' => $request->next_section_id,
                        'session_year' => $request->next_session_year,
                    ]);
                }
            }

            DB::commit();
            // রিডাইরেক্ট টু ম্যানেজ পেজ
            return redirect()->route('admin.promotion.manage')->with('success', 'প্রমোশন সফল হয়েছে। ভুল হলে এখান থেকে Undo করতে পারবেন।');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'সমস্যা হয়েছে: ' . $e->getMessage());
        }
    }

    // ২. হিস্ট্রি বা ম্যানেজ পেজ
    public function manage()
    {
        // ব্যাচ অনুযায়ী গ্রুপ করে দেখানো
        $logs = PromotionLog::with(['prevClass', 'newClass', 'user'])
                ->select('batch_id', 'previous_class_id', 'new_class_id', 'created_at', 'promoted_by', DB::raw('count(*) as student_count'))
                ->groupBy('batch_id', 'previous_class_id', 'new_class_id', 'created_at', 'promoted_by')
                ->orderBy('created_at', 'desc')
                ->get();

        return view('students.promotion.manage', compact('logs'));
    }

    // ৩. রিভার্ট বা Undo (ভুল শুধরানো)
    public function revert($batch_id)
    {
        DB::beginTransaction();
        try {
            // ওই ব্যাচের সব লগ খুঁজে বের করা
            $logs = PromotionLog::where('batch_id', $batch_id)->get();

            if ($logs->isEmpty()) {
                return redirect()->back()->with('error', 'কোনো রেকর্ড পাওয়া যায়নি।');
            }

            foreach ($logs as $log) {
                // ছাত্রকে আগের ক্লাসে ফিরিয়ে নেওয়া
                Student::where('id', $log->student_id)->update([
                    'academic_class_id' => $log->previous_class_id,
                    'section_id' => $log->previous_section_id,
                    'session_year' => $log->previous_session_year,
                ]);
            }

            // লগ ডিলিট করে দেওয়া (কারণ এখন আর দরকার নেই)
            PromotionLog::where('batch_id', $batch_id)->delete();

            DB::commit();
            return redirect()->back()->with('success', 'প্রমোশন বাতিল (Undo) করা হয়েছে। ছাত্ররা আগের ক্লাসে ফিরে গেছে।');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'সমস্যা হয়েছে: ' . $e->getMessage());
        }
    }
}