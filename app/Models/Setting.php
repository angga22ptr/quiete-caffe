<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'store_name',
        'tagline',
        'address',
        'phone',
        'email',
        'logo',
        'receipt_footer',
        'qris_image',
    ];
}