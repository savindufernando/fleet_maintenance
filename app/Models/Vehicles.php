<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class Vehicles extends Pivot
{
    //
    protected $fillable = [
        'make',
        'model',
        'year',
        'vin',
        'license_plate',
        'serviceType',
        'serviceCost',
        'serviceDate',
        'vehicleType'
    ];
}
