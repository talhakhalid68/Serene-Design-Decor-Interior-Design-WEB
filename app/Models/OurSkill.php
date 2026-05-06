<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OurSkill extends Model
{
    use HasFactory;

    protected $fillable = [
        'section_title',
        'description',
        'skill_1_name',
        'skill_1_percentage',
        'skill_2_name',
        'skill_2_percentage',
        'skill_3_name',
        'skill_3_percentage',
        'team_description',
        'image_1',
        'image_2',
        'image_3',
    ];
}
