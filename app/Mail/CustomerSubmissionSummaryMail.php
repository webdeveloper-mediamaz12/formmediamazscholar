<?php

namespace App\Mail;

use App\Models\ScholarApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CustomerSubmissionSummaryMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public ScholarApplication $application,
        public string $previewUrl,
        public string $pdfUrl,
        public ?string $adminWhatsappUrl,
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Ringkasan Submission Mediamaz Scholar #{$this->application->id}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.submission-summary',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
