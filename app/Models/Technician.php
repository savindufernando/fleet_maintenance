<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class Technician extends Pivot
{
    //
    protected $fillable = [
        'name',
        'email',
        'phone_number',
        'description',
        'password'
    ];
}
