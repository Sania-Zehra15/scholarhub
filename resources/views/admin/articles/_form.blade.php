<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div>
        <label for="type" class="block text-sm font-medium text-slate-700">Content Type *</label>
        <select id="type" name="type" required class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="guide" @selected(old('type', $article->type) === 'guide')>Guide</option>
            <option value="article" @selected(old('type', $article->type) === 'article')>Article</option>
            <option value="sample" @selected(old('type', $article->type) === 'sample')>Sample Letter</option>
        </select>
    </div>

    <div>
        <label for="published_at" class="block text-sm font-medium text-slate-700">Publish Date (optional)</label>
        <input id="published_at" name="published_at" type="datetime-local"
               value="{{ old('published_at', $article->published_at?->format('Y-m-d\TH:i')) }}"
               class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <label class="mt-2 inline-flex items-center gap-2 text-xs text-slate-600">
            <input type="checkbox" name="publish_now" value="1" @checked(old('publish_now', false)) class="rounded border-slate-300 text-indigo-600">
            Publish immediately if date is blank
        </label>
    </div>

    <div class="sm:col-span-2">
        <label for="title" class="block text-sm font-medium text-slate-700">Title *</label>
        <input id="title" name="title" type="text" required value="{{ old('title', $article->title) }}"
               class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    </div>

    <div class="sm:col-span-2">
        <label for="slug" class="block text-sm font-medium text-slate-700">Slug (auto if blank)</label>
        <input id="slug" name="slug" type="text" value="{{ old('slug', $article->slug) }}"
               class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    </div>

    <div class="sm:col-span-2">
        <label for="excerpt" class="block text-sm font-medium text-slate-700">Excerpt</label>
        <textarea id="excerpt" name="excerpt" rows="2" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('excerpt', $article->excerpt) }}</textarea>
    </div>

    <div class="sm:col-span-2">
        <label for="body" class="block text-sm font-medium text-slate-700">Body (Markdown) *</label>
        <textarea id="body" name="body" rows="12" required class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm font-mono">{{ old('body', $article->body) }}</textarea>
    </div>
</div>
