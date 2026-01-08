<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VideoQuality extends Model
{
    protected $fillable = [
        'quality',
        'description',
        'status'
    ];
}
