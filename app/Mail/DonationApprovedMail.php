<?php

namespace App\Mail;

use App\Models\Donation;
use App\Models\Setting;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Barryvdh\DomPDF\Facade\Pdf;

class DonationApprovedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $donation;

    public function __construct(Donation $donation)
    {
        $this->donation = $donation;
    }

    public function envelope()
    {
        return new Envelope(
            subject: "Donation Receipt - {$this->donation->receipt_no}",
        );
    }

    public function content()
    {
        return new Content(
            view: 'emails.donations.approved',
            with: ['donation' => $this->donation]
        );
    }

    public function attachments()
    {
        try {
            $pdf = Pdf::loadView('emails.donations.pdf_receipt', ['donation' => $this->donation])
                ->setOptions([
                    'defaultFont' => 'hindsiliguripdf',
                ]);

            return [
                Attachment::fromData(fn() => $pdf->output(), "Donation_Receipt_{$this->donation->receipt_no}.pdf")
                    ->withMime('application/pdf'),
            ];
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('PDF Attachment Failed: ' . $e->getMessage());
            return [];
        }
    }
}
