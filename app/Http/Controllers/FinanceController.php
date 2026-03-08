<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Income;
use App\Models\Salary;
use App\Models\Expense;
use App\Models\Invoice; // ফি কালেকশন
use App\Models\Staff;
use Carbon\Carbon;

class FinanceController extends Controller
{


    public function incomeIndex(Request $request)
    {
        // কুয়েরি শুরু
        $query = Income::latest('date');

        // ১. তারিখ ফিল্টার
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('date', [$request->start_date, $request->end_date]);
        }

        // ২. ক্যাটাগরি ফিল্টার
        if ($request->filled('category') && $request->category != 'all') {
            $query->where('category', $request->category);
        }

        // ৩. মোট আয় হিসাব করা
        $totalIncome = $query->sum('amount');

        // ৪. ডাইনামিক পেজিনেশন
        $perPage = $request->input('per_page', 20);
        $allowedPerPages = [10, 20, 30, 50, 100, 500, 1000];
        if (!in_array($perPage, $allowedPerPages)) {
            $perPage = 20;
        }

        $incomes = $query->paginate($perPage)->withQueryString();

        // ফিল্টার ড্রপডাউনের জন্য ইউনিক ক্যাটাগরি বের করা
        $categories = Income::select('category')->distinct()->pluck('category');

        return view('accounts.income.index', compact('incomes', 'totalIncome', 'categories'));
    }

    public function incomeStore(Request $request)
    {
        $request->validate(['category' => 'required', 'amount' => 'required', 'date' => 'required']);
        Income::create($request->all());
        return back()->with('success', 'আয়/দান সফলভাবে যুক্ত হয়েছে।');
    }

    // ২. বেতন (Salary) পেজ
    public function salaryIndex()
    {
        $salaries = Salary::with('staff.user')->latest()->paginate(10);
        $staffs = Staff::with('user')->get(); // ড্রপডাউনের জন্য (Already correct, but ensuring banking fields are accessible via model)
        return view('accounts.salary.index', compact('salaries', 'staffs'));
    }

    public function salaryStore(Request $request)
    {
        $request->validate([
            'staff_id' => 'required',
            'month' => 'required',
            'year' => 'required',
            'amount' => 'required',
            'payment_date' => 'required',
            'payment_mode' => 'nullable',
            'note' => 'nullable'
        ]);

        // ডুপ্লিকেট চেক (একই মাসে দুইবার বেতন যেন না হয়)
        $exists = Salary::where('staff_id', $request->staff_id)
            ->where('month', $request->month)
            ->where('year', $request->year)
            ->exists();

        if ($exists)
            return back()->with('error', 'এই স্টাফের এই মাসের বেতন ইতিমধ্যে দেওয়া হয়েছে।');

        Salary::create($request->all());
        return back()->with('success', 'বেতন প্রদান সফল হয়েছে।');
    }

    // ৩. পূর্ণাঙ্গ ফিন্যান্সিয়াল রিপোর্ট (আসল ম্যাজিক এখানে)

    public function report(Request $request)
    {
        $startDate = $request->start_date ?? Carbon::now()->startOfMonth()->format('Y-m-d');
        $endDate = $request->end_date ?? Carbon::now()->endOfMonth()->format('Y-m-d');

        $reportType = $request->type ?? 'all';
        $categoryId = $request->category_id ?? 'all';

        $ledger = collect();

        // --- ১. ছাত্র ফি (Student Fees) - আপডেটেড লজিক ---
        if ($reportType == 'all' || $reportType == 'income') {
            if ($categoryId == 'all' || str_contains($categoryId, 'fee_')) {

                $fees = \App\Models\InvoiceItem::with(['feeCategory', 'invoice.student'])
                    ->whereHas('invoice', function ($q) use ($startDate, $endDate) {
                        $q->whereBetween('invoice_date', [$startDate, $endDate]);
                        // শুধুমাত্র সেই ইনভয়েসগুলো আনব যেখানে ১ টাকা হলেও পেমেন্ট হয়েছে
                        $q->where('paid_amount', '>', 0);
                    });

                if ($categoryId != 'all') {
                    $fees->where('fee_category_id', str_replace('fee_', '', $categoryId));
                }

                $fees = $fees->get()->map(function ($item) {
                    $inv = $item->invoice;

                    // --- আসল ম্যাজিক (Pro-rata Calculation) ---
                    // যদি ৩০০ টাকার বিলে ১৫০ টাকা দেয়, তাহলে প্রতিটি আইটেম ৫০% পেমেন্ট হয়েছে ধরা হবে।
                    $realizedAmount = 0;

                    if ($inv->total_amount > 0) {
                        $ratio = $inv->paid_amount / $inv->total_amount; // কত শতাংশ পেমেন্ট হয়েছে
                        $realizedAmount = $item->amount * $ratio; // আইটেমের আনুপাতিক পেমেন্ট
                    }

                    return [
                        'date' => $inv->invoice_date,
                        'head' => $item->feeCategory->name . ' (Student Fee)',
                        'description' => 'Std: ' . ($inv->student->name ?? 'N/A') . ', Inv: ' . $inv->invoice_number,
                        'type' => 'income',
                        'amount' => $realizedAmount // এখানে আমরা 'আসল প্রাপ্ত' টাকা বসালাম
                    ];
                });

                // যেসব আইটেমের পেমেন্ট ০ (অর্থাৎ আনপেইড), সেগুলো লিস্ট থেকে বাদ দেওয়া
                $fees = $fees->filter(function ($val) {
                    return $val['amount'] > 0;
                });

                $ledger = $ledger->merge($fees);
            }
        }

        // --- ২. অন্যান্য আয় (Other Income) ---
        if ($reportType == 'all' || $reportType == 'income') {
            if ($categoryId == 'all' || str_contains($categoryId, 'inc_')) {
                $otherIncomes = \App\Models\Income::whereBetween('date', [$startDate, $endDate]);

                if ($categoryId != 'all') {
                    $catName = str_replace('inc_', '', $categoryId);
                    $otherIncomes->where('category', urldecode($catName));
                }

                $otherIncomes = $otherIncomes->get()->map(function ($item) {
                    return [
                        'date' => $item->date,
                        'head' => $item->category,
                        'description' => $item->source_name,
                        'type' => 'income',
                        'amount' => $item->amount
                    ];
                });
                $ledger = $ledger->merge($otherIncomes);
            }
        }

        // --- ৩. খরচ (Expenses) ---
        if ($reportType == 'all' || $reportType == 'expense') {
            if ($categoryId == 'all' || str_contains($categoryId, 'exp_')) {
                $expenses = \App\Models\Expense::with('category')->whereBetween('date', [$startDate, $endDate]);

                if ($categoryId != 'all') {
                    $expenses->where('expense_category_id', str_replace('exp_', '', $categoryId));
                }

                $expenses = $expenses->get()->map(function ($item) {
                    return [
                        'date' => $item->date,
                        'head' => $item->category->name ?? 'General',
                        'description' => $item->title,
                        'type' => 'expense',
                        'amount' => $item->amount
                    ];
                });
                $ledger = $ledger->merge($expenses);
            }
        }

        // --- ৪. বেতন (Salaries) ---
        if ($reportType == 'all' || $reportType == 'expense') {
            if ($categoryId == 'all' || $categoryId == 'salary_head') {
                $salaries = \App\Models\Salary::with('staff.user')->whereBetween('payment_date', [$startDate, $endDate]);

                $salaries = $salaries->get()->map(function ($item) {
                    return [
                        'date' => $item->payment_date,
                        'head' => 'Staff Salary',
                        'description' => $item->staff->user->name . ' (' . $item->month . ')',
                        'type' => 'expense',
                        'amount' => $item->amount
                    ];
                });
                $ledger = $ledger->merge($salaries);
            }
        }

        // --- 5. Scholarship Fund Allocations (Internal Transfer / Liability) ---
        // We show this as "Expense" or separate section? User wants to see it.
        // Let's add it to ledger but mark type as 'fund_transfer' or 'expense' based on preference.
        // For now, let's treat it as an expense-like flow to show money moving OUT of general/zakat pot INTO scholarship pot.

        if ($reportType == 'all' || $reportType == 'expense' || $reportType == 'fund_transfer') {
            // We only care about CREDIT transactions to Fund (Money added to fund)
            // Because Debit transactions are "Cash Out" which might be separate.
            // Actually, "Add Money" is moving money from Source -> Fund.

            // Let's fetch "Credit" transactions where source is one of our FundSources
            $fundTransfers = \App\Models\ScholarshipFundTransaction::where('type', 'credit')
                ->whereBetween('created_at', [$startDate, $endDate])
                ->with('fund')
                ->get()
                ->map(function ($item) {
                    return [
                        'date' => $item->created_at->format('Y-m-d'),
                        'head' => 'Scholarship Allocation',
                        'description' => "Transfer to " . ($item->fund->name ?? 'Fund') . " (" . $item->source . ")",
                        'type' => 'fund_transfer', // Custom type to distinguish
                        'amount' => $item->amount
                    ];
                });

            $ledger = $ledger->merge($fundTransfers);
        }

        $ledger = $ledger->sortByDesc('date');

        // Calculate totals BEFORE pagination
        $totalIncome = $ledger->where('type', 'income')->sum('amount');
        $totalExpense = $ledger->where('type', 'expense')->sum('amount');
        $totalFundTransfer = $ledger->where('type', 'fund_transfer')->sum('amount');
        $netBalance = $totalIncome - $totalExpense;

        $perPage = $request->input('per_page', 20);
        $allowedPerPages = [10, 20, 30, 50, 100, 500, 1000];
        if (!in_array($perPage, $allowedPerPages)) {
            $perPage = 20;
        }

        $currentPage = \Illuminate\Pagination\Paginator::resolveCurrentPage() ?: 1;
        $pagedLedger = new \Illuminate\Pagination\LengthAwarePaginator(
            $ledger->forPage($currentPage, $perPage)->values(),
            $ledger->count(),
            $perPage,
            $currentPage,
            ['path' => \Illuminate\Pagination\Paginator::resolveCurrentPath()]
        );

        $ledger = $pagedLedger->withQueryString();

        $feeHeads = \App\Models\FeeCategory::where('status', 1)->get();
        $expenseHeads = \App\Models\ExpenseCategory::where('status', 1)->get();
        $incomeHeads = \App\Models\Income::select('category')->distinct()->pluck('category');

        return view('accounts.report', compact(
            'ledger',
            'totalIncome',
            'totalExpense',
            'totalFundTransfer',
            'netBalance',
            'startDate',
            'endDate',
            'feeHeads',
            'expenseHeads',
            'incomeHeads'
        ));
    }

    // FinanceController.php এর ভেতরে যোগ করুন

    // ১. ইনকাম ডিলিট করা
    public function incomeDestroy($id)
    {
        Income::findOrFail($id)->delete();
        return back()->with('success', 'আয়ের রেকর্ড ডিলিট করা হয়েছে।');
    }

    // ২. CSV এক্সপোর্ট (রিপোর্টের জন্য)
    public function exportReport(Request $request)
    {
        $startDate = $request->start_date ?? Carbon::now()->startOfMonth();
        $endDate = $request->end_date ?? Carbon::now()->endOfMonth();

        $fileName = 'financial_report.csv';

        // ডাটা সংগ্রহ (সিম্পল লজিক)
        $incomes = Income::whereBetween('date', [$startDate, $endDate])->get();
        $expenses = Expense::whereBetween('date', [$startDate, $endDate])->get();

        $headers = array(
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        );

        $columns = array('Date', 'Type', 'Category', 'Amount', 'Description');

        $callback = function () use ($incomes, $expenses, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($incomes as $inc) {
                fputcsv($file, [$inc->date, 'Income', $inc->category, $inc->amount, $inc->source_name]);
            }
            foreach ($expenses as $exp) {
                fputcsv($file, [$exp->date, 'Expense', $exp->category->name ?? 'N/A', $exp->amount, $exp->title]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}