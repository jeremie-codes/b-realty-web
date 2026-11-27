<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FinancialInstitution;
use Illuminate\Http\JsonResponse;

class FinancialInstitutionController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(FinancialInstitution::where('active', true)->orderBy('name')->paginate(20));
    }

    public function show(FinancialInstitution $financialInstitution): JsonResponse
    {
        abort_unless($financialInstitution->active, 404);

        return response()->json(['data' => $financialInstitution]);
    }
}
