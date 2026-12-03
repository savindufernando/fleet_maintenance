<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class ServiceParts extends Model
{
    use HasFactory;

    protected $table = 'service_parts';

    protected $fillable = [
        'part_name',
        'part_cost',
    ];

    protected function casts(): array
    {
        return [
            'part_cost' => 'decimal:2',
        ];
    }

    public function maintenanceRecords(): BelongsToMany
    {
        return $this->belongsToMany(
            MaintenanceRecords::class,
            'maintenance_record_service_part',
            'service_part_id',
            'maintenance_record_id',
        )->withPivot(['quantity', 'total_cost'])->withTimestamps();
    }
}
