<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'video_type',
        'video_type_desc',
        'primary_menu',
        'footer_menu',
        'slug',
    ];
}
