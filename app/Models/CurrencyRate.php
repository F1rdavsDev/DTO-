<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CurrencyRate extends Model
{
    use HasFactory;

    protected $fillable = ['currency', 'rate', 'rate_date'];

    protected $casts = [
        'rate'      => 'decimal:2',
        'rate_date' => 'date',
    ];
}

