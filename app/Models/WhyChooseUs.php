<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WhyChooseUs extends Model
{
    use HasFactory;

    protected $table = 'why_choose_us';

    protected $fillable = [
        'main_title',
        'description',
        'service_1_title',
        'service_1_description',
        'service_2_title',
        'service_2_description',
        'service_3_title',
        'service_3_description',
        'image_1',
        'image_2',
        'image_3',
        'image_4',
    ];
}
