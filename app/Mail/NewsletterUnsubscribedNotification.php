<?php

namespace App\Mail;

use App\Models\NewsletterSubscriber;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** Internal notice to the project address (always English). */
class NewsletterUnsubscribedNotification extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public NewsletterSubscriber $subscriber)
    {
        $this->locale('en');
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'RE-MIND newsletter unsubscribe');
    }

    public function content(): Content
    {
        return new Content(markdown: 'mail.newsletter.unsubscribed-notification');
    }
}
