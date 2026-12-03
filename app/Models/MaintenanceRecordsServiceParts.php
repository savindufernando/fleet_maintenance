<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaintenanceRecordsServiceParts extends Model
{
    protected $table = 'maintenance_record_service_part';

    protected $fillable = [
        'maintenance_record_id',
        'service_part_id',
        'quantity',
        'total_cost',
    ];

    public function maintenanceRecord(): BelongsTo
    {
        return $this->belongsTo(MaintenanceRecords::class, 'maintenance_record_id');
    }

    public function servicePart(): BelongsTo
    {
        return $this->belongsTo(ServiceParts::class, 'service_part_id');
    }
}
