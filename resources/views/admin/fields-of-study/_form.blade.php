<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div>
        <label for="name" class="block text-sm font-medium text-slate-700">Name *</label>
        <input id="name" name="name" type="text" required value="{{ old('name', $field->name) }}"
               class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label for="slug" class="block text-sm font-medium text-slate-700">Slug (auto if blank)</label>
        <input id="slug" name="slug" type="text" value="{{ old('slug', $field->slug) }}"
               class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    </div>
</div>
