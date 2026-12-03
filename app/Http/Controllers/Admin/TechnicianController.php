<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Technician;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class TechnicianController extends Controller
{
    public function index(): View
    {
        return view('admin.technicians.index', [
            'technicians' => Technician::query()->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.technicians.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:technicians,email'],
            'phone_number' => ['required', 'string', 'max:40'],
            'description' => ['nullable', 'string', 'max:2000'],
            'password' => ['required', 'string', Password::min(8)],
        ]);

        Technician::query()->create($validated);

        return redirect()->route('admin.technicians.index')->with('success', 'Technician added.');
    }
}
