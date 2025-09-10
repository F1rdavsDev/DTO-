<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\JobPost;
use Carbon\Carbon;

class CleanupOldJobs extends Command
{
    protected $signature = 'app:cleanup-old-jobs';
    protected $description = 'Muddati o‘tgan yoki faol bo‘lmagan ish e’lonlarini o‘chirish';
    public function handle()
    {
        $deleted = JobPost::where('is_active', false)
            ->orWhere('created_at', '<', Carbon::now()->subDays(30))
            ->delete();

        $this->info("$deleted ta muddati o‘tgan  ish e’lonlari o‘chirildi!");
    }
}
