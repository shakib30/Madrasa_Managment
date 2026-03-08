<?php

namespace App\Mail;

use App\Models\Donation;
use App\Models\Setting;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DonationPendingMail extends Mailable
{
    use Queueable, SerializesModels;

    public $donation;

    public function __construct(Donation $donation)
    {
        $this->donation = $donation;
    }

    public function envelope()
    {
        $siteName = Setting::get('site_name_en', 'Madrasa Management');
        return new Envelope(
            subject: "Donation Pending Verification - {$this->donation->receipt_no}",
        );
    }

    public function content()
    {
        return new Content(
            view: 'emails.donations.pending',
            with: ['donation' => $this->donation]
        );
    }

    public function attachments()
    {
        return [];
    }
}

