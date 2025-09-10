<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class JobCategoryTranslation extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = ['locale', 'name', 'slug'];

    public function jobCategory()
{
    return $this->belongsTo(JobCategory::class);
}

}
