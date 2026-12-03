@extends('admin.layout')

@section('title', 'Vehicles')

@section('content')
    <h1>Vehicles</h1>
    <table>
        <thead>
            <tr><th>Make / model</th><th>Year</th><th>VIN</th><th>License plate</th><th>Type</th></tr>
        </thead>
        <tbody>
            @forelse ($vehicles as $vehicle)
                <tr>
                    <td>{{ $vehicle->make }} {{ $vehicle->model }}</td>
                    <td>{{ $vehicle->year }}</td>
                    <td>{{ $vehicle->vin }}</td>
                    <td>{{ $vehicle->license_plate }}</td>
                    <td>{{ $vehicle->vehicle_type }}</td>
                </tr>
            @empty
                <tr><td colspan="5">No vehicles have been added.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
