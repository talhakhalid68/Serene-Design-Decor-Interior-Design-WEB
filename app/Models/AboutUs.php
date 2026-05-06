<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AboutUs extends Model
{
    use HasFactory;

    protected $table = 'about_us';

    protected $fillable = [
        'left_image',
        'left_image_2',
        'experience_stat',
        'feedback_stat',
        'main_title',
        'description',
        'advantage_1',
        'advantage_2',
        'contact_person',
        'phone',
        'button_text',
        'button_url',
    ];
}
