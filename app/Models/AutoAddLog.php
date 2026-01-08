<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AutoAddLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'content_type',
        'content_title',
        'tmdb_id',
        'status',
        'message',
    ];
}
