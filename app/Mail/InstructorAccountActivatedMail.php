<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InstructorAccountActivatedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public User $user,
        public ?string $adminNote = null
    ) {}

    public function envelope(): Envelope
    {
        $from = config('mail.from.address', 'info@math2goedu.com');
        $name = config('mail.from.name', config('app.name', 'math2go'));

        return new Envelope(
            from: new Address($from, $name),
            replyTo: [new Address($from, $name)],
            subject: 'تم تفعيل حسابك كمعلم في '.config('app.name', 'منصة math2go'),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.instructor-account-activated',
        );
    }
}
