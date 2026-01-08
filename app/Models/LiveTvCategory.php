<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LiveTvCategory extends Model
{
    protected $fillable = [
        'live_tv_category',
        'live_tv_category_desc',
        'status',
        'slug'
    ];
}
