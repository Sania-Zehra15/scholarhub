<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div>
        <label for="name" class="block text-sm font-medium text-slate-700">Name *</label>
        <input id="name" name="name" type="text" required value="{{ old('name', $country->name) }}"
               class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label for="slug" class="block text-sm font-medium text-slate-700">Slug (auto if blank)</label>
        <input id="slug" name="slug" type="text" value="{{ old('slug', $country->slug) }}"
               class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label for="code" class="block text-sm font-medium text-slate-700">ISO Code (e.g. PK, DE)</label>
        <input id="code" name="code" type="text" maxlength="10" value="{{ old('code', $country->code) }}"
               class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label for="flag" class="block text-sm font-medium text-slate-700">Flag Emoji</label>
        <input id="flag" name="flag" type="text" maxlength="20" value="{{ old('flag', $country->flag) }}"
               class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    </div>
</div>

<div class="mt-4">
    <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-700">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $country->is_active)) class="rounded border-slate-300 text-indigo-600">
        Active on public site
    </label>
</div>

<div class="mt-6 space-y-4">
    <div>
        <label for="overview" class="block text-sm font-medium text-slate-700">Country Overview (Markdown)</label>
        <textarea id="overview" name="overview" rows="3" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('overview', $country->overview) }}</textarea>
    </div>
    <div>
        <label for="study_system" class="block text-sm font-medium text-slate-700">Study System (Markdown)</label>
        <textarea id="study_system" name="study_system" rows="3" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('study_system', $country->study_system) }}</textarea>
    </div>
    <div>
        <label for="living_cost" class="block text-sm font-medium text-slate-700">Cost of Living (Markdown)</label>
        <textarea id="living_cost" name="living_cost" rows="3" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('living_cost', $country->living_cost) }}</textarea>
    </div>
    <div>
        <label for="language_info" class="block text-sm font-medium text-slate-700">Language Requirements (Markdown)</label>
        <textarea id="language_info" name="language_info" rows="3" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('language_info', $country->language_info) }}</textarea>
    </div>
    <div>
        <label for="visa_info" class="block text-sm font-medium text-slate-700">Visa Steps (Markdown)</label>
        <textarea id="visa_info" name="visa_info" rows="3" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('visa_info', $country->visa_info) }}</textarea>
    </div>
</div>
