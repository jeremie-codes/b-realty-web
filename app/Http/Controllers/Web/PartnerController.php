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
        $partners = $this->directoryQuery($request, 'partner')->paginate(9)->withQueryString();

        return view('directories.realty', ['items' => $partners, 'directoryType' => 'partner']);
    }

    public function services(Request $request): View
    {
        $services = $this->directoryQuery($request, 'service_provider')->paginate(9)->withQueryString();

        return view('directories.realty', ['items' => $services, 'directoryType' => 'service_provider']);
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
