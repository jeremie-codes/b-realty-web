<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FinancingApplication;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FinancingApplicationController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $this->ensureClient($request);

        return response()->json($request->user()->financingApplications()->with(['institution', 'property'])->latest()->paginate(20));
    }

    public function store(Request $request): JsonResponse
    {
        $this->ensureClient($request);
        $data = $request->validate([
            'financial_institution_id' => ['nullable', 'integer', 'exists:financial_institutions,id'],
            'property_id' => ['nullable', 'integer', 'exists:properties,id'],
            'requested_amount' => ['required', 'numeric', 'gt:0'],
            'currency' => ['sometimes', 'string', 'size:3'],
            'monthly_income' => ['nullable', 'numeric', 'min:0'],
            'down_payment' => ['nullable', 'numeric', 'min:0'],
            'term_years' => ['nullable', 'integer', 'min:1', 'max:50'],
            'message' => ['nullable', 'string', 'max:5000'],
        ]);

        $application = FinancingApplication::create([...$data, 'user_id' => $request->user()->id]);

        return response()->json(['message' => __('messages.financing_created'), 'data' => $application->load(['institution', 'property'])], 201);
    }

    public function show(Request $request, FinancingApplication $financingApplication): JsonResponse
    {
        $this->ensureClient($request);
        abort_unless($financingApplication->user_id === $request->user()->id, 404);

        return response()->json(['data' => $financingApplication->load(['institution', 'property'])]);
    }

    private function ensureClient(Request $request): void
    {
        abort_unless($request->user()?->role === 'client' && $request->user()?->status === 'active', 403);
    }
}
