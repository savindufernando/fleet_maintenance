<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceParts;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServicePartController extends Controller
{
    public function index(): View
    {
        return view('admin.service-parts.index', [
            'serviceParts' => ServiceParts::query()->orderBy('part_name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.service-parts.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'part_name' => ['required', 'string', 'max:255'],
            'part_cost' => ['required', 'numeric', 'min:0', 'decimal:0,2'],
        ]);

        ServiceParts::query()->create($validated);

        return redirect()->route('admin.service-parts.index')->with('success', 'Service part added.');
    }
}
