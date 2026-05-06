<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'site_logo',
        'footer_logo',
        'phone',
        'email',
        'address',
        'facebook',
        'x',
        'instagram',
    ];
}
