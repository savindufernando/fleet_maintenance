@extends('admin.layout')

@section('title', 'Service parts')

@section('content')
    <h1>Service parts</h1>
    <p><a href="{{ route('admin.service-parts.create') }}">Add service part</a></p>
    <table>
        <thead>
            <tr><th>Name</th><th>Cost</th></tr>
        </thead>
        <tbody>
            @forelse ($serviceParts as $servicePart)
                <tr>
                    <td>{{ $servicePart->part_name }}</td>
                    <td>{{ number_format((float) $servicePart->part_cost, 2) }}</td>
                </tr>
            @empty
                <tr><td colspan="2">No service parts have been added.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
