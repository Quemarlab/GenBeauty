<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** One elegant, reusable HTML email. Plain data only (no models) so it serialises safely. */
class BrandedMail extends Mailable
{
    use SerializesModels;

    public function __construct(
        public string $subjectLine,
        public string $heading,
        public array $lines = [],
        public array $details = [],
        public ?string $actionLabel = null,
        public ?string $actionUrl = null,
        public ?string $footnote = null,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: $this->subjectLine);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.branded', with: [
            'brand' => setting('site.name', 'GenBeauty'),
            'primary' => setting('theme.primary', '#9b3f58'),
            'accent' => setting('theme.accent', '#bf9b5f'),
            'contactEmail' => setting('contact.email'),
            'phone' => setting('contact.phone'),
        ]);
    }
}
