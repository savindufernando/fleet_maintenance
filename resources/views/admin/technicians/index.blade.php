@extends('admin.layout')

@section('title', 'Technicians')

@section('content')
    <h1>Technicians</h1>
    <p><a href="{{ route('admin.technicians.create') }}">Add technician</a></p>
    <table>
        <thead>
            <tr><th>Name</th><th>Email</th><th>Phone</th><th>Description</th></tr>
        </thead>
        <tbody>
            @forelse ($technicians as $technician)
                <tr>
                    <td>{{ $technician->name }}</td>
                    <td>{{ $technician->email }}</td>
                    <td>{{ $technician->phone_number }}</td>
                    <td>{{ $technician->description }}</td>
                </tr>
            @empty
                <tr><td colspan="4">No technicians have been added.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
