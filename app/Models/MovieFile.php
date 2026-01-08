<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MovieFile extends Model
{
    protected $fillable = [
        'video_id',
        'file_source',
        'source_type',
        'file_url',
        'label',
        'order',
        'stream_key'
    ];
}
