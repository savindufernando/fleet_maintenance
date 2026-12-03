@extends('admin.layout')

@section('title', 'Dashboard')

@section('content')
    <h1>Fleet maintenance admin</h1>
    <ul>
        <li><a href="{{ route('admin.technicians.index') }}">Technicians: {{ $technicianCount }}</a></li>
        <li><a href="{{ route('admin.service-parts.index') }}">Service parts: {{ $servicePartCount }}</a></li>
        <li><a href="{{ route('admin.vehicles.index') }}">Vehicles: {{ $vehicleCount }}</a></li>
        <li><a href="{{ route('admin.maintenance-records.index') }}">Maintenance records: {{ $maintenanceRecordCount }}</a></li>
    </ul>
@endsection
