<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\Student;
use App\Models\Invoice;

class OverduePaymentMail extends Mailable
{
    use Queueable, SerializesModels;

    public Student $student;
    public Invoice $invoice;

    public function __construct(Student $student, Invoice $invoice)
    {
        $this->student = $student;
        $this->invoice = $invoice;
    }

    public function envelope(): Envelope
    {
        $monthLabel = ($this->invoice->month ?? '') . ' ' . ($this->invoice->year ?? '');
        return new Envelope(
            subject: "বকেয়া বেতন নোটিশ — {$this->student->name} ({$monthLabel})",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.overdue_payment',
        );
    }
}
