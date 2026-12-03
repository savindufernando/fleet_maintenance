<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;
use models\Vehicles;
use models\Technician;

class MaintenanceRecords extends Pivot
{
    //
    protected $fillable = [
        'vehicle_id',
        'vin',
        'serviceType',
        'serviceCost',
        'serviceDate',
        'technician_id'
    ];
    public function vehicle()
    {
        return $this->belongsTo(Vehicles::class, 'vehicle_id');
    }
    public function technician()
    {
        return $this->belongsTo(Technician::class, 'technician_id');
    }
}
