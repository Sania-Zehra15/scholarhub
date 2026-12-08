<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ScholarshipRequest;
use App\Models\Country;
use App\Models\DegreeLevel;
use App\Models\FieldOfStudy;
use App\Models\Scholarship;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ScholarshipController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->only(['q', 'type', 'status', 'country']);

        $scholarships = Scholarship::query()
            ->with(['country', 'degreeLevels'])
            ->withCount(['documents', 'steps'])
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->filter(Arr::except($filters, ['status']))
            ->latest('updated_at')
            ->paginate(15)
            ->withQueryString();

        $countries = Country::query()->orderBy('name')->get(['id', 'name', 'slug']);

        return view('admin.scholarships.index', compact('scholarships', 'countries', 'filters'));
    }

    public function create(): View
    {
        $scholarship = new Scholarship([
            'type' => Scholarship::TYPE_INTERNATIONAL,
            'funding_type' => Scholarship::FUNDING_FULL,
            'ielts_requirement' => Scholarship::IELTS_REQUIRED,
            'deadline_type' => Scholarship::DEADLINE_FIXED,
            'status' => Scholarship::STATUS_DRAFT,
            'has_application_fee' => false,
        ]);

        return view('admin.scholarships.create', array_merge(
            ['scholarship' => $scholarship],
            $this->formOptions()
        ));
    }

    public function store(ScholarshipRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $scholarship = DB::transaction(function () use ($data) {
            $attributes = Arr::except($data, ['degree_level_ids', 'field_ids', 'documents', 'steps', 'mark_verified']);
            $attributes['verified_at'] = ! empty($data['mark_verified']) ? now() : null;

            $scholarship = Scholarship::query()->create($attributes);
            $this->syncRelations($scholarship, $data);

            return $scholarship;
        });

        return redirect()
            ->route('admin.scholarships.edit', $scholarship)
            ->with('status', 'Scholarship created.');
    }

    public function edit(Scholarship $scholarship): View
    {
        $scholarship->load(['degreeLevels', 'fieldsOfStudy', 'documents', 'steps']);

        return view('admin.scholarships.edit', array_merge(
            ['scholarship' => $scholarship],
            $this->formOptions()
        ));
    }

    public function update(ScholarshipRequest $request, Scholarship $scholarship): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($scholarship, $data) {
            $attributes = Arr::except($data, ['degree_level_ids', 'field_ids', 'documents', 'steps', 'mark_verified']);

            if (! empty($data['mark_verified'])) {
                $attributes['verified_at'] = now();
            }

            $scholarship->update($attributes);
            $this->syncRelations($scholarship, $data);
        });

        return redirect()
            ->route('admin.scholarships.edit', $scholarship)
            ->with('status', 'Scholarship updated.');
    }

    public function destroy(Scholarship $scholarship): RedirectResponse
    {
        $scholarship->delete();

        return redirect()
            ->route('admin.scholarships.index')
            ->with('status', 'Scholarship deleted.');
    }

    public function duplicate(Scholarship $scholarship): RedirectResponse
    {
        $scholarship->load(['degreeLevels', 'fieldsOfStudy', 'documents', 'steps']);

        $copy = DB::transaction(function () use ($scholarship) {
            $baseSlug = Str::slug($scholarship->title.' next-cycle');
            $slug = $baseSlug;
            $counter = 2;

            while (Scholarship::query()->where('slug', $slug)->exists()) {
                $slug = "{$baseSlug}-{$counter}";
                $counter++;
            }

            $copy = $scholarship->replicate(['verified_at', 'opens_at', 'deadline']);
            $copy->title = $scholarship->title.' (Next Cycle)';
            $copy->slug = $slug;
            $copy->status = Scholarship::STATUS_DRAFT;
            $copy->verified_at = null;
            $copy->opens_at = $scholarship->opens_at?->copy()->addYear();
            $copy->deadline = $scholarship->deadline?->copy()->addYear();
            $copy->save();

            $copy->degreeLevels()->sync($scholarship->degreeLevels->pluck('id')->all());
            $copy->fieldsOfStudy()->sync($scholarship->fieldsOfStudy->pluck('id')->all());

            if ($scholarship->documents->isNotEmpty()) {
                $copy->documents()->createMany(
                    $scholarship->documents->map(fn ($doc) => [
                        'name' => $doc->name,
                        'note' => $doc->note,
                        'is_required' => $doc->is_required,
                        'sort_order' => $doc->sort_order,
                    ])->all()
                );
            }

            if ($scholarship->steps->isNotEmpty()) {
                $copy->steps()->createMany(
                    $scholarship->steps->map(fn ($step) => [
                        'title' => $step->title,
                        'description' => $step->description,
                        'sort_order' => $step->sort_order,
                    ])->all()
                );
            }

            return $copy;
        });

        return redirect()
            ->route('admin.scholarships.edit', $copy)
            ->with('status', 'Scholarship duplicated as a draft for the next cycle. Confirm dates before publishing.');
    }

    public function verify(Scholarship $scholarship): RedirectResponse
    {
        $scholarship->update(['verified_at' => now()]);

        return back()->with('status', 'Scholarship marked as verified today.');
    }

    /**
     * @return array<string, mixed>
     */
    private function formOptions(): array
    {
        return [
            'countries' => Country::query()->orderBy('name')->get(['id', 'name']),
            'degreeLevels' => DegreeLevel::query()->ordered()->get(['id', 'name']),
            'fieldsOfStudy' => FieldOfStudy::query()->orderBy('name')->get(['id', 'name']),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function syncRelations(Scholarship $scholarship, array $data): void
    {
        $scholarship->degreeLevels()->sync($data['degree_level_ids'] ?? []);
        $scholarship->fieldsOfStudy()->sync($data['field_ids'] ?? []);

        $scholarship->documents()->delete();
        if (! empty($data['documents'])) {
            $scholarship->documents()->createMany($data['documents']);
        }

        $scholarship->steps()->delete();
        if (! empty($data['steps'])) {
            $scholarship->steps()->createMany($data['steps']);
        }
    }
}
