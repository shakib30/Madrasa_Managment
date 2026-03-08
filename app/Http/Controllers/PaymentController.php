<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Invoice;
use App\Models\PaymentLog;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function checkout(Request $request, $invoice_id)
    {
        $invoice = Invoice::with('student')->findOrFail($invoice_id);

        if ($invoice->status == 'paid') {
            return redirect()->route('guardian.financials')->with('info', 'This invoice is already paid.');
        }

        $paymentMethods = \App\Models\PaymentMethod::where('is_active', true)
            ->whereIn('assign_to', ['All', 'Fees'])
            ->get();

        return view('payment.checkout', compact('invoice', 'paymentMethods'));
    }

    public function process(Request $request, $invoice_id)
    {
        $request->validate([
            'gateway' => 'required|in:bkash,nagad,rocket',
            'transaction_id' => 'required|string',
            'phone' => 'required|string',
        ]);

        $invoice = Invoice::findOrFail($invoice_id);

        // Create Payment Log
        $log = PaymentLog::create([
            'invoice_id' => $invoice->id,
            'amount' => $invoice->amount,
            'gateway' => $request->gateway,
            'transaction_id' => $request->transaction_id,
            'status' => 'pending',
            'response_data' => json_encode(['phone' => $request->phone, 'time' => now()]),
        ]);

        // Simulate Gateway Processing (In real world, we redirect to Gateway URL)
        // Here we just simulate a success after a short delay/verification

        // Auto-approve for simulation
        $log->status = 'success';
        $log->save();

        // Update Invoice
        $invoice->status = 'paid';
        $invoice->paid_amount = $invoice->amount;
        $invoice->payment_date = now();
        $invoice->payment_method = $request->gateway;
        $invoice->save();

        return redirect()->route('payment.success', ['log_id' => $log->id]);
    }

    public function success($log_id)
    {
        $log = PaymentLog::with('invoice.student')->findOrFail($log_id);
        return view('payment.success', compact('log'));
    }

    // Admin index view for manual payments
    public function index(Request $request)
    {
        $perPage = $request->input('per_page', 20);
        $query = \App\Models\Payment::with(['student.academicClass', 'student.section', 'invoice'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('method')) {
            $query->where('payment_method', $request->method);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Filter by class
        if ($request->filled('class_id')) {
            $query->whereHas('student', fn($q) => $q->where('academic_class_id', $request->class_id));
        }

        // Filter by section
        if ($request->filled('section_id')) {
            $query->whereHas('student', fn($q) => $q->where('section_id', $request->section_id));
        }

        // Filter by student name or roll
        if ($request->filled('student')) {
            $search = $request->student;
            $query->whereHas('student', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('roll_no', 'like', "%{$search}%");
            });
        }

        // Filter by student_id (from dynamic dropdown)
        if ($request->filled('student_id')) {
            $query->where('student_id', $request->student_id);
        }

        $payments = $query->paginate($perPage)->withQueryString();
        $methods = \App\Models\Payment::distinct()->pluck('payment_method')->filter()->values();
        $classes = \App\Models\AcademicClass::orderBy('name')->get();
        $sections = \App\Models\Section::when(
            $request->filled('class_id'),
            fn($q) =>
            $q->where('academic_class_id', $request->class_id)
        )->orderBy('name')->get();

        return view('admin.payments.index', compact('payments', 'methods', 'classes', 'sections'));
    }

    // Admin updates status of manual payment
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected',
            'admin_note' => 'nullable|string'
        ]);

        $payment = \App\Models\Payment::findOrFail($id);
        $payment->status = $request->status;
        $payment->admin_note = $request->admin_note;
        $payment->save();

        if ($request->status == 'approved' && $payment->invoice) {
            $invoice = $payment->invoice;

            // Accumulate paid amount (support partial payments)
            $invoice->paid_amount = ($invoice->paid_amount ?? 0) + $payment->amount;
            $invoice->due_amount = max(0, ($invoice->total_amount ?? $invoice->amount) - $invoice->paid_amount);

            // Set status based on remaining due
            $invoice->status = $invoice->due_amount <= 0 ? 'paid' : 'partial';
            $invoice->payment_date = now()->toDateString();
            $invoice->payment_method = $payment->payment_method;
            $invoice->save();
        }

        return redirect()->back()->with('success', 'পেমেন্ট স্ট্যাটাস আপডেট করা হয়েছে।');
    }

    // Admin reverts an accidental approval or rejection back to pending
    public function revert($id)
    {
        $payment = \App\Models\Payment::with('invoice')->findOrFail($id);
        $previousStatus = $payment->status;

        // If it was approved, reverse the invoice changes
        if ($previousStatus === 'approved' && $payment->invoice) {
            $invoice = $payment->invoice;
            $invoice->paid_amount = max(0, ($invoice->paid_amount ?? 0) - $payment->amount);
            $invoice->due_amount = max(0, ($invoice->total_amount ?? 0) - $invoice->paid_amount);

            // Revert invoice status
            if ($invoice->paid_amount <= 0) {
                $invoice->status = 'unpaid';
            } else {
                $invoice->status = 'partial';
            }
            $invoice->save();
        }

        // Reset payment back to pending
        $payment->status = 'pending';
        $payment->admin_note = null;
        $payment->save();

        return redirect()->back()->with('success', 'পেমেন্ট রিকোয়েস্টটি আবার "অপেক্ষমান" অবস্থায় ফিরিয়ে আনা হয়েছে।');
    }

    // Student submitting manual payment proof
    public function store(Request $request)
    {
        $request->validate([
            'invoice_id' => 'required|exists:invoices,id',
            'amount' => 'required|numeric',
            'payment_method' => 'required|string',
            'transaction_id' => 'required|string',
            'proof_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $student = auth()->guard('student')->user();

        $proof_image = null;
        if ($request->hasFile('proof_image')) {
            $proof_image = $request->file('proof_image')->store('payment_proofs', 'public');
        }

        \App\Models\Payment::create([
            'student_id' => $student->id,
            'invoice_id' => $request->invoice_id,
            'amount' => $request->amount,
            'payment_method' => $request->payment_method,
            'transaction_id' => $request->transaction_id,
            'proof_image' => $proof_image,
            'status' => 'pending',
        ]);

        return redirect()->back()->with('success', 'আপনার পেমেন্ট রিকোয়েস্ট সফলভাবে জমা দেওয়া হয়েছে। কর্তৃপক্ষের অনুমোদনের পর ইনভয়েস আপডেট হবে।');
    }
}
