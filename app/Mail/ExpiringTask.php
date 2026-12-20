<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ExpiringTask extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public User $userWithExpiringTasks
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address('taskmanager@email.com', 'Task Manager'),
            subject: 'Você tem tarefas expirando hoje',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'view.mailing.expiring-tasks',
        );
    }

    /**
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
