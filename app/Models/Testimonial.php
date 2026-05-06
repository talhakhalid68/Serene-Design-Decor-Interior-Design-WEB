<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $fillable = [
        'name',
        'profession',
        'comment',
        'rating',
        'image'
    ];
    
    protected $table = 'testimonials'; // or whatever your table name is
}