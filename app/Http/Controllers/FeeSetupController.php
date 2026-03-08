<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AcademicClass;
use App\Models\FeeCategory;
use App\Models\FeeSetup;
use Illuminate\Validation\Rule;

class FeeSetupController extends Controller
{
    /**
     * Display the fee setup form and list existing setups.
     */
    public function index()
    {
        $classes = AcademicClass::where('status', 1)->get();
        $feeCategories = \App\Models\FeeCategory::where('status', 1)->get();
        
        // সব স্টুডেন্ট ক্যাটাগরি নিয়ে আসা
        $studentCategories = \App\Models\StudentCategory::where('is_active', 1)->get();
        
        $feeSetups = \App\Models\FeeSetup::all();

        return view('fees.setup.index', compact('classes', 'feeCategories', 'studentCategories', 'feeSetups'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'academic_class_id' => 'required',
            // fees array হতে হবে, তবে যদি খালি থাকে সমস্যা নেই
            'fees' => 'nullable|array', 
        ]);

        // যদি fees ডাটা না থাকে, তবে ফিরে যাবে
        if (empty($request->fees)) {
            return back()->with('error', 'কোনো ফি ডাটা পাওয়া যায়নি। দয়া করে আগে স্টুডেন্ট ক্যাটাগরি (Student Categories) তৈরি করুন।');
        }

        foreach ($request->fees as $feeHeadId => $catData) {
            // ডাবল চেক: catData অ্যারে কিনা
            if (!is_array($catData)) continue;

            foreach ($catData as $catId => $amount) {
                
                // এমাউন্ট ফাঁকা থাকলে বা নাল হলে স্কিপ করবে
                if ($amount === null) {
                    continue;
                }

                \App\Models\FeeSetup::updateOrCreate(
                    [
                        'academic_class_id' => $request->academic_class_id,
                        'fee_category_id' => $feeHeadId,
                        'student_category' => $catId, 
                    ],
                    [
                        'amount' => $amount
                    ]
                );
            }
        }

        return back()->with('success', 'ফি স্ট্রাকচার আপডেট করা হয়েছে।');
    }

    public function update(Request $request, FeeSetup $feeSetup)
    {
        $validatedData = $request->validate([
            'amount' => 'required|numeric|min:0',
        ]);

        $feeSetup->update($validatedData);

        return redirect()->route('admin.fee-setup.index')->with('success', 'Fee amount updated successfully.');
    }

    public function destroy(FeeSetup $feeSetup)
    {
        $feeSetup->delete();
        return redirect()->route('admin.fee-setup.index')->with('success', 'Fee setup entry deleted successfully.');
    }
}