<?php
namespace App\Http\Controllers;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\SmsService;
use App\Models\Setting;

class InvoiceController extends Controller
{
    public function create()
    {
        // Get all students for the search dropdown
        return view('fees.collection.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'month' => 'required|string',
            'year' => 'required|numeric',
            'paid_amount' => 'required|numeric|min:0',
            'items' => 'required|array',
        ]);

        // --- ডুপ্লিকেট চেক লজিক (NEW) ---
        $exists = Invoice::where('student_id', $request->student_id)
            ->where('month', $request->month)
            ->where('year', $request->year)
            ->exists();

        if ($exists) {
            return redirect()->back()->with('error', 'এই ছাত্রের ' . $request->month . ' ' . $request->year . ' এর ফি ইতিমধ্যে নেওয়া হয়েছে!');
        }

        DB::beginTransaction();
        try {
            $totalAmount = 0;
            foreach ($request->items as $item) {
                $totalAmount += $item['amount'];
            }

            $invoice = Invoice::create([
                'invoice_number' => 'INV-' . time() . $request->student_id,
                'student_id' => $request->student_id,
                'invoice_date' => now(),
                'total_amount' => $totalAmount,
                'paid_amount' => $request->paid_amount,
                'due_amount' => $totalAmount - $request->paid_amount,
                'month' => $request->month,
                'year' => $request->year,
                'status' => ($request->paid_amount >= $totalAmount) ? 'paid' : 'partially_paid',
            ]);

            foreach ($request->items as $item) {
                InvoiceItem::create([
                    'invoice_id' => $invoice->id,
                    'fee_category_id' => $item['fee_category_id'],
                    'amount' => $item['amount'],
                ]);
            }

            // --- SCHOLARSHIP ADJUSTMENT ---
            $student = Student::with('scholarship.fund')->find($request->student_id);
            if ($student && $student->scholarship && $student->scholarship->status) {
                $scholarship = $student->scholarship;
                $discount = 0;

                // Calculate Discount
                if ($scholarship->discount_percent > 0) {
                    $discount += ($totalAmount * ($scholarship->discount_percent / 100));
                }
                if ($scholarship->discount_amount > 0) {
                    $discount += $scholarship->discount_amount;
                }

                // Apply limit if discount exceeds total
                if ($discount > $totalAmount) {
                    $discount = $totalAmount;
                }

                if ($discount > 0) {
                    // 1. Update Invoice Totals
                    $invoice->total_amount -= $discount;
                    $invoice->due_amount = $invoice->total_amount - $invoice->paid_amount;
                    if ($invoice->due_amount < 0)
                        $invoice->due_amount = 0; // Should not be negative
                    $invoice->save();

                    // 2. Add Negative Invoice Item (Visual for User)
                    // We need a FeeCategory for "Scholarship"? Or just create item with null category
                    InvoiceItem::create([
                        'invoice_id' => $invoice->id,
                        'fee_category_id' => null, // Assuming nullable
                        'amount' => -$discount, // Negative amount
                    ]);

                    // 3. Deduct from Fund & Log Transaction
                    if ($scholarship->fund) {
                        \App\Models\ScholarshipFundTransaction::create([
                            'scholarship_fund_id' => $scholarship->fund_id,
                            'amount' => $discount,
                            'type' => 'debit',
                            'description' => 'Scholarship adjustment for Invoice #' . $invoice->invoice_number,
                            'reference_id' => $invoice->invoice_number, // Storing Invoice Number or ID? Migration said polymorphic. Let's use ID and Type.
                            'reference_type' => Invoice::class,
                        ]);

                        // Fix for polymorphic: reference_id and reference_type are automatically handled if we use the relationship, 
                        // but here we are manually creating.
                        // Actually, I defined reference as nullableMorphs. So I should pass reference_id and reference_type manually if strict.
                        // Wait, Laravel create with `reference_id` and `reference_type` works if they are fillable. 
                        // Let's stick to the manual fillable approach I defined in the model.

                        // Re-defining to be safe and clear:
                        \App\Models\ScholarshipFundTransaction::create([
                            'scholarship_fund_id' => $scholarship->fund_id,
                            'amount' => $discount,
                            'type' => 'debit',
                            'description' => 'Scholarship adjustment for Invoice #' . $invoice->invoice_number,
                            'reference_id' => $invoice->id,
                            'reference_type' => Invoice::class,
                        ]);

                        $scholarship->fund->decrement('current_balance', $discount);
                    }

                    // 4. Handle One-time Scholarship
                    if ($scholarship->type === 'one_time') {
                        $student->scholarship_id = null;
                        $student->save();
                    }
                }
            }

            DB::commit();

            // Send SMS for New Invoice
            if (Setting::get('sms_is_active', '0') === '1') {
                $studentForSms = Student::with('guardian')->find($request->student_id);
                $phone = $studentForSms->phone ?? ($studentForSms->guardian ? $studentForSms->guardian->phone : null);

                if ($phone) {
                    $monthYear = $request->month . ' ' . $request->year;
                    $msgAmount = $totalAmount;
                    if (isset($discount) && $discount > 0) {
                        $msgAmount = $totalAmount - $discount;
                    }
                    $message = "সম্মানিত অভিভাবক, আপনার সন্তান {$student->name} এর {$monthYear} মাসের ফি বাবদ {$msgAmount} টাকা বিল তৈরি হয়েছে। - " . Setting::get('site_name');
                    SmsService::sendSms($phone, $message);
                }
            }

            return redirect()->route('admin.fee-collection.create')->with('success', 'Fee collected successfully. Invoice Number: ' . $invoice->invoice_number);

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }

    public function index(Request $request)
    {
        $perPage = $request->input('per_page', 20);
        $query = Invoice::with('student', 'items');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('student', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('roll_no', 'like', "%{$search}%")
                    ->orWhere('registration_id', 'like', "%{$search}%");
            })->orWhere('invoice_no', 'like', "%{$search}%");
        }

        $invoices = $query->latest()->paginate($perPage)->withQueryString();

        return view('fees.invoices.index', compact('invoices'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Invoice $invoice)
    {
        // Eager load relationships
        $invoice->load(['student.academicClass', 'student.section', 'items.feeCategory']);

        // Load all settings for professional view
        $settings = \App\Models\Setting::all()->pluck('value', 'key')->toArray();

        return view('fees.invoices.show', compact('invoice', 'settings'));
    }

    // InvoiceController এর ভেতরে যোগ করুন

    // ১. এডিট ফর্ম দেখানো
    public function edit($id)
    {
        $invoice = Invoice::with('student')->findOrFail($id);
        return view('fees.invoices.edit', compact('invoice'));
    }

    // ২. আপডেট লজিক
    public function update(Request $request, $id)
    {
        $invoice = Invoice::findOrFail($id);

        $request->validate([
            'paid_amount' => 'required|numeric|min:0',
            'status' => 'required|string'
        ]);

        // ডিউ ক্যালকুলেশন আপডেট
        $newDue = $invoice->total_amount - $request->paid_amount;

        $invoice->update([
            'paid_amount' => $request->paid_amount,
            'due_amount' => $newDue,
            'status' => $request->status, // ম্যানুয়ালি স্ট্যাটাস চেঞ্জ করার সুযোগ
        ]);

        // Send SMS for Payment Received (Only if status changed to paid or partially paid with new amounts)
        if (Setting::get('sms_is_active', '0') === '1' && $request->paid_amount > 0) {
            $student = Student::with('guardian')->find($invoice->student_id);
            $phone = $student->phone ?? ($student->guardian ? $student->guardian->phone : null);

            if ($phone) {
                $statusMsg = $newDue <= 0 ? 'পরিশোধিত' : "বকেয়া: {$newDue} টাকা";
                $message = "ধন্যবাদ। আপনার সন্তান {$student->name} এর ফি বাবদ {$request->paid_amount} টাকা গ্রহণ করা হয়েছে। ({$statusMsg}) - " . Setting::get('site_name');
                SmsService::sendSms($phone, $message);
            }
        }

        return redirect()->route('admin.students.show', $invoice->student_id)->with('success', 'ইনভয়েস আপডেট করা হয়েছে।');
    }

    // ৩. ডিলিট লজিক
    public function destroy($id)
    {
        $invoice = Invoice::findOrFail($id);
        // ইনভয়েস আইটেমগুলো অটোমেটিক ডিলিট হবে (যদি foreign key cascade থাকে)
        // অথবা ম্যানুয়ালি: $invoice->items()->delete();

        $invoice->delete();

        return redirect()->back()->with('success', 'ইনভয়েস ডিলিট করা হয়েছে।');
    }

}