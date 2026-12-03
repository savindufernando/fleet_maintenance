@extends('admin.layout')

@section('title', 'Maintenance record')

@section('content')
    <h1>Maintenance record #{{ $record->id }}</h1>
    <dl>
        <dt>VIN</dt><dd>{{ $record->vin }}</dd>
        <dt>Vehicle</dt><dd>{{ $record->vehicle->make }} {{ $record->vehicle->model }} ({{ $record->vehicle->year }})</dd>
        <dt>Service</dt><dd>{{ $record->service_type }}</dd>
        <dt>Cost</dt><dd>{{ number_format((float) $record->service_cost, 2) }}</dd>
        <dt>Date</dt><dd>{{ $record->service_date->format('Y-m-d') }}</dd>
        <dt>Technician</dt><dd>{{ $record->technician->name }} ({{ $record->technician->email }})</dd>
    </dl>

    <h2>Service parts</h2>
    <table>
        <thead>
            <tr><th>Part</th><th>Quantity</th><th>Total cost</th></tr>
        </thead>
        <tbody>
            @forelse ($record->serviceParts as $servicePart)
                <tr>
                    <td>{{ $servicePart->part_name }}</td>
                    <td>{{ $servicePart->pivot->quantity }}</td>
                    <td>{{ number_format((float) $servicePart->pivot->total_cost, 2) }}</td>
                </tr>
            @empty
                <tr><td colspan="3">No parts are attached to this record.</td></tr>
            @endforelse
        </tbody>
    </table>
    <p><a href="{{ route('admin.maintenance-records.index') }}">Back to records</a></p>
@endsection
