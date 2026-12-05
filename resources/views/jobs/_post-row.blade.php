<div data-post-row class="grid gap-2 rounded-lg border bg-white p-3 sm:grid-cols-[minmax(0,2fr)_90px_minmax(0,1fr)_auto]">
    <input type="text" name="posts[{{ $i }}][title]" value="{{ $post['title'] ?? '' }}" maxlength="180" placeholder="{{ __('Post name, e.g. Office Support Staff') }}" class="rounded-lg border p-2 text-sm">
    <input type="number" name="posts[{{ $i }}][vacancies]" value="{{ $post['vacancies'] ?? '' }}" min="1" max="100000" placeholder="{{ __('Seats') }}" class="rounded-lg border p-2 text-sm">
    <input type="text" name="posts[{{ $i }}][salary]" value="{{ $post['salary'] ?? '' }}" maxlength="120" placeholder="{{ __('Grade / pay scale') }}" class="rounded-lg border p-2 text-sm">
    <button type="button" data-remove-post class="rounded-lg border border-red-200 px-3 py-2 text-sm font-semibold text-red-700 hover:bg-red-50" aria-label="{{ __('Remove post') }}">✕</button>
    <textarea name="posts[{{ $i }}][qualification]" rows="2" maxlength="1000" placeholder="{{ __('Qualification for this post (optional)') }}" class="rounded-lg border p-2 text-sm sm:col-span-4">{{ $post['qualification'] ?? '' }}</textarea>
</div>
