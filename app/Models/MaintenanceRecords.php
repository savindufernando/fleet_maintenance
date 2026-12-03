<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class MaintenanceRecords extends Model
{
    protected $table = 'maintenance_records';

    protected $fillable = [
        'vehicle_id',
        'vin',
        'service_type',
        'service_cost',
        'service_date',
        'technician_id',
    ];

    protected function casts(): array
    {
        return [
            'service_cost' => 'decimal:2',
            'service_date' => 'date',
        ];
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicles::class, 'vehicle_id');
    }

    public function technician(): BelongsTo
    {
        return $this->belongsTo(Technician::class, 'technician_id');
    }

    public function serviceParts(): BelongsToMany
    {
        return $this->belongsToMany(
            ServiceParts::class,
            'maintenance_record_service_part',
            'maintenance_record_id',
            'service_part_id',
        )->withPivot(['quantity', 'total_cost'])->withTimestamps();
    }
}
