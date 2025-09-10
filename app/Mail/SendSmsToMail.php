<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendSmsToMail extends Mailable
{
    use Queueable, SerializesModels;

    public $smsText;
    public $user;

    /**
     * Create a new message instance.
     */
    public function __construct(User $user, $smsText)
    {
        $this->user = $user;
        $this->smsText = $smsText;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Email verification',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        $link = 'http://localhost:8000/api/verify?token=' . $this->user->verification_token;
    
        return new Content(
            view: 'email.send',
            with: [
                'name' => $this->user->name, // to‘g‘rilandi
                'link' => $link
            ]
        );
    }
    

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }

    public function build()
    {
        return $this->view('email.sms')
            ->with([
                'smsText' => $this->smsText,
                'user' => $this->user,
            ]);
    }
}