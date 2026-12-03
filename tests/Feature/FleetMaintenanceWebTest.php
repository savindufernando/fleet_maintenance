<?php

use App\Models\Admin;
use App\Models\ServiceParts;
use App\Models\Technician;
use App\Models\User;
use App\Models\Vehicles;
use Tests\TestCase;

function createFleetVehicle(array $overrides = []): Vehicles
{
    return Vehicles::factory()->create($overrides);
}

function createFleetRecord(TestCase $testCase, Technician $technician, string $vin, array $overrides = []): array
{
    return $testCase->actingAs($technician, 'technician')
        ->postJson('/records', [
            'vin' => $vin,
            'service_type' => 'oil change',
            'cost' => '49.95',
            'date' => '2026-10-14',
            ...$overrides,
        ])
        ->assertCreated()
        ->json();
}

it('logs admins in with the admin table and logs them out', function () {
    $admin = Admin::factory()->create();

    $this->get('/admin/login')->assertOk()->assertViewIs('admin.login');

    $this->post('/admin/login', [
        'email' => $admin->email,
        'password' => 'password',
    ])->assertRedirect(route('admin.dashboard'));

    $this->assertAuthenticatedAs($admin, 'admin');

    $this->post('/admin/logout')->assertRedirect(route('admin.login'));
    $this->assertGuest('admin');
});

it('logs technicians in using their separate session guard', function () {
    $technician = Technician::factory()->create();

    $this->get('/technician/login')->assertOk()->assertViewIs('technician.login');

    $this->post('/technician/login', [
        'email' => $technician->email,
        'password' => 'password',
    ])->assertRedirect(route('technician.dashboard'));

    $this->assertAuthenticatedAs($technician, 'technician');
});

it('protects the technician dashboard and displays fleet data for the signed-in technician', function () {
    $technician = Technician::factory()->create();
    $otherTechnician = Technician::factory()->create();
    $vehicle = createFleetVehicle();
    $servicePart = ServiceParts::factory()->create(['part_name' => 'Oil filter']);
    $this->get('/technician/dashboard')->assertRedirect(route('technician.login'));

    $record = createFleetRecord($this, $technician, $vehicle->vin);
    createFleetRecord($this, $otherTechnician, $vehicle->vin, [
        'service_type' => 'brake inspection',
        'date' => '2026-10-15',
    ]);

    $this->actingAs($technician, 'technician')
        ->get(route('technician.dashboard'))
        ->assertOk()
        ->assertViewIs('technician.dashboard')
        ->assertSee($vehicle->vin)
        ->assertSee('oil change')
        ->assertDontSee('brake inspection')
        ->assertSee($servicePart->part_name)
        ->assertSee(route('records.service-parts.store', $record['id']));
});

it('lets technicians manage vehicles and records from the plain HTML dashboard', function () {
    $technician = Technician::factory()->create();
    $servicePart = ServiceParts::factory()->create([
        'part_name' => 'Oil filter',
        'part_cost' => '12.50',
    ]);
    $this->actingAs($technician, 'technician');

    $this->post('/vehicles', [
        'make' => 'Toyota',
        'model' => 'Corolla',
        'year' => 2024,
        'vin' => '1HGCM82633A004352',
        'license_plate' => 'ABC1234',
        'vehicle_type' => 'sedan',
    ])->assertRedirect(route('technician.dashboard'));

    $this->assertDatabaseHas('vehicles', ['vin' => '1HGCM82633A004352']);

    $this->post('/records', [
        'vin' => '1HGCM82633A004352',
        'service_type' => 'oil change',
        'cost' => '49.95',
        'date' => '2026-10-14',
    ])->assertRedirect(route('technician.dashboard'));

    $record = $technician->maintenanceRecords()->firstOrFail();

    $this->post(route('records.service-parts.store', $record), [
        'service_part_id' => $servicePart->id,
        'quantity' => 2,
    ])->assertRedirect(route('technician.dashboard'));

    $this->assertDatabaseHas('maintenance_record_service_part', [
        'maintenance_record_id' => $record->id,
        'service_part_id' => $servicePart->id,
        'quantity' => 2,
        'total_cost' => '25.00',
    ]);

    $this->patch(route('records.partial-update', $record), [
        'service_type' => 'full service',
        'cost' => '80.00',
        'date' => '2026-10-15',
    ])->assertRedirect(route('technician.dashboard'));

    $this->assertDatabaseHas('maintenance_records', [
        'id' => $record->id,
        'service_type' => 'full service',
        'service_cost' => '80.00',
    ]);

    $this->delete(route('records.destroy', $record))->assertRedirect(route('technician.dashboard'));
    $this->assertDatabaseMissing('maintenance_records', ['id' => $record->id]);
});

it('shows duplicate maintenance records as a form validation error', function () {
    $technician = Technician::factory()->create();
    $vehicle = createFleetVehicle();
    createFleetRecord($this, $technician, $vehicle->vin);

    $this->actingAs($technician, 'technician')
        ->post('/records', [
            'vin' => $vehicle->vin,
            'service_type' => 'oil change',
            'cost' => '80.00',
            'date' => '2026-10-14',
        ])
        ->assertRedirect(route('technician.dashboard'))
        ->assertSessionHasErrors('date');

    $this->assertDatabaseCount('maintenance_records', 1);
});

it('protects admin pages and renders each admin view', function () {
    $technician = Technician::factory()->create();
    $vehicle = createFleetVehicle();
    $servicePart = ServiceParts::factory()->create();
    createFleetRecord($this, $technician, $vehicle->vin);

    $this->get('/admin/dashboard')->assertRedirect(route('admin.login'));

    $admin = Admin::factory()->create();
    $this->actingAs($admin, 'admin')
        ->get('/admin/dashboard')
        ->assertOk()
        ->assertViewIs('admin.dashboard');

    $this->get('/admin/technicians')
        ->assertOk()
        ->assertViewIs('admin.technicians.index')
        ->assertSee($technician->email);
    $this->get('/admin/service-parts')
        ->assertOk()
        ->assertViewIs('admin.service-parts.index')
        ->assertSee($servicePart->part_name);
    $this->get('/admin/vehicles')
        ->assertOk()
        ->assertViewIs('admin.vehicles.index')
        ->assertSee($vehicle->vin);
    $this->get('/admin/maintenance-records')
        ->assertOk()
        ->assertViewIs('admin.maintenance-records.index')
        ->assertSee('oil change');
});

it('lets admins create technicians and service parts from forms', function () {
    $admin = Admin::factory()->create();
    $this->actingAs($admin, 'admin');

    $this->post('/admin/technicians', [
        'name' => 'Morgan Lee',
        'email' => 'morgan@example.test',
        'phone_number' => '555-0134',
        'description' => 'Senior mechanic',
        'password' => 'secure-password',
    ])->assertRedirect(route('admin.technicians.index'));

    $this->assertDatabaseHas('technicians', [
        'email' => 'morgan@example.test',
        'phone_number' => '555-0134',
    ]);

    $this->post('/admin/service-parts', [
        'part_name' => 'Oil filter',
        'part_cost' => '12.50',
    ])->assertRedirect(route('admin.service-parts.index'));

    $this->assertDatabaseHas('service_parts', [
        'part_name' => 'Oil filter',
        'part_cost' => '12.50',
    ]);
});

it('prevents a technician session from opening admin pages', function () {
    $technician = Technician::factory()->create();

    $this->actingAs($technician, 'technician')
        ->get('/admin/dashboard')
        ->assertRedirect(route('admin.login'));
});

it('lets technicians create vehicles and validates VIN length', function () {
    $technician = Technician::factory()->create();

    $this->actingAs($technician, 'technician')->postJson('/vehicles', [
        'make' => 'Toyota',
        'model' => 'Corolla',
        'year' => 2024,
        'vin' => '1HGCM82633A004352',
        'license_plate' => 'ABC1234',
        'vehicle_type' => 'sedan',
    ])->assertCreated();

    $this->assertDatabaseHas('vehicles', [
        'vin' => '1HGCM82633A004352',
        'vehicle_type' => 'sedan',
    ]);

    $this->actingAs($technician, 'technician')->postJson('/vehicles', [
        'make' => 'Toyota',
        'model' => 'Corolla',
        'year' => 2024,
        'vin' => 'TOO-SHORT',
        'license_plate' => 'ABC1235',
        'vehicle_type' => 'sedan',
    ])->assertUnprocessable()
        ->assertJsonValidationErrors('vin');
});

it('creates maintenance records and returns 409 for duplicate service entries', function () {
    $technician = Technician::factory()->create();
    $vehicle = createFleetVehicle(['vin' => '1HGCM82633A004352']);

    $record = createFleetRecord($this, $technician, $vehicle->vin);

    expect($record['id'])->toBeInt();
    $this->assertDatabaseHas('maintenance_records', [
        'id' => $record['id'],
        'vehicle_id' => $vehicle->id,
        'vin' => $vehicle->vin,
        'technician_id' => $technician->id,
        'service_type' => 'oil change',
        'service_cost' => '49.95',
    ]);

    $this->actingAs($technician, 'technician')->postJson('/records', [
        'vin' => $vehicle->vin,
        'service_type' => 'oil change',
        'cost' => '80',
        'date' => '2026-10-14',
    ])->assertConflict();
});

it('rejects negative costs and costs with more than two decimal places', function (string $cost) {
    $technician = Technician::factory()->create();
    $vehicle = createFleetVehicle();

    $this->actingAs($technician, 'technician')->postJson('/records', [
        'vin' => $vehicle->vin,
        'service_type' => 'inspection',
        'cost' => $cost,
        'date' => '2026-10-14',
    ])->assertUnprocessable()
        ->assertJsonValidationErrors('cost');

    $this->assertDatabaseCount('maintenance_records', 0);
})->with([
    'negative amount' => '-0.01',
    'excess precision' => '20.999',
]);

it('filters records by VIN or service type and returns empty matches', function () {
    $technician = Technician::factory()->create();
    $vehicle = createFleetVehicle(['vin' => '1HGCM82633A004352']);
    $otherVehicle = createFleetVehicle(['vin' => '1FTFW1E50PFA00001']);

    createFleetRecord($this, $technician, $vehicle->vin);
    createFleetRecord($this, $technician, $otherVehicle->vin, [
        'service_type' => 'tire rotation',
        'date' => '2026-10-15',
    ]);

    $this->actingAs($technician, 'technician')
        ->getJson('/records?vin='.$vehicle->vin)
        ->assertOk()
        ->assertJsonCount(1);

    $this->getJson('/records?serviceType=tire%20rotation')->assertOk()->assertJsonCount(1);
    $this->getJson('/records?service_type=brakes')->assertOk()->assertExactJson([]);
});

it('lets technicians update and delete only their own records', function () {
    $technician = Technician::factory()->create();
    $otherTechnician = Technician::factory()->create();
    $vehicle = createFleetVehicle();
    $record = createFleetRecord($this, $technician, $vehicle->vin);

    $this->actingAs($otherTechnician, 'technician')
        ->getJson('/records/'.$record['id'])
        ->assertNotFound();

    $this->actingAs($technician, 'technician')
        ->patchJson('/records/'.$record['id'], ['cost' => '100.25'])
        ->assertOk()
        ->assertJsonPath('service_cost', '100.25');

    $this->putJson('/records/'.$record['id'], [
        'vin' => $vehicle->vin,
        'service_type' => 'oil change',
        'cost' => '110.25',
        'date' => '2026-10-14',
    ])->assertOk()->assertJsonPath('service_cost', '110.25');

    $this->assertDatabaseHas('maintenance_records', [
        'id' => $record['id'],
        'service_cost' => '110.25',
    ]);

    $this->deleteJson('/records/'.$record['id'])->assertNoContent();
    $this->assertDatabaseMissing('maintenance_records', ['id' => $record['id']]);
});

it('shows attached service parts on the admin maintenance record page', function () {
    $admin = Admin::factory()->create();
    $technician = Technician::factory()->create();
    $vehicle = createFleetVehicle();
    $servicePart = ServiceParts::factory()->create([
        'part_name' => 'Oil filter',
        'part_cost' => '12.50',
    ]);
    $record = createFleetRecord($this, $technician, $vehicle->vin);

    $this->actingAs($technician, 'technician')
        ->postJson('/records/'.$record['id'].'/service-parts', [
            'service_part_id' => $servicePart->id,
            'quantity' => 3,
        ])->assertCreated();

    $this->assertDatabaseHas('maintenance_record_service_part', [
        'maintenance_record_id' => $record['id'],
        'service_part_id' => $servicePart->id,
        'quantity' => 3,
        'total_cost' => '37.50',
    ]);

    $this->actingAs($admin, 'admin')
        ->get('/admin/maintenance-records/'.$record['id'])
        ->assertOk()
        ->assertViewIs('admin.maintenance-records.show')
        ->assertSee('Oil filter')
        ->assertSee('37.50');
});

it('does not authenticate regular users as admins', function () {
    $user = User::factory()->create([
        'email' => 'admin@example.test',
        'password' => 'password',
    ]);

    $this->actingAs($user)->get('/admin/dashboard')->assertRedirect(route('admin.login'));

    $this->post('/admin/login', [
        'email' => 'admin@example.test',
        'password' => 'password',
    ])->assertSessionHasErrors('email');
});
