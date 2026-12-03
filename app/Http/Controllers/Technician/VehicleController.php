<?php

namespace App\Http\Controllers\Technician;

use App\Http\Controllers\Controller;
use App\Models\Vehicles;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'make' => ['required', 'string', 'max:255'],
            'model' => ['required', 'string', 'max:255'],
            'year' => ['required', 'integer', 'min:1886', 'max:'.(now()->year + 1)],
            'vin' => ['required', 'string', 'size:17', 'unique:vehicles,vin'],
            'license_plate' => ['required', 'string', 'max:32', 'unique:vehicles,license_plate'],
            'vehicle_type' => ['required', 'string', 'max:100'],
        ]);

        $vehicle = Vehicles::query()->create($validated);

        if (! $request->expectsJson()) {
            return redirect()->route('technician.dashboard')->with('status', 'Vehicle added.');
        }

        return response()->json($vehicle, 201);
    }
}
