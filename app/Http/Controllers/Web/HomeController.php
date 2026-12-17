<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Property;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('home', [
            'featuredProperties' => Property::where('published', true)
                ->with(['features', 'media', 'agent'])
                ->when(auth()->check(), fn ($query) => $query->withExists([
                    'favorites as is_favorite' => fn ($favorites) => $favorites->where('user_id', auth()->id()),
                ]))
                ->latest()
                ->take(8)
                ->get(),
        ]);
    }
}
