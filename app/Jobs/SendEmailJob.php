<?php

namespace App\Jobs;

use App\Models\User;
use App\Mail\SendSmsToMail;
use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\Mail;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class SendEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public User $user;
    public string $smsText;

    public function __construct(User $user, string $smsText)
    {
        $this->user = $user;
        $this->smsText = $smsText;
    }

    public function handle(): void
    {
        Mail::to($this->user->email)->send(new SendSmsToMail($this->user, $this->smsText));
    }
}
