@extends('admin.layout')

@section('title', 'Maintenance records')

@section('content')
    <h1>Maintenance records</h1>
    <table>
        <thead>
            <tr><th>Date</th><th>Vehicle</th><th>Service</th><th>Cost</th><th>Technician</th><th>Parts</th></tr>
        </thead>
        <tbody>
            @forelse ($records as $record)
                <tr>
                    <td>{{ $record->service_date->format('Y-m-d') }}</td>
                    <td>{{ $record->vehicle->make }} {{ $record->vehicle->model }} ({{ $record->vin }})</td>
                    <td><a href="{{ route('admin.maintenance-records.show', $record) }}">{{ $record->service_type }}</a></td>
                    <td>{{ number_format((float) $record->service_cost, 2) }}</td>
                    <td>{{ $record->technician->name }}</td>
                    <td>{{ $record->serviceParts->count() }}</td>
                </tr>
            @empty
                <tr><td colspan="6">No maintenance records have been added.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
