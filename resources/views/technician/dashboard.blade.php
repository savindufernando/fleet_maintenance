<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Technician dashboard - Fleet Maintenance</title>
</head>
<body>
    <header>
        <h1>Technician dashboard</h1>
        <p>Signed in as {{ auth('technician')->user()->name }}</p>
        <form method="POST" action="{{ route('technician.logout') }}">
            @csrf
            <button type="submit">Log out</button>
        </form>
        <nav>
            <a href="#add-vehicle">Add vehicle</a>
            <a href="#add-record">Add maintenance record</a>
            <a href="#vehicles">Vehicles</a>
            <a href="#records">Maintenance records</a>
        </nav>
    </header>

    <main>
        @if (session('status'))
            <p role="status">{{ session('status') }}</p>
        @endif

        @if ($errors->any())
            <div role="alert">
                <p>Please correct the following:</p>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section id="add-vehicle">
            <h2>Add vehicle</h2>
            <form method="POST" action="{{ route('vehicles.store') }}">
                @csrf
                <p>
                    <label for="make">Make</label>
                    <input id="make" name="make" value="{{ old('make') }}" required>
                </p>
                <p>
                    <label for="model">Model</label>
                    <input id="model" name="model" value="{{ old('model') }}" required>
                </p>
                <p>
                    <label for="year">Year</label>
                    <input id="year" name="year" type="number" min="1886" max="{{ now()->year + 1 }}" value="{{ old('year') }}" required>
                </p>
                <p>
                    <label for="vin">VIN</label>
                    <input id="vin" name="vin" minlength="17" maxlength="17" value="{{ old('vin') }}" required>
                </p>
                <p>
                    <label for="license_plate">License plate</label>
                    <input id="license_plate" name="license_plate" value="{{ old('license_plate') }}" required>
                </p>
                <p>
                    <label for="vehicle_type">Vehicle type</label>
                    <input id="vehicle_type" name="vehicle_type" value="{{ old('vehicle_type') }}" required>
                </p>
                <button type="submit">Save vehicle</button>
            </form>
        </section>

        <section id="add-record">
            <h2>Add maintenance record</h2>
            @if ($vehicles->isEmpty())
                <p>Add a vehicle before creating a maintenance record.</p>
            @else
                <form method="POST" action="{{ route('records.store') }}">
                    @csrf
                    <p>
                        <label for="record_vin">Vehicle</label>
                        <select id="record_vin" name="vin" required>
                            <option value="">Select a vehicle</option>
                            @foreach ($vehicles as $vehicle)
                                <option value="{{ $vehicle->vin }}" @selected(old('vin') === $vehicle->vin)>
                                    {{ $vehicle->make }} {{ $vehicle->model }} ({{ $vehicle->vin }})
                                </option>
                            @endforeach
                        </select>
                    </p>
                    <p>
                        <label for="service_type">Service type</label>
                        <input id="service_type" name="service_type" value="{{ old('service_type') }}" required>
                    </p>
                    <p>
                        <label for="cost">Cost</label>
                        <input id="cost" name="cost" type="number" min="0" step="0.01" value="{{ old('cost') }}" required>
                    </p>
                    <p>
                        <label for="date">Service date</label>
                        <input id="date" name="date" type="date" value="{{ old('date') }}" required>
                    </p>
                    <button type="submit">Save maintenance record</button>
                </form>
            @endif
        </section>

        <section id="vehicles">
            <h2>Vehicles</h2>
            @if ($vehicles->isEmpty())
                <p>No vehicles have been added.</p>
            @else
                <table>
                    <thead>
                        <tr>
                            <th>Make and model</th>
                            <th>Year</th>
                            <th>VIN</th>
                            <th>License plate</th>
                            <th>Type</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($vehicles as $vehicle)
                            <tr>
                                <td>{{ $vehicle->make }} {{ $vehicle->model }}</td>
                                <td>{{ $vehicle->year }}</td>
                                <td>{{ $vehicle->vin }}</td>
                                <td>{{ $vehicle->license_plate }}</td>
                                <td>{{ $vehicle->vehicle_type }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </section>

        <section id="records">
            <h2>Maintenance records</h2>
            @if ($records->isEmpty())
                <p>You have not added any maintenance records.</p>
            @else
                @foreach ($records as $record)
                    <article>
                        <h3>{{ $record->service_type }} - {{ $record->service_date->format('Y-m-d') }}</h3>
                        <p>
                            Vehicle: {{ $record->vehicle->make }} {{ $record->vehicle->model }}
                            ({{ $record->vin }})
                        </p>
                        <p>Cost: {{ number_format((float) $record->service_cost, 2) }}</p>

                        <h4>Service parts</h4>
                        @if ($record->serviceParts->isEmpty())
                            <p>No parts attached.</p>
                        @else
                            <ul>
                                @foreach ($record->serviceParts as $servicePart)
                                    <li>
                                        {{ $servicePart->part_name }} -
                                        quantity {{ $servicePart->pivot->quantity }},
                                        total {{ number_format((float) $servicePart->pivot->total_cost, 2) }}
                                    </li>
                                @endforeach
                            </ul>
                        @endif

                        @if ($serviceParts->isNotEmpty())
                            <form method="POST" action="{{ route('records.service-parts.store', $record) }}">
                                @csrf
                                <label for="part-{{ $record->id }}">Add service part</label>
                                <select id="part-{{ $record->id }}" name="service_part_id" required>
                                    <option value="">Select a part</option>
                                    @foreach ($serviceParts as $servicePart)
                                        <option value="{{ $servicePart->id }}">
                                            {{ $servicePart->part_name }} ({{ number_format((float) $servicePart->part_cost, 2) }})
                                        </option>
                                    @endforeach
                                </select>
                                <label for="quantity-{{ $record->id }}">Quantity</label>
                                <input id="quantity-{{ $record->id }}" name="quantity" type="number" min="1" value="1" required>
                                <button type="submit">Attach part</button>
                            </form>
                        @endif

                        <details>
                            <summary>Edit record</summary>
                            <form method="POST" action="{{ route('records.partial-update', $record) }}">
                                @csrf
                                @method('PATCH')
                                <label for="edit-service-{{ $record->id }}">Service type</label>
                                <input id="edit-service-{{ $record->id }}" name="service_type" value="{{ $record->service_type }}" required>
                                <label for="edit-cost-{{ $record->id }}">Cost</label>
                                <input id="edit-cost-{{ $record->id }}" name="cost" type="number" min="0" step="0.01" value="{{ $record->service_cost }}" required>
                                <label for="edit-date-{{ $record->id }}">Service date</label>
                                <input id="edit-date-{{ $record->id }}" name="date" type="date" value="{{ $record->service_date->format('Y-m-d') }}" required>
                                <button type="submit">Update record</button>
                            </form>
                        </details>

                        <form method="POST" action="{{ route('records.destroy', $record) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Delete record</button>
                        </form>
                    </article>
                @endforeach
            @endif
        </section>
    </main>
</body>
</html>
