<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MaintenanceRecords;
use Illuminate\View\View;

class MaintenanceRecordController extends Controller
{
    public function index(): View
    {
        return view('admin.maintenance-records.index', [
            'records' => MaintenanceRecords::query()
                ->with(['vehicle', 'technician', 'serviceParts'])
                ->latest()
                ->get(),
        ]);
    }

    public function show(MaintenanceRecords $maintenanceRecord): View
    {
        return view('admin.maintenance-records.show', [
            'record' => $maintenanceRecord->load(['vehicle', 'technician', 'serviceParts']),
        ]);
    }
}
