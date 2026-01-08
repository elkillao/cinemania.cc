<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReviewLikes extends Model
{
    protected $fillable = [
        'user_id',
        'review_id',
    ];
}
