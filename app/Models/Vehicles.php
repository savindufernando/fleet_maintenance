<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehicles extends Model
{
    use HasFactory;

    protected $table = 'vehicles';

    protected $fillable = [
        'make',
        'model',
        'year',
        'vin',
        'license_plate',
        'vehicle_type',
    ];

    protected function casts(): array
    {
        return [
            'year' => 'integer',
        ];
    }

    public function maintenanceRecords(): HasMany
    {
        return $this->hasMany(MaintenanceRecords::class, 'vehicle_id');
    }
}
