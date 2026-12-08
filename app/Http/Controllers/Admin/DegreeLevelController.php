<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\DegreeLevelRequest;
use App\Models\DegreeLevel;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DegreeLevelController extends Controller
{
    public function index(): View
    {
        $degreeLevels = DegreeLevel::query()
            ->withCount('scholarships')
            ->ordered()
            ->paginate(20);

        return view('admin.degree-levels.index', compact('degreeLevels'));
    }

    public function create(): View
    {
        return view('admin.degree-levels.create', ['degreeLevel' => new DegreeLevel(['sort_order' => 0])]);
    }

    public function store(DegreeLevelRequest $request): RedirectResponse
    {
        DegreeLevel::query()->create($request->validated());

        return redirect()
            ->route('admin.degree-levels.index')
            ->with('status', 'Degree level created.');
    }

    public function edit(DegreeLevel $degreeLevel): View
    {
        return view('admin.degree-levels.edit', compact('degreeLevel'));
    }

    public function update(DegreeLevelRequest $request, DegreeLevel $degreeLevel): RedirectResponse
    {
        $degreeLevel->update($request->validated());

        return redirect()
            ->route('admin.degree-levels.index')
            ->with('status', 'Degree level updated.');
    }

    public function destroy(DegreeLevel $degreeLevel): RedirectResponse
    {
        if ($degreeLevel->scholarships()->exists()) {
            return back()->with('error', 'Cannot delete a degree level assigned to scholarships.');
        }

        $degreeLevel->delete();

        return redirect()
            ->route('admin.degree-levels.index')
            ->with('status', 'Degree level deleted.');
    }
}
