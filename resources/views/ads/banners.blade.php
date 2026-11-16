@if($ads->isNotEmpty())
    <section class="container mx-auto space-y-3 px-4 py-6" aria-label="{{ __('Sponsored advertisements') }}">
        @foreach($ads as $advertisement)
            <a href="{{ $advertisement->target_url }}" target="_blank" rel="sponsored noopener noreferrer" class="block overflow-hidden rounded-xl border bg-white">
                <img src="{{ route('advertisements.image', $advertisement) }}" alt="{{ $advertisement->alt_text }}" class="max-h-56 w-full object-contain">
                <span class="block px-3 py-1 text-right text-xs text-slate-500">{{ __('Advertisement') }}</span>
            </a>
        @endforeach
    </section>
@endif
