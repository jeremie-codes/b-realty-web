<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\FinancingApplication;
use App\Models\Property;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FinancingApplicationController extends Controller
{
    public function index(Request $request): View
    {
        $properties = Property::where('published', true)->orderBy('title')->get(['id', 'title', 'city', 'price', 'currency']);
        $selectedPropertyId = $request->integer('property_id');

        return view('financing.realty', compact('properties', 'selectedPropertyId'));
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()?->role === 'client' && $request->user()?->status === 'active', 403);

        $data = $request->validate([
            'property_id' => ['nullable', 'integer', Rule::exists('properties', 'id')->where('published', true)],
            'requested_amount' => ['required', 'numeric', 'gt:0'],
            'currency' => ['required', 'string', 'size:3'],
            'monthly_income' => ['nullable', 'numeric', 'min:0'],
            'down_payment' => ['nullable', 'numeric', 'min:0'],
            'term_years' => ['nullable', 'integer', 'min:1', 'max:50'],
            'message' => ['nullable', 'string', 'max:5000'],
        ]);

        FinancingApplication::create([...$data, 'user_id' => $request->user()->id, 'status' => 'pending']);

        $locale = app()->getLocale();

        return redirect()->route('financing.index', ['locale' => $locale])
            ->with('status', $locale === 'en'
                ? 'Your request has been sent to the B-Realty team.'
                : 'Votre demande a été envoyée à l’équipe B-Realty.');
    }
}
