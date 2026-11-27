<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Property;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('b-realty.home', [
            'featuredProperties' => Property::where('published', true)->with(['features', 'media'])->latest()->take(8)->get(),
        ]);
    }
}
