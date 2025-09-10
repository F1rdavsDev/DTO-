<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ApplicationStatusUpdatedNotification extends Notification
{
    use Queueable;

    public function __construct(public string $status, public ?string $comment = null)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $message = new MailMessage();

        if ($this->status === 'accepted') {
            $message->subject('Arizangiz qabul qilindi')
                    ->greeting('Tabriklaymiz!')
                    ->line('Siz topshirgan ish arizasi qabul qilindi.');
        } elseif ($this->status === 'rejected') {
            $message->subject('Arizangiz rad etildi')
                    ->greeting('Afsuski')
                    ->line('Siz topshirgan ish arizasi rad etildi.');
        } elseif ($this->status === 'viewed') {
            $message->subject('Arizangiz ko‘rib chiqildi')
                    ->greeting('Ma’lumot uchun')
                    ->line('Sizning arizangiz ish beruvchi tomonidan ko‘rib chiqildi.');
        }

        if ($this->comment) {
            $message->line('Izoh: ' . $this->comment);
        }

        $message->line('Batafsil ma’lumot uchun profilingizga kiring.');
        return $message;
    }


    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
