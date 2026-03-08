<?php

namespace App\Http\Controllers;

use App\Models\ScholarshipFund;
use App\Models\Student;
use App\Models\ScholarshipFundTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CashDisbursementController extends Controller
{
    public function create()
    {
        $funds = ScholarshipFund::where('status', true)->get();
        // Sending students for search (or use AJAX in view)
        return view('admin.scholarships.cash.create', compact('funds'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'scholarship_fund_id' => 'required|exists:scholarship_funds,id',
            'amount' => 'required|numeric|min:1',
            'reason' => 'required|string|max:255',
        ]);

        $fund = ScholarshipFund::findOrFail($request->scholarship_fund_id);

        if ($fund->current_balance < $request->amount) {
            return back()->with('error', 'ফান্ডে পর্যাপ্ত ব্যালেন্স নেই!');
        }

        DB::beginTransaction();
        try {
            // 1. Log Transaction
            $transaction = ScholarshipFundTransaction::create([
                'scholarship_fund_id' => $fund->id,
                'amount' => $request->amount,
                'type' => 'debit',
                'description' => 'Cash Disbursement: ' . $request->reason,
                'reference_id' => $request->student_id, // Linking to student as reference for now
                'reference_type' => Student::class,
            ]);

            // 2. Decrement Fund
            $fund->decrement('current_balance', $request->amount);

            DB::commit();

            return redirect()->route('admin.scholarship-funds.show', $fund->id)
                ->with('success', 'নগদ প্রদান সফল হয়েছে এবং ট্রানজেকশন রেকর্ড করা হয়েছে।');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }
}
