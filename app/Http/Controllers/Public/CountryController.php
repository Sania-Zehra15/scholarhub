<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\Scholarship;
use Illuminate\View\View;

class CountryController extends Controller
{
    public function index(): View
    {
        $countries = Country::query()
            ->active()
            ->withCount(['scholarships' => fn ($q) => $q->open()])
            ->orderBy('name')
            ->get();

        return view('public.countries.index', compact('countries'));
    }

    public function show(Country $country): View
    {
        abort_if(! $country->is_active, 404);

        $scholarships = Scholarship::query()
            ->open()
            ->with(['country', 'degreeLevels'])
            ->where('country_id', $country->id)
            ->orderByRaw('CASE WHEN deadline IS NULL THEN 1 ELSE 0 END')
            ->orderBy('deadline')
            ->get();

        return view('public.countries.show', compact('country', 'scholarships'));
    }
}
