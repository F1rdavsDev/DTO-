<?php

namespace App\Models;

use App\Models\JobPost;
use Illuminate\Database\Eloquent\Model;

class JobPostTranslation extends Model
{
    public $timestamps = false;

    protected $fillable = ['title', 'slug', 'description'];

    public function jobPost()
    {
        return $this->belongsTo(JobPost::class);
    }
}
