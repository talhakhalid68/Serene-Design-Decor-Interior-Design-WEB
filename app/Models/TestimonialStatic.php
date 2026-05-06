<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TestimonialStatic extends Model
{
    protected $fillable = [
        'description',
        'image'
    ];
    
    protected $table = 'testimonial_statics'; 
}