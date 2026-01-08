<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MovieRequest extends Model
{
    protected $fillable = [
        'name',
        'email',
        'movie_name',
        'message',
        'status',
    ];

    protected $casts = [
        'status' => 'string',
    ];
}
