<?php

namespace App\Http\Controllers\Technician;

use App\Http\Controllers\Controller;
use App\Models\ServiceParts;
use Illuminate\Http\JsonResponse;

class ServicePartController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(ServiceParts::query()->orderBy('id')->get());
    }
}
