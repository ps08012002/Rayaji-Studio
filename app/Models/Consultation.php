<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Consultation extends Model
{
    protected $fillable = [
        'name',
        'contact',
        'service',
        'deadline',
        'brief',
        'status',
    ];
}
