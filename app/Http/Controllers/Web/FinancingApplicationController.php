<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\FinancialInstitution;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class FinancingApplicationController extends Controller
{
    public function create(): View
    {
        return view('b-realty.financing.create', [
            'institutions' => FinancialInstitution::where('active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        // The browser form will be implemented with the views.
        abort(501, 'Financing web form is not implemented yet.');
    }
}
