<?php

namespace App\Http\Controllers\Technician;

use App\Http\Controllers\Controller;
use App\Models\MaintenanceRecords;
use App\Models\MaintenanceRecordsServiceParts;
use App\Models\ServiceParts;
use App\Models\Technician;
use App\Models\Vehicles;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MaintenanceRecordController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $technician = $this->authenticatedTechnician($request);
        $serviceType = $request->query('serviceType', $request->query('service_type'));

        $records = $technician->maintenanceRecords()
            ->with(['vehicle', 'serviceParts'])
            ->when($request->query('vin') !== null, fn ($query) => $query->where('vin', $request->query('vin')))
            ->when($serviceType !== null, fn ($query) => $query->where('service_type', $serviceType))
            ->orderBy('id')
            ->get();

        return response()->json($records);
    }

    public function show(Request $request, MaintenanceRecords $maintenanceRecord): JsonResponse
    {
        $this->assertRecordBelongsToTechnician($request, $maintenanceRecord);

        return response()->json($maintenanceRecord->load(['vehicle', 'serviceParts']));
    }

    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $technician = $this->authenticatedTechnician($request);
        $validated = $request->validate([
            'vin' => ['required', 'string', 'size:17', 'exists:vehicles,vin'],
            'service_type' => ['required', 'string', 'max:255'],
            'cost' => ['required', 'numeric', 'min:0', 'decimal:0,2'],
            'date' => ['required', 'date_format:Y-m-d'],
        ]);
        $vehicle = Vehicles::query()->where('vin', $validated['vin'])->firstOrFail();

        if ($this->duplicateExists($validated['vin'], $validated['service_type'], $validated['date'])) {
            return $this->duplicateResponse($request);
        }

        try {
            $record = DB::transaction(fn () => $technician->maintenanceRecords()->create([
                'vehicle_id' => $vehicle->id,
                'vin' => $vehicle->vin,
                'service_type' => $validated['service_type'],
                'service_cost' => $validated['cost'],
                'service_date' => $validated['date'],
            ]));
        } catch (UniqueConstraintViolationException) {
            return $this->duplicateResponse($request);
        }

        if (! $request->expectsJson()) {
            return redirect()->route('technician.dashboard')->with('status', 'Maintenance record added.');
        }

        return response()->json($record->load(['vehicle', 'serviceParts']), 201);
    }

    public function update(
        Request $request,
        MaintenanceRecords $maintenanceRecord,
    ): JsonResponse|RedirectResponse {
        $technician = $this->authenticatedTechnician($request);
        $this->assertRecordBelongsToTechnician($request, $maintenanceRecord);
        $presenceRules = $request->isMethod('put') ? ['required'] : ['sometimes', 'required'];

        $validated = $request->validate([
            'vin' => [...$presenceRules, 'string', 'size:17', 'exists:vehicles,vin'],
            'service_type' => [...$presenceRules, 'string', 'max:255'],
            'cost' => [...$presenceRules, 'numeric', 'min:0', 'decimal:0,2'],
            'date' => [...$presenceRules, 'date_format:Y-m-d'],
        ]);

        if ($validated === []) {
            return response()->json(['message' => 'At least one field is required.'], 422);
        }

        $vin = $validated['vin'] ?? $maintenanceRecord->vin;
        $serviceType = $validated['service_type'] ?? $maintenanceRecord->service_type;
        $date = $validated['date'] ?? Carbon::parse($maintenanceRecord->service_date)->toDateString();

        if ($this->duplicateExists($vin, $serviceType, $date, $maintenanceRecord->id)) {
            return $this->duplicateResponse($request);
        }

        try {
            DB::transaction(function () use ($validated, $vin, $serviceType, $date, $maintenanceRecord): void {
                if (array_key_exists('vin', $validated)) {
                    $vehicle = Vehicles::query()->where('vin', $vin)->firstOrFail();
                    $maintenanceRecord->vehicle_id = $vehicle->id;
                    $maintenanceRecord->vin = $vehicle->vin;
                }

                if (array_key_exists('service_type', $validated)) {
                    $maintenanceRecord->service_type = $serviceType;
                }

                if (array_key_exists('cost', $validated)) {
                    $maintenanceRecord->service_cost = $validated['cost'];
                }

                if (array_key_exists('date', $validated)) {
                    $maintenanceRecord->service_date = $date;
                }

                $maintenanceRecord->save();
            });
        } catch (UniqueConstraintViolationException) {
            return $this->duplicateResponse($request);
        }

        if (! $request->expectsJson()) {
            return redirect()->route('technician.dashboard')->with('status', 'Maintenance record updated.');
        }

        return response()->json($maintenanceRecord->refresh()->load(['vehicle', 'serviceParts']));
    }

    public function destroy(
        Request $request,
        MaintenanceRecords $maintenanceRecord,
    ): JsonResponse|RedirectResponse {
        $this->assertRecordBelongsToTechnician($request, $maintenanceRecord);
        $maintenanceRecord->delete();

        if (! $request->expectsJson()) {
            return redirect()->route('technician.dashboard')->with('status', 'Maintenance record deleted.');
        }

        return response()->json(null, 204);
    }

    public function attachServicePart(
        Request $request,
        MaintenanceRecords $maintenanceRecord,
    ): JsonResponse|RedirectResponse {
        $this->assertRecordBelongsToTechnician($request, $maintenanceRecord);
        $request->validate([
            'service_part_id' => ['required', 'integer', 'exists:service_parts,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);
        $servicePartId = $request->integer('service_part_id');
        $quantity = $request->integer('quantity');

        $servicePart = ServiceParts::query()->whereKey($servicePartId)->firstOrFail();
        $existingPart = MaintenanceRecordsServiceParts::query()
            ->where('maintenance_record_id', $maintenanceRecord->id)
            ->where('service_part_id', $servicePart->id)
            ->exists();

        if ($existingPart) {
            return $this->duplicateServicePartResponse($request);
        }

        try {
            $recordPart = DB::transaction(fn () => MaintenanceRecordsServiceParts::query()->create([
                'maintenance_record_id' => $maintenanceRecord->id,
                'service_part_id' => $servicePart->id,
                'quantity' => $quantity,
                'total_cost' => number_format((float) $servicePart->part_cost * $quantity, 2, '.', ''),
            ]));
        } catch (UniqueConstraintViolationException) {
            return $this->duplicateServicePartResponse($request);
        }

        if (! $request->expectsJson()) {
            return redirect()->route('technician.dashboard')->with('status', 'Service part added to record.');
        }

        return response()->json($recordPart->load('servicePart'), 201);
    }

    private function authenticatedTechnician(Request $request): Technician
    {
        $technician = Auth::guard('technician')->user();

        abort_unless($technician instanceof Technician, 403);

        return $technician;
    }

    private function assertRecordBelongsToTechnician(Request $request, MaintenanceRecords $maintenanceRecord): void
    {
        $technician = $this->authenticatedTechnician($request);

        abort_unless($maintenanceRecord->technician_id === $technician->id, 404);
    }

    private function duplicateExists(string $vin, string $serviceType, string $date, ?int $exceptId = null): bool
    {
        return MaintenanceRecords::query()
            ->where('vin', $vin)
            ->where('service_type', $serviceType)
            ->whereDate('service_date', $date)
            ->when($exceptId !== null, fn ($query) => $query->whereKeyNot($exceptId))
            ->exists();
    }

    private function duplicateResponse(Request $request): JsonResponse|RedirectResponse
    {
        $message = 'A service record already exists for this VIN, service type, and date.';

        if (! $request->expectsJson()) {
            return redirect()->route('technician.dashboard')->withErrors(['date' => $message])->withInput();
        }

        return response()->json([
            'message' => $message,
        ], 409);
    }

    private function duplicateServicePartResponse(Request $request): JsonResponse|RedirectResponse
    {
        $message = 'This service part is already attached to the record.';

        if (! $request->expectsJson()) {
            return redirect()->route('technician.dashboard')->withErrors(['service_part_id' => $message]);
        }

        return response()->json(['message' => $message], 409);
    }
}
