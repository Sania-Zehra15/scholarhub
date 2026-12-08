@php
    $selectedLevels = old('degree_level_ids', $scholarship->exists ? $scholarship->degreeLevels->pluck('id')->all() : []);
    $selectedFields = old('field_ids', $scholarship->exists ? $scholarship->fieldsOfStudy->pluck('id')->all() : []);

    $documentRows = old('documents', $scholarship->exists
        ? $scholarship->documents->map(fn ($d) => [
            'name' => $d->name,
            'note' => $d->note,
            'is_required' => $d->is_required,
            'sort_order' => $d->sort_order,
        ])->all()
        : []);

    $stepRows = old('steps', $scholarship->exists
        ? $scholarship->steps->map(fn ($s) => [
            'title' => $s->title,
            'description' => $s->description,
            'sort_order' => $s->sort_order,
        ])->all()
        : []);
@endphp

<div class="space-y-6">
    {{-- Core details --}}
    <div class="rounded-xl bg-white border border-slate-200 p-6 space-y-4">
        <h2 class="text-base font-semibold text-slate-900">Core Details</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="md:col-span-2">
                <label for="title" class="block text-sm font-medium text-slate-700">Title *</label>
                <input id="title" name="title" type="text" required value="{{ old('title', $scholarship->title) }}"
                       class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>

            <div>
                <label for="slug" class="block text-sm font-medium text-slate-700">Slug (auto if blank)</label>
                <input id="slug" name="slug" type="text" value="{{ old('slug', $scholarship->slug) }}"
                       class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>

            <div>
                <label for="provider" class="block text-sm font-medium text-slate-700">Provider / Organization</label>
                <input id="provider" name="provider" type="text" value="{{ old('provider', $scholarship->provider) }}"
                       class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>

            <div>
                <label for="type" class="block text-sm font-medium text-slate-700">Scope Type *</label>
                <select id="type" name="type" required class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="national" @selected(old('type', $scholarship->type) === 'national')>National (Pakistan)</option>
                    <option value="international" @selected(old('type', $scholarship->type) === 'international')>International</option>
                </select>
            </div>

            <div>
                <label for="country_id" class="block text-sm font-medium text-slate-700">Country *</label>
                <select id="country_id" name="country_id" required class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="">Select country</option>
                    @foreach ($countries as $country)
                        <option value="{{ $country->id }}" @selected((int) old('country_id', $scholarship->country_id) === $country->id)>
                            {{ $country->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="funding_type" class="block text-sm font-medium text-slate-700">Funding Type *</label>
                <select id="funding_type" name="funding_type" required class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="fully_funded" @selected(old('funding_type', $scholarship->funding_type) === 'fully_funded')>Fully Funded</option>
                    <option value="partially_funded" @selected(old('funding_type', $scholarship->funding_type) === 'partially_funded')>Partially Funded</option>
                </select>
            </div>

            <div>
                <label for="ielts_requirement" class="block text-sm font-medium text-slate-700">IELTS Requirement *</label>
                <select id="ielts_requirement" name="ielts_requirement" required class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="required" @selected(old('ielts_requirement', $scholarship->ielts_requirement) === 'required')>IELTS Required</option>
                    <option value="optional" @selected(old('ielts_requirement', $scholarship->ielts_requirement) === 'optional')>Optional / Recommended</option>
                    <option value="waived_epc" @selected(old('ielts_requirement', $scholarship->ielts_requirement) === 'waived_epc')>Waived with English Proficiency Certificate</option>
                    <option value="not_required" @selected(old('ielts_requirement', $scholarship->ielts_requirement) === 'not_required')>Not Required</option>
                </select>
            </div>

            <div class="md:col-span-2">
                <label for="official_url" class="block text-sm font-medium text-slate-700">Official Application URL *</label>
                <input id="official_url" name="official_url" type="url" required value="{{ old('official_url', $scholarship->official_url) }}"
                       placeholder="https://..."
                       class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-2 border-t border-slate-100">
            <div>
                <label for="opens_at" class="block text-sm font-medium text-slate-700">Opens At</label>
                <input id="opens_at" name="opens_at" type="date" value="{{ old('opens_at', $scholarship->opens_at?->format('Y-m-d')) }}"
                       class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>

            <div>
                <label for="deadline_type" class="block text-sm font-medium text-slate-700">Deadline Type *</label>
                <select id="deadline_type" name="deadline_type" data-deadline-type required class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="fixed" @selected(old('deadline_type', $scholarship->deadline_type) === 'fixed')>Fixed Date</option>
                    <option value="rolling" @selected(old('deadline_type', $scholarship->deadline_type) === 'rolling')>Rolling / Ongoing</option>
                    <option value="varies" @selected(old('deadline_type', $scholarship->deadline_type) === 'varies')>Varies by University</option>
                </select>
            </div>

            <div data-deadline-wrapper>
                <label for="deadline" class="block text-sm font-medium text-slate-700">Deadline Date</label>
                <input id="deadline" name="deadline" type="date" data-deadline-input value="{{ old('deadline', $scholarship->deadline?->format('Y-m-d')) }}"
                       class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2 border-t border-slate-100">
            <div>
                <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-700">
                    <input type="checkbox" name="has_application_fee" value="1" @checked(old('has_application_fee', $scholarship->has_application_fee)) class="rounded border-slate-300 text-indigo-600">
                    Has application fee
                </label>
                <input name="application_fee_note" type="text" value="{{ old('application_fee_note', $scholarship->application_fee_note) }}"
                       placeholder="Optional note (e.g. $50 / Waived for low-income)"
                       class="mt-2 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label for="status" class="block text-sm font-medium text-slate-700">Status *</label>
                    <select id="status" name="status" required class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <option value="draft" @selected(old('status', $scholarship->status) === 'draft')>Draft</option>
                        <option value="published" @selected(old('status', $scholarship->status) === 'published')>Published</option>
                        <option value="archived" @selected(old('status', $scholarship->status) === 'archived')>Archived</option>
                    </select>
                </div>
                <div class="flex items-end pb-2">
                    <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-700">
                        <input type="checkbox" name="mark_verified" value="1" @checked(old('mark_verified', false)) class="rounded border-slate-300 text-indigo-600">
                        Mark verified today
                    </label>
                </div>
            </div>
        </div>
    </div>

    {{-- Degree Levels & Fields --}}
    <div class="rounded-xl bg-white border border-slate-200 p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <h2 class="text-base font-semibold text-slate-900 mb-2">Degree Levels *</h2>
            <div class="space-y-2">
                @foreach ($degreeLevels as $level)
                    <label class="flex items-center gap-2 text-sm text-slate-700">
                        <input type="checkbox" name="degree_level_ids[]" value="{{ $level->id }}"
                               @checked(in_array($level->id, $selectedLevels))
                               class="rounded border-slate-300 text-indigo-600">
                        {{ $level->name }}
                    </label>
                @endforeach
            </div>
        </div>

        <div>
            <h2 class="text-base font-semibold text-slate-900 mb-2">Fields of Study</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                @foreach ($fieldsOfStudy as $field)
                    <label class="flex items-center gap-2 text-sm text-slate-700">
                        <input type="checkbox" name="field_ids[]" value="{{ $field->id }}"
                               @checked(in_array($field->id, $selectedFields))
                               class="rounded border-slate-300 text-indigo-600">
                        {{ $field->name }}
                    </label>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Content (Markdown) --}}
    <div class="rounded-xl bg-white border border-slate-200 p-6 space-y-4">
        <h2 class="text-base font-semibold text-slate-900">Description &amp; Criteria (Markdown)</h2>

        <div>
            <label for="summary" class="block text-sm font-medium text-slate-700">Summary *</label>
            <textarea id="summary" name="summary" rows="3" required class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('summary', $scholarship->summary) }}</textarea>
        </div>

        <div>
            <label for="benefits" class="block text-sm font-medium text-slate-700">Benefits</label>
            <textarea id="benefits" name="benefits" rows="4" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('benefits', $scholarship->benefits) }}</textarea>
        </div>

        <div>
            <label for="eligibility" class="block text-sm font-medium text-slate-700">Eligibility</label>
            <textarea id="eligibility" name="eligibility" rows="4" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('eligibility', $scholarship->eligibility) }}</textarea>
        </div>
    </div>

    {{-- Repeatable Documents --}}
    <div class="rounded-xl bg-white border border-slate-200 p-6" data-repeater="documents" data-next-index="{{ count($documentRows) }}">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 class="text-base font-semibold text-slate-900">Required Documents</h2>
                <p class="text-xs text-slate-500">Shown as a printable checklist on the scholarship detail page.</p>
            </div>
            <button type="button" data-repeater-add class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm font-medium text-slate-700 hover:bg-slate-50">
                + Add Document
            </button>
        </div>

        <div class="space-y-3" data-repeater-list>
            @foreach ($documentRows as $i => $doc)
                <div class="rounded-lg border border-slate-200 p-3 grid grid-cols-1 md:grid-cols-12 gap-3 items-start" data-repeater-item>
                    <div class="md:col-span-4">
                        <input type="text" name="documents[{{ $i }}][name]" value="{{ $doc['name'] ?? '' }}" placeholder="Document name *"
                               class="block w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm">
                    </div>
                    <div class="md:col-span-4">
                        <input type="text" name="documents[{{ $i }}][note]" value="{{ $doc['note'] ?? '' }}" placeholder="Note (e.g. HEC attested)"
                               class="block w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm">
                    </div>
                    <div class="md:col-span-2 flex items-center gap-2 pt-1.5">
                        <input type="hidden" name="documents[{{ $i }}][is_required]" value="0">
                        <label class="inline-flex items-center gap-1.5 text-xs text-slate-700">
                            <input type="checkbox" name="documents[{{ $i }}][is_required]" value="1" @checked($doc['is_required'] ?? true) class="rounded border-slate-300 text-indigo-600">
                            Required
                        </label>
                    </div>
                    <div class="md:col-span-1">
                        <input type="number" min="0" name="documents[{{ $i }}][sort_order]" data-sort-order value="{{ $doc['sort_order'] ?? ($i + 1) }}"
                               class="block w-full rounded-lg border border-slate-300 px-2 py-1.5 text-sm">
                    </div>
                    <div class="md:col-span-1 text-right">
                        <button type="button" data-repeater-remove class="text-xs font-medium text-rose-600 hover:underline pt-2">Remove</button>
                    </div>
                </div>
            @endforeach
        </div>

        <template data-repeater-template>
            <div class="rounded-lg border border-slate-200 p-3 grid grid-cols-1 md:grid-cols-12 gap-3 items-start" data-repeater-item>
                <div class="md:col-span-4">
                    <input type="text" name="documents[__INDEX__][name]" placeholder="Document name *"
                           class="block w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm">
                </div>
                <div class="md:col-span-4">
                    <input type="text" name="documents[__INDEX__][note]" placeholder="Note (e.g. HEC attested)"
                           class="block w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm">
                </div>
                <div class="md:col-span-2 flex items-center gap-2 pt-1.5">
                    <input type="hidden" name="documents[__INDEX__][is_required]" value="0">
                    <label class="inline-flex items-center gap-1.5 text-xs text-slate-700">
                        <input type="checkbox" name="documents[__INDEX__][is_required]" value="1" checked class="rounded border-slate-300 text-indigo-600">
                        Required
                    </label>
                </div>
                <div class="md:col-span-1">
                    <input type="number" min="0" name="documents[__INDEX__][sort_order]" data-sort-order
                           class="block w-full rounded-lg border border-slate-300 px-2 py-1.5 text-sm">
                </div>
                <div class="md:col-span-1 text-right">
                    <button type="button" data-repeater-remove class="text-xs font-medium text-rose-600 hover:underline pt-2">Remove</button>
                </div>
            </div>
        </template>
    </div>

    {{-- Repeatable Application Steps --}}
    <div class="rounded-xl bg-white border border-slate-200 p-6" data-repeater="steps" data-next-index="{{ count($stepRows) }}">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 class="text-base font-semibold text-slate-900">Application Steps</h2>
                <p class="text-xs text-slate-500">Numbered step-by-step instructions for applicants.</p>
            </div>
            <button type="button" data-repeater-add class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm font-medium text-slate-700 hover:bg-slate-50">
                + Add Step
            </button>
        </div>

        <div class="space-y-3" data-repeater-list>
            @foreach ($stepRows as $i => $step)
                <div class="rounded-lg border border-slate-200 p-3 grid grid-cols-1 md:grid-cols-12 gap-3 items-start" data-repeater-item>
                    <div class="md:col-span-4">
                        <input type="text" name="steps[{{ $i }}][title]" value="{{ $step['title'] ?? '' }}" placeholder="Step title *"
                               class="block w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm">
                    </div>
                    <div class="md:col-span-6">
                        <input type="text" name="steps[{{ $i }}][description]" value="{{ $step['description'] ?? '' }}" placeholder="Step instructions"
                               class="block w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm">
                    </div>
                    <div class="md:col-span-1">
                        <input type="number" min="0" name="steps[{{ $i }}][sort_order]" data-sort-order value="{{ $step['sort_order'] ?? ($i + 1) }}"
                               class="block w-full rounded-lg border border-slate-300 px-2 py-1.5 text-sm">
                    </div>
                    <div class="md:col-span-1 text-right">
                        <button type="button" data-repeater-remove class="text-xs font-medium text-rose-600 hover:underline pt-2">Remove</button>
                    </div>
                </div>
            @endforeach
        </div>

        <template data-repeater-template>
            <div class="rounded-lg border border-slate-200 p-3 grid grid-cols-1 md:grid-cols-12 gap-3 items-start" data-repeater-item>
                <div class="md:col-span-4">
                    <input type="text" name="steps[__INDEX__][title]" placeholder="Step title *"
                           class="block w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm">
                </div>
                <div class="md:col-span-6">
                    <input type="text" name="steps[__INDEX__][description]" placeholder="Step instructions"
                           class="block w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm">
                </div>
                <div class="md:col-span-1">
                    <input type="number" min="0" name="steps[__INDEX__][sort_order]" data-sort-order
                           class="block w-full rounded-lg border border-slate-300 px-2 py-1.5 text-sm">
                </div>
                <div class="md:col-span-1 text-right">
                    <button type="button" data-repeater-remove class="text-xs font-medium text-rose-600 hover:underline pt-2">Remove</button>
                </div>
            </div>
        </template>
    </div>
</div>
