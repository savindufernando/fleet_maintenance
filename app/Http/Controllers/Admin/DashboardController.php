<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MaintenanceRecords;
use App\Models\ServiceParts;
use App\Models\Technician;
use App\Models\Vehicles;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'technicianCount' => Technician::query()->count(),
            'servicePartCount' => ServiceParts::query()->count(),
            'vehicleCount' => Vehicles::query()->count(),
            'maintenanceRecordCount' => MaintenanceRecords::query()->count(),
        ]);
    }
}
