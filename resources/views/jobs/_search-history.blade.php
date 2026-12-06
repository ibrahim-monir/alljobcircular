@if(isset($searchHistory) && $searchHistory->isNotEmpty())
    <section class="mt-5 rounded-xl border border-slate-200 bg-slate-50 p-4">
        <h2 class="text-sm font-bold text-slate-800">{{ __('Recent searches') }}</h2>
        <div class="mt-2 flex flex-wrap gap-2">
            @foreach($searchHistory as $history)
                @php $summary = collect($history->filters)->only(['q', 'company', 'location', 'category', 'type'])->filter()->implode(' · '); @endphp
                <a href="{{ route($history->context === 'archive' ? 'jobs.archive' : 'jobs.index', $history->filters) }}" class="rounded-full border border-slate-200 bg-white px-3 py-1.5 text-sm text-slate-700 hover:border-blue-500 hover:text-blue-800">
                    {{ $summary ?: __('Advanced search') }}
                    <span class="ml-1 text-xs text-slate-400">{{ $history->searched_at->diffForHumans() }}</span>
                </a>
            @endforeach
        </div>
    </section>
@endif
