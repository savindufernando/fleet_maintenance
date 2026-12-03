<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;
use models\MaintenanceRecords;
use models\ServiceParts;

class MaintenanceRecordsServiceParts extends Pivot
{
    //
    protected $fillable = [
        'maintenance_record_id',
        'service_part_id',
        'quantity',
        'totalCost'
    ];

    public function maintenanceRecord()
    {
        return $this->belongsTo(MaintenanceRecords::class, 'maintenance_record_id');
    }
    public function servicePart()
    {
        return $this->belongsTo(ServiceParts::class, 'service_part_id');
    }
}
