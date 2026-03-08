<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Student;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\FeeSetup;
use App\Models\StudentCategory;
use App\Models\TransportApplication;
use App\Models\FeeCategory;
use App\Models\Scholarship;
use App\Models\ScholarshipFundTransaction;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class GenerateMonthlyInvoices extends Command
{
    protected $signature = 'payments:generate-monthly';
    protected $description = 'Generate missing unpaid invoices for the current month for all active students based on fee setups';

    public function handle()
    {
        $now = Carbon::now();
        $month = $now->format('F');
        $year = $now->year;

        $this->info("Generating missing invoices for {$month} {$year}...");

        $students = Student::with(['academicClass', 'scholarship.fund'])->get();
        $generatedCount = 0;

        foreach ($students as $student) {
            // Check if invoice already exists for this month
            $exists = Invoice::where('student_id', $student->id)
                ->where('month', $month)
                ->where('year', $year)
                ->exists();

            if ($exists) {
                continue; // Skip if already generated or manually created
            }

            // Figure out category ID
            $categoryInput = $student->category;
            $categoryId = null;

            if (is_numeric($categoryInput)) {
                $categoryId = $categoryInput;
            } elseif (!empty($categoryInput)) {
                $catObj = StudentCategory::where('name', 'LIKE', '%' . $categoryInput . '%')->first();
                if ($catObj)
                    $categoryId = $catObj->id;
            }
            if (!$categoryId && isset($student->category_id)) {
                $categoryId = $student->category_id;
            }

            // Get standard fees
            $fees = FeeSetup::with('feeCategory')
                ->where('academic_class_id', $student->academic_class_id)
                ->where('student_category', $categoryId)
                ->get();

            $feeItems = collect();

            foreach ($fees as $fee) {
                if ($fee->amount > 0) {
                    $feeItems->push([
                        'fee_category_id' => $fee->fee_category_id,
                        'amount' => $fee->amount
                    ]);
                }
            }

            // Add Transport Fee
            $transportApp = TransportApplication::with('stop')
                ->where('student_id', $student->id)
                ->where('status', 'Approved')
                ->first();

            if ($transportApp && $transportApp->stop && $transportApp->stop->monthly_fee > 0) {
                $transportCategory = FeeCategory::firstOrCreate(
                    ['name' => 'Transport Fee'],
                    ['description' => 'Monthly Transport Fee']
                );

                $feeItems->push([
                    'fee_category_id' => $transportCategory->id,
                    'amount' => $transportApp->stop->monthly_fee
                ]);
            }

            // If this student has no fees at all, skip
            if ($feeItems->isEmpty()) {
                continue;
            }

            $totalAmount = $feeItems->sum('amount');

            DB::beginTransaction();
            try {
                $invoice = Invoice::create([
                    'invoice_number' => 'INV-' . time() . '-' . rand(100, 999) . '-' . $student->id,
                    'student_id' => $student->id,
                    'invoice_date' => $now,
                    'total_amount' => $totalAmount,
                    'paid_amount' => 0,
                    'due_amount' => $totalAmount,
                    'month' => $month,
                    'year' => $year,
                    'status' => 'unpaid',
                ]);

                foreach ($feeItems as $item) {
                    InvoiceItem::create([
                        'invoice_id' => $invoice->id,
                        'fee_category_id' => $item['fee_category_id'],
                        'amount' => $item['amount'],
                    ]);
                }

                // Handle Scholarship
                if ($student->scholarship_id && $student->scholarship && $student->scholarship->status) {
                    $scholarship = $student->scholarship;
                    $discount = 0;

                    if ($scholarship->discount_percent > 0) {
                        $discount += ($totalAmount * ($scholarship->discount_percent / 100));
                    }
                    if ($scholarship->discount_amount > 0) {
                        $discount += $scholarship->discount_amount;
                    }

                    if ($discount > $totalAmount) {
                        $discount = $totalAmount;
                    }

                    if ($discount > 0) {
                        $invoice->total_amount -= $discount;
                        $invoice->due_amount = max(0, $invoice->total_amount);
                        $invoice->save();

                        InvoiceItem::create([
                            'invoice_id' => $invoice->id,
                            'fee_category_id' => null,
                            'amount' => -$discount,
                        ]);

                        if ($scholarship->fund) {
                            ScholarshipFundTransaction::create([
                                'scholarship_fund_id' => $scholarship->fund_id,
                                'amount' => $discount,
                                'type' => 'debit',
                                'description' => 'Auto Scholarship adjustment for Invoice #' . $invoice->invoice_number,
                                'reference_id' => $invoice->id,
                                'reference_type' => Invoice::class,
                            ]);
                            $scholarship->fund->decrement('current_balance', $discount);
                        }

                        if ($scholarship->type === 'one_time') {
                            $student->scholarship_id = null;
                            $student->save();
                        }
                    }
                }

                DB::commit();
                $generatedCount++;

            } catch (\Exception $e) {
                DB::rollBack();
                $this->error("Failed to generate invoice for student {$student->id}: " . $e->getMessage());
            }
        }

        $this->info("Generated {$generatedCount} new invoices.");
        return Command::SUCCESS;
    }
}
