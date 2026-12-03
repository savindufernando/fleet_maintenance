<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use models\MaintenanceRecord;

class ServiceParts extends Pivot
{
    //
    protected $fillable = [
        'maintenance_record_id',
        'partName',
        'partCost',
    ];
    public function maintenanceRecord()
    {
        return $this->belongsTo(MaintenanceRecord::class, 'maintenance_record_id');
    }
}
