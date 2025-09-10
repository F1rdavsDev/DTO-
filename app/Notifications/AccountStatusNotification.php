<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AccountStatusNotification extends Notification
{
    use Queueable;

    public function __construct(public string $status, public ?string $reason = null)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $message = new MailMessage();

        if ($this->status === 'active') {
            $message->subject('Hisobingiz faollashtirildi')
                    ->greeting('Tabriklaymiz!')
                    ->line('Sizning akkauntingiz muvaffaqiyatli faollashtirildi.');
        } elseif ($this->status === 'blocked') {
            $message->subject('Hisobingiz bloklandi')
                    ->greeting('Diqqat!')
                    ->line('Sizning akkauntingiz bloklandi.')
                    ->line('Sabab: ' . ($this->reason ?? "Noma'lum"));
        }

        $message->line("Agar savollaringiz bo'lsa, texnik yordamga murojaat qiling.");
        return $message;
    }


    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
