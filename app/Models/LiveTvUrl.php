<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LiveTvUrl extends Model
{
    protected $fillable = [
        'live_tv_id',
        'stream_key',
        'url_for',
        'source',
        'label',
        'quality',
        'url',
    ];
}
