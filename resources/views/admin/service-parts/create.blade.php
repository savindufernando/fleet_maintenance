@extends('admin.layout')

@section('title', 'Add service part')

@section('content')
    <h1>Add service part</h1>
    <form method="POST" action="{{ route('admin.service-parts.store') }}">
        @csrf
        <label for="part_name">Part name</label>
        <input id="part_name" name="part_name" value="{{ old('part_name') }}" required>
        <label for="part_cost">Part cost</label>
        <input id="part_cost" name="part_cost" type="number" min="0" step="0.01" value="{{ old('part_cost') }}" required>
        <button type="submit">Save service part</button>
    </form>
@endsection
