<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use App\Models\JobPost;

class NewJobPostNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $jobPost;

    public function __construct(JobPost $jobPost)
    {
        $this->jobPost = $jobPost;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Yangi ish joyi e’lon qilindi')
            ->greeting('Salom!')
            ->line('Sizning kompaniyangiz nomidan yangi ish joyi e’lon qilindi:')
            ->line('Sarlavha: ' . $this->jobPost->title)
            ->action('E’lonni ko‘rish', url('/jobs/' . $this->jobPost->slug))
            ->line('Rahmat!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            'job_post_id' => $this->jobPost->id,
            'title' => $this->jobPost->title,
            'slug' => $this->jobPost->slug,
        ];
    }
}
