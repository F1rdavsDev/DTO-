<?php

namespace App\Observers;

use App\Models\JobApplication;
use Illuminate\Support\Facades\Storage;

class JobApplicationObserver
{
    public function deleting(JobApplication $application)
    {
        if ($application->resume && Storage::disk('public')->exists($application->resume)) {
            Storage::disk('public')->delete($application->resume);
        }
    }
}
