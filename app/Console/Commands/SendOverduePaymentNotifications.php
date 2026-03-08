<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Invoice;
use App\Models\Notification;
use App\Models\Student;
use App\Mail\OverduePaymentMail;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class SendOverduePaymentNotifications extends Command
{
    protected $signature = 'payments:notify-overdue';
    protected $description = 'Send overdue payment notifications to students and guardians for unpaid previous-month invoices';

    public function handle()
    {
        $now = Carbon::now();
        $thisMonth = $now->format('F');   // e.g. "March"
        $thisYear = $now->year;

        // Find all invoices that are NOT from the current month AND are not fully paid
        $overdueInvoices = Invoice::with(['student.guardian'])
            ->where('status', '!=', 'paid')
            ->where(function ($q) use ($thisMonth, $thisYear) {
                $q->where('year', '<', $thisYear)
                    ->orWhere(function ($q2) use ($thisMonth, $thisYear) {
                        $q2->where('year', $thisYear)
                            ->where('month', '!=', $thisMonth);
                    });
            })
            ->get();

        $this->info("Overdue invoices found: {$overdueInvoices->count()}");
        $sent = 0;

        foreach ($overdueInvoices as $invoice) {
            $student = $invoice->student;
            if (!$student)
                continue;

            $monthLabel = ($invoice->month ?? '') . ' ' . ($invoice->year ?? '');
            $dupTag = "overdue_invoice_{$invoice->id}";

            // --- Student portal notification ---
            $alreadyNotified = Notification::where('student_id', $student->id)
                ->where('link', $dupTag)
                ->exists();

            if (!$alreadyNotified) {
                Notification::send(
                    title: "বকেয়া বেতন — {$monthLabel}",
                    message: "আপনার {$monthLabel} মাসের বেতন ৳" . number_format($invoice->due_amount ?? $invoice->total_amount, 0) . " বকেয়া রয়েছে। দয়া করে পরিশোধ করুন।",
                    userId: null,
                    type: 'danger',
                    link: $dupTag,
                    icon: 'bi-exclamation-triangle-fill',
                    studentId: $student->id,
                    guardianId: null
                );

                // --- Guardian portal notification ---
                if ($student->guardian) {
                    Notification::send(
                        title: "{$student->name} — বকেয়া বেতন {$monthLabel}",
                        message: "আপনার সন্তান {$student->name}-এর {$monthLabel} মাসের বেতন ৳" . number_format($invoice->due_amount ?? $invoice->total_amount, 0) . " বকেয়া রয়েছে।",
                        userId: null,
                        type: 'danger',
                        link: $dupTag,
                        icon: 'bi-exclamation-triangle-fill',
                        studentId: null,
                        guardianId: $student->guardian->id
                    );

                    // --- Email notification (only if guardian has email) ---
                    if (!empty($student->guardian->email)) {
                        try {
                            Mail::to($student->guardian->email)
                                ->send(new OverduePaymentMail($student, $invoice));
                        } catch (\Exception $e) {
                            $this->warn("Email failed for guardian of {$student->name}: " . $e->getMessage());
                        }
                    }
                }

                $sent++;
            }
        }

        $this->info("Notifications sent: {$sent}");
        return Command::SUCCESS;
    }
}
