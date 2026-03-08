<?php

namespace App\Http\Controllers;

use App\Models\Income;
use App\Models\Expense;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class FinancialReportController extends Controller
{
    public function index(Request $request)
    {
        // Date Filtering
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));

        // 1. General Income
        $incomes = Income::whereBetween('date', [$startDate, $endDate])->get();
        $totalGeneralIncome = $incomes->sum('amount');

        $incomeByCategory = $incomes->groupBy('category')->map(function ($row) {
            return $row->sum('amount');
        });

        // 2. Fee Collection (Invoices) - Treat as Income
        // We look at 'updated_at' or 'invoice_date' for payments. 
        // Ideally we track Payment records, but Invoice paid_amount is a good proxy for now.
        // Or tracking Invoice updates. Let's use Invoice date for simplicity or if we had a Payment model.
        // Assuming paid invoices within date range.
        $feeCollection = Invoice::whereBetween('invoice_date', [$startDate, $endDate])
            ->sum('paid_amount');

        // Add Fee Collection to categories
        if ($feeCollection > 0) {
            $incomeByCategory['Student Fees'] = $feeCollection;
        }

        $grandTotalIncome = $totalGeneralIncome + $feeCollection;


        // 3. Expenses
        $expenses = Expense::with('category')->whereBetween('date', [$startDate, $endDate])->get();
        $totalExpense = $expenses->sum('amount');

        $expenseByCategory = $expenses->groupBy(function ($item) {
            return $item->category->name ?? 'Uncategorized';
        })->map(function ($row) {
            return $row->sum('amount');
        });

        // 4. Scholarship "Expense" (Virtual)
        // Calculating how much discount was given in this period
        // We can check Invoices where items have negative amount or use logic
        // But InvoiceItems with negative amount (Scholarship Adjustment) is what we need.
        $scholarshipGiven = \App\Models\InvoiceItem::whereHas('invoice', function ($q) use ($startDate, $endDate) {
            $q->whereBetween('invoice_date', [$startDate, $endDate]);
        })->where('amount', '<', 0)->sum('amount');

        $scholarshipGiven = abs($scholarshipGiven); // Make it positive for display as "Expense/Discount"

        // Note: Scholarship IS NOT a cash expense, it's a loss of revenue.
        // Net Income = Cash In - Cash Out.
        // Fee Collection already reduced by scholarship.
        // So we don't subtract scholarship again from Net Income.
        // But we can show it as a statistic.

        $netProfit = $grandTotalIncome - $totalExpense;

        return view('admin.reports.finance', compact(
            'startDate',
            'endDate',
            'incomes',
            'totalGeneralIncome',
            'feeCollection',
            'grandTotalIncome',
            'incomeByCategory',
            'expenses',
            'totalExpense',
            'expenseByCategory',
            'scholarshipGiven',
            'netProfit'
        ));
    }
}
