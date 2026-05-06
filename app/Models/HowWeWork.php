<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HowWeWork extends Model
{
    use HasFactory;

    protected $table = 'how_we_work';

    protected $fillable = [
        'section_title',
        'section_description',
        'stage_1_title',
        'stage_1_description',
        'stage_1_icon',
        'stage_2_title',
        'stage_2_description',
        'stage_2_icon',
        'stage_3_title',
        'stage_3_description',
        'stage_3_icon',
        'stage_4_title',
        'stage_4_description',
        'stage_4_icon',
    ];
}
