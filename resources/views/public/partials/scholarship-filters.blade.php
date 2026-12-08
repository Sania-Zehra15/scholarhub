<form method="GET" action="{{ $formAction }}" class="rounded-2xl bg-white border border-slate-200 p-5 space-y-4">
    <div class="flex items-center justify-between">
        <h2 class="text-sm font-bold uppercase tracking-wider text-slate-900">Filters</h2>
        <a href="{{ $formAction }}" class="text-xs font-medium text-indigo-600 hover:underline">Reset all</a>
    </div>

    <div>
        <label for="filter-q" class="block text-xs font-semibold text-slate-600">Keyword</label>
        <input id="filter-q" type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="e.g. DAAD, HEC, engineering"
               class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    </div>

    @if (empty($presetType))
        <div>
            <label for="filter-type" class="block text-xs font-semibold text-slate-600">Scope</label>
            <select id="filter-type" name="type" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <option value="">National &amp; International</option>
                <option value="national" @selected(($filters['type'] ?? '') === 'national')>National (Pakistan)</option>
                <option value="international" @selected(($filters['type'] ?? '') === 'international')>International</option>
            </select>
        </div>
    @endif

    <div>
        <label for="filter-country" class="block text-xs font-semibold text-slate-600">Country</label>
        <select id="filter-country" name="country" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">All countries</option>
            @foreach ($countries as $country)
                <option value="{{ $country->slug }}" @selected(($filters['country'] ?? '') === $country->slug)>
                    {{ $country->flag }} {{ $country->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="filter-level" class="block text-xs font-semibold text-slate-600">Degree Level</label>
        <select id="filter-level" name="level" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">All levels</option>
            @foreach ($degreeLevels as $level)
                <option value="{{ $level->slug }}" @selected(($filters['level'] ?? '') === $level->slug)>{{ $level->name }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="filter-field" class="block text-xs font-semibold text-slate-600">Field of Study</label>
        <select id="filter-field" name="field" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">All fields</option>
            @foreach ($fieldsOfStudy as $field)
                <option value="{{ $field->slug }}" @selected(($filters['field'] ?? '') === $field->slug)>{{ $field->name }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="filter-funding" class="block text-xs font-semibold text-slate-600">Funding</label>
        <select id="filter-funding" name="funding" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">Any funding</option>
            <option value="fully_funded" @selected(($filters['funding'] ?? '') === 'fully_funded')>Fully Funded</option>
            <option value="partially_funded" @selected(($filters['funding'] ?? '') === 'partially_funded')>Partially Funded</option>
        </select>
    </div>

    <div>
        <label for="filter-ielts" class="block text-xs font-semibold text-slate-600">IELTS Requirement</label>
        <select id="filter-ielts" name="ielts" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">Any IELTS status</option>
            <option value="not_required" @selected(($filters['ielts'] ?? '') === 'not_required')>Not Required</option>
            <option value="waived_epc" @selected(($filters['ielts'] ?? '') === 'waived_epc')>Waived with EPC</option>
            <option value="optional" @selected(($filters['ielts'] ?? '') === 'optional')>Optional</option>
            <option value="required" @selected(($filters['ielts'] ?? '') === 'required')>Required</option>
        </select>
    </div>

    <div>
        <label for="filter-fee" class="block text-xs font-semibold text-slate-600">Application Fee</label>
        <select id="filter-fee" name="fee" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">Any</option>
            <option value="free" @selected(($filters['fee'] ?? '') === 'free')>No Application Fee</option>
            <option value="paid" @selected(($filters['fee'] ?? '') === 'paid')>Has Application Fee</option>
        </select>
    </div>

    <div>
        <label for="filter-sort" class="block text-xs font-semibold text-slate-600">Sort By</label>
        <select id="filter-sort" name="sort" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="deadline" @selected(($filters['sort'] ?? 'deadline') === 'deadline')>Nearest Deadline</option>
            <option value="latest" @selected(($filters['sort'] ?? '') === 'latest')>Latest Added</option>
            <option value="title" @selected(($filters['sort'] ?? '') === 'title')>Title (A–Z)</option>
        </select>
    </div>

    <label class="flex items-center gap-2 text-xs text-slate-700 pt-1">
        <input type="checkbox" name="include_closed" value="1" @checked(! empty($filters['include_closed']))
               class="rounded border-slate-300 text-indigo-600">
        Include closed deadlines
    </label>

    <button type="submit" class="w-full rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">
        Apply Filters
    </button>
</form>
