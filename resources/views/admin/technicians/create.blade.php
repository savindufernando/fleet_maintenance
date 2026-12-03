@extends('admin.layout')

@section('title', 'Add technician')

@section('content')
    <h1>Add technician</h1>
    <form method="POST" action="{{ route('admin.technicians.store') }}">
        @csrf
        <label for="name">Name</label>
        <input id="name" name="name" value="{{ old('name') }}" required>
        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" required>
        <label for="phone_number">Phone number</label>
        <input id="phone_number" name="phone_number" value="{{ old('phone_number') }}" required>
        <label for="description">Description</label>
        <textarea id="description" name="description">{{ old('description') }}</textarea>
        <label for="password">Initial password</label>
        <input id="password" name="password" type="password" minlength="8" required>
        <button type="submit">Save technician</button>
    </form>
@endsection
