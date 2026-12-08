<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\DegreeLevel;
use App\Models\FieldOfStudy;
use App\Models\Scholarship;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ScholarshipController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->only([
            'type',
            'country',
            'level',
            'field',
            'funding',
            'ielts',
            'fee',
            'q',
            'sort',
            'include_closed',
        ]);

        return $this->renderList($filters, [
            'pageTitle' => 'All Scholarships — ScholarHub',
            'heading' => 'All Scholarships',
            'subheading' => 'Filter verified national and international scholarships by country, degree, funding, IELTS, and fee.',
            'formAction' => route('scholarships.index'),
            'presetType' => null,
        ]);
    }

    public function national(Request $request): View
    {
        $filters = $request->only([
            'country',
            'level',
            'field',
            'funding',
            'ielts',
            'fee',
            'q',
            'sort',
            'include_closed',
        ]);
        $filters['type'] = Scholarship::TYPE_NATIONAL;

        return $this->renderList($filters, [
            'pageTitle' => 'National Scholarships (Pakistan) — ScholarHub',
            'heading' => 'National Scholarships (Pakistan)',
            'subheading' => 'HEC programs, provincial endowment funds, and university need-based aid across Pakistan.',
            'formAction' => route('scholarships.national'),
            'presetType' => Scholarship::TYPE_NATIONAL,
        ]);
    }

    public function international(Request $request): View
    {
        $filters = $request->only([
            'country',
            'level',
            'field',
            'funding',
            'ielts',
            'fee',
            'q',
            'sort',
            'include_closed',
        ]);
        $filters['type'] = Scholarship::TYPE_INTERNATIONAL;

        return $this->renderList($filters, [
            'pageTitle' => 'International Scholarships — ScholarHub',
            'heading' => 'International Scholarships',
            'subheading' => 'Fully and partially funded scholarships abroad for Bachelor\'s, Master\'s, PhD, Internships, and Diplomas.',
            'formAction' => route('scholarships.international'),
            'presetType' => Scholarship::TYPE_INTERNATIONAL,
        ]);
    }

    public function show(Scholarship $scholarship): View
    {
        abort_if($scholarship->status !== Scholarship::STATUS_PUBLISHED, 404);

        $scholarship->load(['country', 'degreeLevels', 'fieldsOfStudy', 'documents', 'steps']);

        $related = Scholarship::query()
            ->open()
            ->with(['country', 'degreeLevels'])
            ->where('id', '!=', $scholarship->id)
            ->where(function ($q) use ($scholarship) {
                $q->where('country_id', $scholarship->country_id)
                    ->orWhere('type', $scholarship->type);
            })
            ->orderByRaw('CASE WHEN country_id = ? THEN 0 ELSE 1 END', [$scholarship->country_id])
            ->orderBy('deadline')
            ->limit(3)
            ->get();

        return view('public.scholarships.show', compact('scholarship', 'related'));
    }

    /**
     * Shared list renderer (reused by /national and /international in Day 4).
     *
     * @param  array<string, mixed>  $filters
     * @param  array<string, mixed>  $meta
     */
    protected function renderList(array $filters, array $meta): View
    {
        $baseQuery = ! empty($filters['include_closed'])
            ? Scholarship::query()->published()
            : Scholarship::query()->open();

        $scholarships = $baseQuery
            ->with(['country', 'degreeLevels'])
            ->filter($filters)
            ->paginate(12)
            ->withQueryString();

        $countries = Country::query()->active()->orderBy('name')->get(['id', 'name', 'slug', 'flag']);
        $degreeLevels = DegreeLevel::query()->ordered()->get(['id', 'name', 'slug']);
        $fieldsOfStudy = FieldOfStudy::query()->orderBy('name')->get(['id', 'name', 'slug']);

        return view('public.scholarships.index', array_merge($meta, [
            'scholarships' => $scholarships,
            'filters' => $filters,
            'countries' => $countries,
            'degreeLevels' => $degreeLevels,
            'fieldsOfStudy' => $fieldsOfStudy,
        ]));
    }
}
