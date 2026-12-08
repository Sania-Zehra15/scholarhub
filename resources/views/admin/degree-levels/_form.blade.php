<div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
    <div>
        <label for="name" class="block text-sm font-medium text-slate-700">Name *</label>
        <input id="name" name="name" type="text" required value="{{ old('name', $degreeLevel->name) }}"
               class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label for="slug" class="block text-sm font-medium text-slate-700">Slug (auto if blank)</label>
        <input id="slug" name="slug" type="text" value="{{ old('slug', $degreeLevel->slug) }}"
               class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label for="sort_order" class="block text-sm font-medium text-slate-700">Sort Order</label>
        <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $degreeLevel->sort_order) }}"
               class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    </div>
</div>

<div class="mt-4">
    <label for="guidance" class="block text-sm font-medium text-slate-700">Level Guidance (Markdown)</label>
    <textarea id="guidance" name="guidance" rows="6" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('guidance', $degreeLevel->guidance) }}</textarea>
</div>
