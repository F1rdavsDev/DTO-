<?php

namespace App\Models;

use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobPost extends Model
{
    use HasFactory, Translatable;
    public array $translatedAttributes = ['title', 'slug', 'description'];

    protected $fillable = [
        'company_id', 'category_id',
        'salary_from', 'salary_to', 'salary_currency',
        'location', 'job_type', 'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function category()
    {
        return $this->belongsTo(JobCategory::class, 'category_id');
    }

    public function applications()
    {
        return $this->hasMany(JobApplication::class);
    }

    public function savedBy()
    {
        return $this->hasMany(SavedJob::class);
    }

    public function translations()
    {
        return $this->hasMany(JobPostTranslation::class);
    }
}
