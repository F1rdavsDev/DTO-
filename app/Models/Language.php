<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Language extends Model
{
    use HasFactory;
    
    protected $fillable = ['name', 'prefix', 'is_active'];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}

