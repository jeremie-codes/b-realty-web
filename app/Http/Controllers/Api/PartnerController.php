<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Partner;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PartnerController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Partner::where('published', true);
        if ($request->filled('type')) $query->where('type', $request->string('type')->value());
        if ($request->filled('city')) $query->where('city', $request->string('city')->value());

        return response()->json($query->orderBy('name')->paginate(20));
    }

    public function show(Partner $partner): JsonResponse
    {
        abort_unless($partner->published, 404);

        return response()->json(['data' => $partner]);
    }
}
