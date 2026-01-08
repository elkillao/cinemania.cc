<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlanCredential extends Model
{
    protected $table = 'plan_credentials';
    protected $fillable = [
        'plan_id',
        'title',
        'value'
    ];
}
