<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Partner;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class PartnerController extends Controller
{
    public function index(Request $request): View
    {
        $partners = $this->directoryQuery($request, 'partner')
            ->when($request->filled('specialty'), fn ($query) => $query->whereJsonContains('specialties', $request->input('specialty')))
            ->paginate(12)
            ->withQueryString();

        $categories = Partner::query()
            ->where('published', true)
            ->where('type', 'partner')
            ->get(['specialties'])
            ->flatMap(fn (Partner $partner) => $partner->specialties ?? [])
            ->filter()
            ->unique()
            ->sort()
            ->values();

        return view('partners.index', ['partners' => $partners, 'categories' => $categories]);
    }

    public function services(Request $request): View
    {
        $services = $this->directoryQuery($request, 'service_provider')
            ->when($request->filled('specialty'), fn ($query) => $query->whereJsonContains('specialties', $request->input('specialty')))
            ->paginate(12)
            ->withQueryString();

        $categories = Partner::query()
            ->where('published', true)
            ->where('type', 'service_provider')
            ->get(['specialties'])
            ->flatMap(fn (Partner $partner) => $partner->specialties ?? [])
            ->filter()
            ->unique()
            ->sort()
            ->values();

        return view('services.index', compact('services', 'categories'));
    }

    private function directoryQuery(Request $request, string $type)
    {
        return Partner::query()
            ->where('published', true)
            ->where('type', $type)
            ->when($request->filled('search'), function ($query) use ($request) {
                $term = '%' . trim((string) $request->input('search')) . '%';
                $query->where(function ($search) use ($term) {
                    $search->where('name', 'like', $term)
                        ->orWhere('description', 'like', $term)
                        ->orWhere('city', 'like', $term);
                });
            })
            ->orderByDesc('verified')
            ->orderBy('name');
    }
}
