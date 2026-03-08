<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\ExpenseCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExpenseController extends Controller
{
    // ১. অ্যাডভান্সড ফিল্টার সহ ইনডেক্স
    public function index(Request $request)
    {
        // কুয়েরি শুরু
        $query = Expense::with(['category', 'user'])->latest('date');

        // ১. তারিখ অনুযায়ী ফিল্টার
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('date', [$request->start_date, $request->end_date]);
        }

        // ২. ক্যাটাগরি অনুযায়ী ফিল্টার (Advanced Feature)
        if ($request->filled('category_id') && $request->category_id != 'all') {
            $query->where('expense_category_id', $request->category_id);
        }

        // মোট খরচ হিসাব করা (ফিল্টার করা ডাটার ওপর ভিত্তি করে)
        // উদাহরণ: শুধু বিদ্যুৎ বিল সিলেক্ট করলে, শুধু বিদ্যুৎ বিলের যোগফল দেখাবে
        $totalExpense = $query->sum('amount');

        // ৪. ডাইনামিক পেজিনেশন
        $perPage = $request->input('per_page', 20);
        $allowedPerPages = [10, 20, 30, 50, 100, 500, 1000];
        if (!in_array($perPage, $allowedPerPages)) {
            $perPage = 20;
        }

        // ডাটা পেজিনেট করা
        $expenses = $query->paginate($perPage)->withQueryString(); // withQueryString() ফিল্টার ধরে রাখে

        // ড্রপডাউনের জন্য সব ক্যাটাগরি
        $categories = ExpenseCategory::where('status', 1)->get();

        return view('accounts.expenses.index', compact('expenses', 'categories', 'totalExpense'));
    }

    // ২. খরচ সেভ করা (আগের মতোই)
    public function store(Request $request)
    {
        $request->validate([
            'expense_category_id' => 'required',
            'amount' => 'required|numeric|min:0',
            'date' => 'required|date',
            'title' => 'nullable|string',
        ]);

        Expense::create([
            'expense_category_id' => $request->expense_category_id,
            'title' => $request->title,
            'amount' => $request->amount,
            'date' => $request->date,
            'description' => $request->description,
            'created_by' => Auth::id(),
        ]);

        return redirect()->back()->with('success', 'খরচ সফলভাবে যুক্ত করা হয়েছে।');
    }

    // ৩. ক্যাটাগরি তৈরি
    public function storeCategory(Request $request)
    {
        $request->validate(['name' => 'required|unique:expense_categories,name']);
        ExpenseCategory::create(['name' => $request->name]);
        return redirect()->back()->with('success', 'নতুন খাত তৈরি হয়েছে।');
    }

    // ৪. ক্যাটাগরি ডিলিট (New Feature)
    public function destroyCategory($id)
    {
        // চেক করি এই ক্যাটাগরিতে কোনো খরচ আছে কিনা
        $hasData = Expense::where('expense_category_id', $id)->exists();

        if ($hasData) {
            return redirect()->back()->with('error', 'এই খাতে খরচের হিসাব আছে, তাই এটি ডিলিট করা যাবে না।');
        }

        ExpenseCategory::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'খাত ডিলিট করা হয়েছে।');
    }

    // ৫. খরচ ডিলিট
    public function destroy($id)
    {
        Expense::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'খরচ ডিলিট করা হয়েছে।');
    }
}
