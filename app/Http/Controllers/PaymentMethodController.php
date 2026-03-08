<?php

namespace App\Http\Controllers;

use App\Models\PaymentMethod;
use Illuminate\Http\Request;

class PaymentMethodController extends Controller
{
    public function index()
    {
        $methods = PaymentMethod::latest()->get();
        return view('admin.payment_methods.index', compact('methods'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'method_name' => 'required',
            'account_number' => 'required',
            'account_type' => 'required',
            'assign_to' => 'required|in:All,Admission,Donation,Fees',
            'instruction' => 'nullable|string',
        ]);

        PaymentMethod::create($request->all());

        return back()->with('success', 'পেমেন্ট মেথড যোগ করা হয়েছে.');
    }

    public function toggle($id)
    {
        $method = PaymentMethod::findOrFail($id);
        $method->update(['is_active' => !$method->is_active]);

        return back()->with('success', 'স্ট্যাটাস পরিবর্তন করা হয়েছে.');
    }

    public function destroy($id)
    {
        PaymentMethod::findOrFail($id)->delete();
        return back()->with('success', 'পেমেন্ট মেথড ডিলিট করা হয়েছে.');
    }
}
