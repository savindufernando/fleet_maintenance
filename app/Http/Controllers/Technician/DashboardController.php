<?php

namespace App\Http\Controllers\Technician;

use App\Http\Controllers\Controller;
use App\Models\ServiceParts;
use App\Models\Technician;
use App\Models\Vehicles;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $technician = $request->user('technician');

        abort_unless($technician instanceof Technician, 403);

        return view('technician.dashboard', [
            'vehicles' => Vehicles::query()->orderBy('make')->orderBy('model')->get(),
            'records' => $technician->maintenanceRecords()
                ->with(['vehicle', 'serviceParts'])
                ->latest('service_date')
                ->get(),
            'serviceParts' => ServiceParts::query()->orderBy('part_name')->get(),
        ]);
    }
}
