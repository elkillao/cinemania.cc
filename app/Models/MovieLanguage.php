<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MovieLanguage extends Model
{
    protected $fillable = [
        'name',
        'description',
        'slug',
        'status'
    ];
}
