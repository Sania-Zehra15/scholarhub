<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FieldOfStudyRequest;
use App\Models\FieldOfStudy;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class FieldOfStudyController extends Controller
{
    public function index(): View
    {
        $fields = FieldOfStudy::query()
            ->withCount('scholarships')
            ->orderBy('name')
            ->paginate(20);

        return view('admin.fields-of-study.index', compact('fields'));
    }

    public function create(): View
    {
        return view('admin.fields-of-study.create', ['field' => new FieldOfStudy]);
    }

    public function store(FieldOfStudyRequest $request): RedirectResponse
    {
        FieldOfStudy::query()->create($request->validated());

        return redirect()
            ->route('admin.fields-of-study.index')
            ->with('status', 'Field of study created.');
    }

    public function edit(FieldOfStudy $fieldsOfStudy): View
    {
        return view('admin.fields-of-study.edit', ['field' => $fieldsOfStudy]);
    }

    public function update(FieldOfStudyRequest $request, FieldOfStudy $fieldsOfStudy): RedirectResponse
    {
        $fieldsOfStudy->update($request->validated());

        return redirect()
            ->route('admin.fields-of-study.index')
            ->with('status', 'Field of study updated.');
    }

    public function destroy(FieldOfStudy $fieldsOfStudy): RedirectResponse
    {
        if ($fieldsOfStudy->scholarships()->exists()) {
            return back()->with('error', 'Cannot delete a field of study assigned to scholarships.');
        }

        $fieldsOfStudy->delete();

        return redirect()
            ->route('admin.fields-of-study.index')
            ->with('status', 'Field of study deleted.');
    }
}
