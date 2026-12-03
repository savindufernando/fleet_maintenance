<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (DB::connection()->getDriverName() !== 'sqlite') {
            Schema::table('maintenance_record', function (Blueprint $table): void {
                $table->dropForeign('maintenance_record_vin_foreign');
                $table->dropForeign('maintenance_record_technician_id_foreign');
            });

            Schema::table('maintenance_records_service_part', function (Blueprint $table): void {
                $table->dropForeign('maintenance_records_service_part_maintenance_record_id_foreign');
                $table->dropForeign('maintenance_records_service_part_service_part_id_foreign');
            });
        }

        Schema::rename('technician', 'technicians');
        Schema::rename('vehicle', 'vehicles');
        Schema::rename('maintenance_record', 'maintenance_records');
        Schema::rename('service_part', 'service_parts');
        Schema::rename('maintenance_records_service_part', 'maintenance_record_service_part');

        Schema::table('vehicles', function (Blueprint $table): void {
            $table->renameColumn('vehicleType', 'vehicle_type');
        });

        Schema::table('maintenance_records', function (Blueprint $table): void {
            $table->renameColumn('vin', 'vehicle_id');
            $table->renameColumn('serviceType', 'service_type');
            $table->renameColumn('serviceCost', 'service_cost');
            $table->renameColumn('serviceDate', 'service_date');
            $table->char('vin', 17)->nullable();
        });

        Schema::table('service_parts', function (Blueprint $table): void {
            $table->renameColumn('partName', 'part_name');
            $table->renameColumn('partCost', 'part_cost');
        });

        Schema::table('maintenance_record_service_part', function (Blueprint $table): void {
            $table->renameColumn('totalCost', 'total_cost');
        });

        if (DB::table('vehicles')->whereRaw('LENGTH(vin) <> 17')->exists()) {
            throw new RuntimeException('Correct vehicle VIN values to 17 characters before migrating.');
        }

        DB::table('maintenance_records')->update([
            'vin' => DB::raw('(SELECT vehicles.vin FROM vehicles WHERE vehicles.id = maintenance_records.vehicle_id)'),
        ]);

        if (DB::table('maintenance_records')->whereNull('vin')->exists()) {
            throw new RuntimeException('Every maintenance record must reference a vehicle with a VIN.');
        }

        DB::table('technicians')->whereNull('phone_number')->update(['phone_number' => '']);

        Schema::table('technicians', function (Blueprint $table): void {
            $table->string('phone_number')->nullable(false)->change();
        });

        Schema::table('maintenance_records', function (Blueprint $table): void {
            $table->char('vin', 17)->nullable(false)->change();
        });

        if (DB::table('maintenance_records')
            ->select('vin', 'service_type', 'service_date')
            ->groupBy('vin', 'service_type', 'service_date')
            ->havingRaw('COUNT(*) > 1')
            ->exists()) {
            throw new RuntimeException('Resolve duplicate maintenance records before adding the unique constraint.');
        }

        if (DB::table('maintenance_record_service_part')
            ->select('maintenance_record_id', 'service_part_id')
            ->groupBy('maintenance_record_id', 'service_part_id')
            ->havingRaw('COUNT(*) > 1')
            ->exists()) {
            throw new RuntimeException('Resolve duplicate service parts on maintenance records before migrating.');
        }

        Schema::table('maintenance_records', function (Blueprint $table): void {
            $table->unique(['vin', 'service_type', 'service_date']);
        });

        Schema::table('maintenance_record_service_part', function (Blueprint $table): void {
            $table->unique(
                ['maintenance_record_id', 'service_part_id'],
                'record_service_part_unique',
            );
        });

        if (DB::connection()->getDriverName() !== 'sqlite') {
            Schema::table('maintenance_records', function (Blueprint $table): void {
                $table->foreign('vehicle_id')->references('id')->on('vehicles')->cascadeOnDelete();
                $table->foreign('technician_id')->references('id')->on('technicians')->cascadeOnDelete();
            });

            Schema::table('maintenance_record_service_part', function (Blueprint $table): void {
                $table->foreign('maintenance_record_id')->references('id')->on('maintenance_records')->cascadeOnDelete();
                $table->foreign('service_part_id')->references('id')->on('service_parts')->cascadeOnDelete();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('maintenance_records', function (Blueprint $table): void {
            $table->dropUnique('maintenance_records_vin_service_type_service_date_unique');
        });

        Schema::table('maintenance_record_service_part', function (Blueprint $table): void {
            $table->dropUnique('record_service_part_unique');
        });

        if (DB::connection()->getDriverName() !== 'sqlite') {
            Schema::table('maintenance_records', function (Blueprint $table): void {
                $table->dropForeign('maintenance_records_vehicle_id_foreign');
                $table->dropForeign('maintenance_records_technician_id_foreign');
            });

            Schema::table('maintenance_record_service_part', function (Blueprint $table): void {
                $table->dropForeign('maintenance_record_service_part_maintenance_record_id_foreign');
                $table->dropForeign('maintenance_record_service_part_service_part_id_foreign');
            });
        }

        Schema::table('technicians', function (Blueprint $table): void {
            $table->string('phone_number')->nullable()->change();
        });

        Schema::table('vehicles', function (Blueprint $table): void {
            $table->renameColumn('vehicle_type', 'vehicleType');
        });

        Schema::table('maintenance_records', function (Blueprint $table): void {
            $table->dropColumn('vin');
            $table->renameColumn('vehicle_id', 'vin');
            $table->renameColumn('service_type', 'serviceType');
            $table->renameColumn('service_cost', 'serviceCost');
            $table->renameColumn('service_date', 'serviceDate');
        });

        Schema::table('service_parts', function (Blueprint $table): void {
            $table->renameColumn('part_name', 'partName');
            $table->renameColumn('part_cost', 'partCost');
        });

        Schema::table('maintenance_record_service_part', function (Blueprint $table): void {
            $table->renameColumn('total_cost', 'totalCost');
        });

        Schema::rename('maintenance_records', 'maintenance_record');
        Schema::rename('maintenance_record_service_part', 'maintenance_records_service_part');
        Schema::rename('service_parts', 'service_part');
        Schema::rename('vehicles', 'vehicle');
        Schema::rename('technicians', 'technician');

        if (DB::connection()->getDriverName() !== 'sqlite') {
            Schema::table('maintenance_record', function (Blueprint $table): void {
                $table->foreign('vin')->references('id')->on('vehicle')->cascadeOnDelete();
                $table->foreign('technician_id')->references('id')->on('technician')->cascadeOnDelete();
            });

            Schema::table('maintenance_records_service_part', function (Blueprint $table): void {
                $table->foreign('maintenance_record_id')->references('id')->on('maintenance_record')->cascadeOnDelete();
                $table->foreign('service_part_id')->references('id')->on('service_part')->cascadeOnDelete();
            });
        }
    }
};
