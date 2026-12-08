<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CountryRequest;
use App\Models\Country;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CountryController extends Controller
{
    public function index(): View
    {
        $countries = Country::query()
            ->withCount('scholarships')
            ->orderBy('name')
            ->paginate(20);

        return view('admin.countries.index', compact('countries'));
    }

    public function create(): View
    {
        return view('admin.countries.create', ['country' => new Country(['is_active' => true])]);
    }

    public function store(CountryRequest $request): RedirectResponse
    {
        Country::query()->create($request->validated());

        return redirect()
            ->route('admin.countries.index')
            ->with('status', 'Country created.');
    }

    public function edit(Country $country): View
    {
        return view('admin.countries.edit', compact('country'));
    }

    public function update(CountryRequest $request, Country $country): RedirectResponse
    {
        $country->update($request->validated());

        return redirect()
            ->route('admin.countries.index')
            ->with('status', 'Country updated.');
    }

    public function destroy(Country $country): RedirectResponse
    {
        if ($country->scholarships()->exists()) {
            return back()->with('error', 'Cannot delete a country that has scholarships attached.');
        }

        $country->delete();

        return redirect()
            ->route('admin.countries.index')
            ->with('status', 'Country deleted.');
    }
}
