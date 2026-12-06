<div>
    <header>
        <h1 class="text-3xl font-black text-slate-950">{{ $candidate->name }}</h1>
        @if($candidate->headline)<p class="mt-2 text-lg font-semibold text-blue-700">{{ $candidate->headline }}</p>@endif
        <div class="mt-3 text-sm text-slate-600">
            {{ $candidate->email }}@if($candidate->phone) · {{ $candidate->phone }}@endif
            @if($candidate->location) · {{ $candidate->location }}@endif
        </div>
    </header>

    @if($candidate->work_experience)
        <section class="mt-8">
            <h2 class="border-b-2 border-slate-900 pb-2 text-lg font-black">{{ __('Work Experience') }}</h2>
            <p class="mt-3 whitespace-pre-line leading-7">{{ $candidate->work_experience }}</p>
        </section>
    @endif

    @if($candidate->education)
        <section class="mt-8">
            <h2 class="border-b-2 border-slate-900 pb-2 text-lg font-black">{{ __('Education') }}</h2>
            <p class="mt-3 whitespace-pre-line leading-7">{{ $candidate->education }}</p>
        </section>
    @endif

    @if($candidate->skills)
        <section class="mt-8">
            <h2 class="border-b-2 border-slate-900 pb-2 text-lg font-black">{{ __('Skills') }}</h2>
            <ul class="mt-3 flex flex-wrap gap-2">
                @foreach($candidate->skillList() as $skill)
                    <li class="rounded-full bg-slate-100 px-3 py-1 text-sm">{{ $skill }}</li>
                @endforeach
            </ul>
        </section>
    @endif

    @if($candidate->experience_years !== null)
        <section class="mt-8">
            <h2 class="border-b-2 border-slate-900 pb-2 text-lg font-black">{{ __('Experience') }}</h2>
            <p class="mt-3">{{ $candidate->experience_years }} {{ __('years') }}</p>
        </section>
    @endif
</div>
