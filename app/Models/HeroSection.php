<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HeroSection extends Model
{
    use HasFactory;

    protected $fillable = [
        'title_1',
        'title_2',
        'description',
        'video',
        'btn_1',
        'btn_1_url',
        'btn_2',
        'btn_2_url',
    ];
}
