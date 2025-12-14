<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mashrut extends Model
{
    use HasFactory;
    protected $table = 'mashrutlar';

    protected $fillable = [
        'viloyat',
        'tuman',
        'manzil_nomi',
        'rasm',
        'manzil_linki',
    ];
}
