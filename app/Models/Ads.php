<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ads extends Model
{
    protected $fillable = ['title', 'position', 'content', 'type', 'content', 'status', 'start_date', 'end_date', 'banner', 'redirect_url','video_link', 'size', 'total_views', 'views_count', 'ad_duration', 'skip_after', 'frequency_capping', 'start_time', 'end_time'];
}
