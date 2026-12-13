<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Partner;
use App\Models\Property;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('home-realty', [
            'featuredProperties' => Property::where('published', true)
                ->with(['features', 'media'])
                ->when(auth()->check(), fn ($query) => $query->withExists([
                    'favorites as is_favorite' => fn ($favorites) => $favorites->where('user_id', auth()->id()),
                ]))
                ->latest()
                ->take(8)
                ->get(),
            'propertyTypeCounts' => Property::where('published', true)->selectRaw('type, count(*) as total')->groupBy('type')->orderBy('type')->pluck('total', 'type'),
            'propertyTypes' => Property::where('published', true)->distinct()->orderBy('type')->pluck('type'),
            'homePartners' => Partner::where('published', true)->where('type', 'partner')->orderBy('name')->take(8)->get(),
        ]);
    }
}
