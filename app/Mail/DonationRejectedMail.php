<?php

namespace App\Mail;

use App\Models\Donation;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DonationRejectedMail extends Mailable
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
            subject: "Update on Your Donation Request - {$this->donation->receipt_no}",
        );
    }

    public function content()
    {
        return new Content(
            view: 'emails.donations.rejected',
            with: ['donation' => $this->donation]
        );
    }

    public function attachments()
    {
        return [];
    }
}
