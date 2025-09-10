<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Astrotomic\Translatable\Translatable;

class JobCategory extends Model
{
    use HasFactory, Translatable;

    public $translatedAttributes = ['name', 'slug'];
    protected $fillable = ['is_active'];


    public function translations()
    {
        return $this->hasMany(JobCategoryTranslation::class);
    }
    
    public function translation()
    {
        return $this->hasOne(JobCategoryTranslation::class)->where('locale', app()->getLocale());
    }
    
}
