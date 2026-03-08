<?php

namespace App\Http\Controllers;

use App\Models\ScholarshipFund;
use Illuminate\Http\Request;

class ScholarshipFundController extends Controller
{
    public function index(Request $request)
    {
        $query = ScholarshipFund::query();

        // Stats
        $totalFunds = ScholarshipFund::count();
        $totalBalance = ScholarshipFund::sum('current_balance');
        $activeFunds = ScholarshipFund::where('status', true)->count();

        // Filtering
        if ($request->has('search') && $request->search != '') {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        $funds = $query->latest()->get();

        $fundSources = \App\Models\FundSource::where('status', true)->get();

        return view('admin.scholarships.funds.index', compact(
            'funds',
            'totalFunds',
            'totalBalance',
            'activeFunds',
            'fundSources'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'current_balance' => 'required|numeric|min:0',
        ]);

        ScholarshipFund::create($request->all());

        return redirect()->back()->with('success', 'তহবিল সফলভাবে তৈরি করা হয়েছে।');
    }

    public function update(Request $request, $id)
    {
        $fund = ScholarshipFund::findOrFail($id);
        $request->validate([
            'name' => 'required|string|max:255',
            'current_balance' => 'required|numeric|min:0',
        ]);

        $fund->update($request->all());

        return redirect()->back()->with('success', 'তহবিল আপডেট করা হয়েছে।');
    }

    public function addMoney(Request $request, $id)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
            'source' => 'required|exists:fund_sources,name', // Validate against DB (Dynamic Sources)
            'description' => 'nullable|string|max:255',
        ]);

        $fund = ScholarshipFund::findOrFail($id);

        // check balance logic
        $sourceName = $request->source;
        $balance = $this->calculateSourceBalance($sourceName);

        if ($request->amount > $balance) {
            return redirect()->back()->with('error', "দুঃখিত! এই উৎসে ($sourceName) পর্যাপ্ত ব্যালেন্স নেই। বর্তমান ব্যালেন্স: ৳" . number_format($balance));
        }

        \Illuminate\Support\Facades\DB::beginTransaction();
        try {
            // 1. Log Transaction
            \App\Models\ScholarshipFundTransaction::create([
                'scholarship_fund_id' => $fund->id,
                'amount' => $request->amount,
                'type' => 'credit',
                'source' => $request->source,
                'description' => $request->description ?? 'Fund Added (' . $request->source . ')',
                'created_by' => auth()->id(),
            ]);

            // 2. Increment Fund Balance
            $fund->increment('current_balance', $request->amount);

            \Illuminate\Support\Facades\DB::commit();
            return redirect()->back()->with('success', 'তহবিলে অর্থ যোগ করা হয়েছে।');

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\DB::rollBack();
            return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }

    private function calculateSourceBalance($sourceName)
    {
        // 1. Total Income from this source (Donations)
        // Normalize search: matches 'Zakat', 'zakat', 'ZAKAT', etc.
        $totalIncome = \App\Models\Donation::where('category', 'LIKE', $sourceName)
            ->where('status', 'approved')
            ->sum('amount');

        // 2. Total Used in Scholarship Funds
        $totalUsed = \App\Models\ScholarshipFundTransaction::where('source', 'LIKE', $sourceName)
            ->where('type', 'credit')
            ->sum('amount');

        return $totalIncome - $totalUsed;
    }

    // New method for AJAX call
    public function getSourceBalance(Request $request)
    {
        $balance = $this->calculateSourceBalance($request->source);
        return response()->json(['balance' => $balance]);
    }

    public function show($id)
    {
        $fund = ScholarshipFund::findOrFail($id);
        // Assuming relationship 'transactions' exists in ScholarshipFund model. 
        // Need to add it to model as well if not exists.
        $transactions = \App\Models\ScholarshipFundTransaction::where('scholarship_fund_id', $id)->with('reference')->latest()->paginate(20);

        $fundSources = \App\Models\FundSource::where('status', true)->get();

        return view('admin.scholarships.funds.show', compact('fund', 'transactions', 'fundSources'));
    }

    public function destroy($id)
    {
        ScholarshipFund::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'তহবিল মুছে ফেলা হয়েছে।');
    }
}
