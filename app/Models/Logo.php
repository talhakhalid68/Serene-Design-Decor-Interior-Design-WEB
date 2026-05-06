<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Logo extends Model
{
    protected $fillable = [
        'image_path',
    ];
    
    protected $table = 'logos'; // or whatever your table name is
}