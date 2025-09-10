<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewJobApplicationNotification extends Notification
{
    use Queueable;

    public function __construct(public string $jobTitle, public string $applicantName)
    {
    }


    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Yangi ish arizasi')
            ->greeting('Salom!')
            ->line("Siz joylashtirgan '{$this->jobTitle}' ish joyiga yangi ariza topshirildi.")
            ->line("Arizachi: {$this->applicantName}")
            ->action('Arizani ko‘rish', url('/employer/applications'))
            ->line('Iltimos, arizani ko‘rib chiqing.');
    }


    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
