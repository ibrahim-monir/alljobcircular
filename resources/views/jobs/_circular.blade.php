{{-- Job page layout for official circulars (government jobs and similar). --}}
@php
    $status = $job->application_status;
    $deadlineAt = $job->deadline_at;
    $startAt = $job->application_start_at;
    $postedAt = $job->created_at;
    $hoursLeft = $deadlineAt ? (int) floor(now()->diffInHours($deadlineAt, false)) : null;
    $daysLeft = $deadlineAt ? (int) floor(now()->diffInDays($deadlineAt, false)) : null;
    $opensIn = $startAt ? (int) ceil(now()->diffInDays($startAt, false)) : null;
    $urgent = $status === 'open' && $daysLeft !== null && $daysLeft < 3;
    $statusText = match ($status) {
        'upcoming' => $opensIn > 1 ? __('Opens in :n days', ['n' => $opensIn]) : __('Opens soon'),
        'closed' => __('Applications closed'),
        default => $daysLeft >= 1 ? __(':n days left', ['n' => $daysLeft]) : __('Closes in :n hours', ['n' => max(1, $hoursLeft)]),
    };

    // Application timeline. With a start date: a short "waiting" segment (published -> opens, 20%)
    // and the application window (opens -> closes, 80%). Today's marker is placed piecewise.
    $windowStart = $startAt ?: $postedAt;
    $lead = $startAt ? 20 : 0;
    $frac = function ($from, $to) {
        $span = max(1, $to->getTimestamp() - $from->getTimestamp());
        return max(0, min(1, (now()->getTimestamp() - $from->getTimestamp()) / $span));
    };
    $todayPct = $status === 'upcoming'
        ? round($lead * $frac($postedAt, $startAt), 1)
        : round($lead + (100 - $lead) * $frac($windowStart, $deadlineAt), 1);

    $posts = $job->posts ?? [];
    $isGovt = $job->company?->isGovernment() || $job->category === 'Government';
    $applyHost = $job->apply_url ? parse_url($job->apply_url, PHP_URL_HOST) : null;
@endphp

<div class="bg-[#F3F8F5]">
 <div class="container mx-auto px-4 pb-10 pt-6 sm:pt-8">
  <nav aria-label="{{ __('Breadcrumb') }}" class="flex flex-wrap items-center gap-2 text-sm text-slate-500">
   <a class="hover:text-[#0E6B43]" href="{{ route('home') }}">{{ __('Home') }}</a>
   <span aria-hidden="true">/</span>
   <a class="hover:text-[#0E6B43]" href="{{ route('jobs.index', ['category' => $job->category]) }}">{{ __($job->category_label) }}</a>
  </nav>

  <div class="mt-6 grid gap-8 lg:grid-cols-[minmax(0,1fr)_340px] lg:items-end">
   <div class="min-w-0">
    <div class="flex items-center gap-3">
     @php $logoUrl = $job->displayLogoUrl(); @endphp
     <span class="flex h-11 w-11 shrink-0 items-center justify-center overflow-hidden rounded-full {{ $logoUrl ? 'bg-white ring-1 ring-[#DCE5DF]' : 'bg-[#0E6B43] text-white' }}" aria-hidden="true">
      @if($logoUrl)
       <img src="{{ $logoUrl }}" alt="" class="h-full w-full object-contain p-1">
      @elseif($isGovt)
       <svg viewBox="0 0 24 24" fill="none" class="h-5 w-5"><path d="M3 21h18M5 21V10m4 11V10m6 11V10m4 11V10M2.5 8 12 3l9.5 5H2.5Z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
      @else
       <span class="text-base font-bold">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($job->company_name, 0, 1)) }}</span>
      @endif
     </span>
     <div class="min-w-0">
      <p class="truncate font-semibold text-[#13261D]">{{ $job->company_name }}</p>
      @if($job->circular_no)<p class="truncate text-xs text-slate-500">{{ __('Adv. No.') }} {{ $job->circular_no }}</p>@endif
     </div>
    </div>

    <h1 class="mt-5 max-w-3xl text-[1.9rem] font-bold leading-[1.25] tracking-tight text-[#13261D] sm:text-[2.6rem] sm:leading-[1.2]">{{ $job->title }}</h1>
    <div class="mt-3">@include('jobs._badges', ['job' => $job])</div>

    <p class="mt-4 flex flex-wrap gap-x-6 gap-y-2 text-[15px] text-slate-600">
     <span>{{ __('Location') }}: <b class="font-semibold text-[#13261D]">{{ $job->location_label }}</b></span>
     <span>{{ __('Job Type') }}: <b class="font-semibold text-[#13261D]">{{ __($job->job_type) }}</b></span>
     @if($job->vacancies)<span>{{ __('Vacancies') }}: <b class="font-semibold text-[#13261D]">{{ $job->vacancies }}</b>@if(count($posts)) <span class="text-slate-500">({{ __('in :n posts', ['n' => count($posts)]) }})</span>@endif</span>@endif
    </p>
   </div>

   {{-- Apply card --}}
   <div class="rounded-2xl bg-white p-5 shadow-[0_1px_0_#DCE5DF,0_12px_32px_-12px_rgba(14,107,67,0.25)] ring-1 ring-[#DCE5DF]">
    <p class="flex items-center gap-2 text-sm font-semibold {{ $status === 'closed' ? 'text-slate-500' : ($urgent ? 'text-[#C8102E]' : 'text-[#0E6B43]') }}">
     <span class="relative flex h-2.5 w-2.5" aria-hidden="true">
      @if($status === 'open')<span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-current opacity-40 motion-reduce:animate-none"></span>@endif
      <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-current"></span>
     </span>
     {{ $statusText }}
    </p>
    <p class="mt-1 text-sm text-slate-600">{{ __('Application deadline') }}: <b class="font-semibold text-[#13261D]">{{ $job->deadline_label }}</b></p>
    @if($job->apply_url && $status === 'open')
     <a href="{{ $job->apply_url }}" target="_blank" rel="noopener nofollow" class="mt-4 flex items-center justify-center gap-2 rounded-xl bg-[#0E6B43] px-5 py-3.5 font-semibold text-white transition hover:bg-[#0B5636] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#0E6B43]/30">
      {{ __('Apply on the official website') }}
      <svg aria-hidden="true" viewBox="0 0 20 20" fill="none" class="h-4 w-4"><path d="M8 4H4v12h12v-4M11 3h6v6m0-6-8 8" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
     </a>
     <p class="mt-2 text-center text-xs text-slate-500">{{ $applyHost }}</p>
    @elseif(! $job->apply_url && $status === 'open')
     <a href="#apply-panel" class="mt-4 flex items-center justify-center rounded-xl bg-[#0E6B43] px-5 py-3.5 font-semibold text-white hover:bg-[#0B5636]">{{ __('Apply Now') }}</a>
    @elseif($status === 'closed')
     <p class="mt-4 text-sm font-semibold text-slate-600">{{ __('Applications are closed for this archived job.') }}</p>
    @elseif($status === 'upcoming')
     <p class="mt-4 text-sm text-amber-800">{{ __('Applications open on :date.', ['date' => $startAt?->translatedFormat('d M Y, h:i A')]) }}</p>
    @endif
   </div>
  </div>

  @if($job->status === 'expired' || $status === 'closed')
   <div class="mt-6 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm font-medium text-amber-900">
    {{ __('This job has expired. The listing is archived for reference and applications are closed.') }}
    <a href="{{ route('jobs.archive') }}" class="ml-1 font-bold underline">{{ __('View expired jobs') }}</a>
   </div>
  @endif

  {{-- Application timeline --}}
  <div class="mt-8 rounded-2xl bg-white px-5 pb-5 pt-9 ring-1 ring-[#DCE5DF] sm:px-7">
   <div class="relative" role="img" aria-label="{{ __('Application timeline') }}: {{ $statusText }}">
    <div class="flex h-2 items-center">
     @if($lead)<div class="h-0 border-t-2 border-dashed border-[#B9CFC1]" style="width: {{ $lead }}%"></div>@endif
     <div class="h-2 flex-1 rounded-full bg-[#E3ECE6]"></div>
    </div>
    @if($status !== 'upcoming')
     <div class="absolute top-0 h-2 rounded-full {{ $urgent ? 'bg-[#C8102E]' : 'bg-[#0E6B43]' }}" style="left: {{ $lead }}%; width: {{ max(0, $todayPct - $lead) }}%"></div>
    @endif
    @if($lead)<span class="absolute top-1 h-4 w-4 -translate-x-1/2 -translate-y-1/2 rounded-full border-[3px] border-white bg-[#0E6B43] shadow" style="left: {{ $lead }}%"></span>@endif
    <span class="absolute top-1 h-4 w-4 -translate-y-1/2 translate-x-[-100%] rounded-full border-[3px] border-white {{ $urgent ? 'bg-[#C8102E]' : 'bg-[#13261D]' }} shadow" style="left: 100%"></span>
    @if($status !== 'closed')
     <span class="absolute -top-8 -translate-x-1/2 whitespace-nowrap rounded-md bg-[#13261D] px-2 py-0.5 text-[11px] font-semibold text-white after:absolute after:left-1/2 after:top-full after:-translate-x-1/2 after:border-4 after:border-transparent after:border-t-[#13261D]" style="left: {{ min(94, max(4, $todayPct)) }}%">{{ app()->getLocale() === 'bn' ? 'আজ' : 'Today' }}</span>
    @endif
   </div>
   <dl class="mt-4 space-y-2 text-sm sm:hidden">
    @if($lead)<div class="flex justify-between gap-3"><dt class="text-slate-500">{{ __('Published') }}</dt><dd class="font-semibold text-[#13261D]">{{ $postedAt->translatedFormat('d M Y') }}</dd></div>@endif
    <div class="flex justify-between gap-3"><dt class="text-slate-500">{{ __('Application starts') }}</dt><dd class="text-right font-semibold text-[#13261D]">{{ $startAt ? $startAt->translatedFormat('d M Y, h:i A') : $postedAt->translatedFormat('d M Y') }}</dd></div>
    <div class="flex justify-between gap-3"><dt class="text-slate-500">{{ __('Application deadline') }}</dt><dd class="text-right font-semibold {{ $urgent ? 'text-[#C8102E]' : 'text-[#13261D]' }}">{{ $job->deadline_label }}</dd></div>
   </dl>
   <div class="mt-4 hidden text-sm sm:flex">
    @if($lead)
    <div class="pr-3" style="width: {{ $lead }}%">
     <p class="text-slate-500">{{ __('Published') }}</p>
     <p class="font-semibold text-[#13261D]">{{ $postedAt->translatedFormat('d M') }}</p>
    </div>
    @endif
    <div class="flex flex-1 justify-between gap-3">
     <div>
      <p class="text-slate-500">{{ __('Application starts') }}</p>
      <p class="font-semibold text-[#13261D]">{{ $startAt ? $startAt->translatedFormat('d M Y, h:i A') : $postedAt->translatedFormat('d M Y') }}</p>
     </div>
     <div class="text-right">
      <p class="text-slate-500">{{ __('Application deadline') }}</p>
      <p class="font-semibold {{ $urgent ? 'text-[#C8102E]' : 'text-[#13261D]' }}">{{ $job->deadline_label }}</p>
     </div>
    </div>
   </div>
  </div>
 </div>
</div>

<div class="container mx-auto grid gap-8 px-4 py-10 lg:grid-cols-[minmax(0,1fr)_340px]">
 <div class="min-w-0 space-y-10">

  @include('jobs._updates')

  @if(!empty($posts))
  <section aria-labelledby="posts-heading">
   <div class="flex flex-wrap items-baseline justify-between gap-2 border-b border-[#DCE5DF] pb-3">
    <h2 id="posts-heading" class="text-xl font-bold text-[#13261D]">{{ __('Posts & vacancies') }}</h2>
    @if($job->vacancies)<p class="text-sm text-slate-500">{{ __(':posts posts, :seats vacancies in total', ['posts' => count($posts), 'seats' => $job->vacancies]) }}</p>@endif
   </div>
   <div class="hidden grid-cols-[minmax(0,1fr)_88px_170px] gap-4 px-1 pt-4 text-xs font-medium text-slate-500 sm:grid">
    <span>{{ __('Post') }}</span><span class="text-center">{{ __('Seats') }}</span><span>{{ __('Grade / pay scale') }}</span>
   </div>
   <ul class="divide-y divide-[#E8EFEA]">
    @foreach($posts as $post)
     @php
      $grade = $post['salary'] ?? null;
      $gradeShort = $grade ? trim(\Illuminate\Support\Str::before($grade, '(')) : null;
      $gradePay = $grade && str_contains($grade, '(') ? trim(\Illuminate\Support\Str::between($grade, '(', ')')) : null;
     @endphp
     <li class="grid gap-3 px-1 py-5 sm:grid-cols-[minmax(0,1fr)_88px_170px] sm:gap-4">
      <div class="min-w-0">
       <h3 class="font-semibold text-[#13261D]">{{ $post['title'] ?? '' }}</h3>
       @if(!empty($post['qualification']))<p class="mt-1.5 whitespace-pre-line text-sm leading-6 text-slate-600">{{ $post['qualification'] }}</p>@endif
      </div>
      <div class="flex items-baseline gap-2 sm:block sm:text-center">
       <span class="text-2xl font-bold tabular-nums text-[#0E6B43]">{{ $post['vacancies'] ?? '—' }}</span>
       <span class="text-xs text-slate-500 sm:hidden">{{ __('Seats') }}</span>
      </div>
      <div class="text-sm">
       @if($gradeShort)<span class="inline-block rounded-md bg-[#EAF4EE] px-2 py-0.5 font-semibold text-[#0E6B43]">{{ $gradeShort }}</span>@endif
       @if($gradePay)<p class="mt-1 tabular-nums text-slate-600">৳{{ $gradePay }}</p>@endif
      </div>
     </li>
    @endforeach
   </ul>
  </section>
  @endif

  @if($job->circular_file_path)
  <section id="circular" class="scroll-mt-24" aria-labelledby="circular-heading">
   <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#DCE5DF] pb-3">
    <h2 id="circular-heading" class="text-xl font-bold text-[#13261D]">{{ __('Original circular') }}</h2>
    <div class="flex gap-2">
     <a href="{{ route('jobs.circular', $job) }}" target="_blank" rel="noopener" class="rounded-lg px-3 py-1.5 text-sm font-semibold text-[#0E6B43] ring-1 ring-[#CFE3D6] hover:bg-[#EAF4EE]">{{ $job->circularFileIsPdf() ? __('Open PDF') : __('Open full size') }}</a>
     <a href="{{ route('jobs.circular', ['job' => $job, 'download' => 1]) }}" class="rounded-lg px-3 py-1.5 text-sm font-semibold text-slate-700 ring-1 ring-slate-200 hover:bg-slate-50">{{ __('Download') }}</a>
    </div>
   </div>
   <div class="mt-4 overflow-hidden rounded-2xl ring-1 ring-[#DCE5DF]">
    @if($job->circularFileIsPdf())
     <iframe src="{{ route('jobs.circular', $job) }}#view=FitH&amp;toolbar=1&amp;navpanes=1" title="{{ __('Original circular') }}: {{ $job->title }}" loading="lazy" class="block h-[75vh] min-h-[480px] w-full border-0 bg-slate-700 sm:h-[88vh]"></iframe>
    @else
     <a href="{{ route('jobs.circular', $job) }}" target="_blank" rel="noopener" class="block bg-slate-50 p-3">
      <img src="{{ route('jobs.circular', $job) }}" alt="{{ __('Original circular') }}: {{ $job->title }}" loading="lazy" class="mx-auto w-full max-w-4xl bg-white">
     </a>
    @endif
   </div>
   @if($job->circularFileIsPdf())<p class="mt-2 text-xs text-slate-500">{{ __('If the circular does not appear above (some mobile browsers), tap "Open PDF".') }}</p>@endif
  </section>
  @endif

  <section aria-labelledby="details-heading" class="max-w-3xl">
   <h2 id="details-heading" class="border-b border-[#DCE5DF] pb-3 text-xl font-bold text-[#13261D]">{{ __('Job Description') }}</h2>
   <div class="mt-4 whitespace-pre-line text-[15px] leading-8 text-slate-700">{{ $job->description }}</div>
   @foreach([['requirements', 'Requirements'], ['responsibilities', 'Job responsibilities'], ['benefits', 'Benefits']] as [$field, $label])
    @if($job->{$field})
     <h3 class="mt-8 font-bold text-[#13261D]">{{ __($label) }}</h3>
     <div class="mt-2 whitespace-pre-line text-[15px] leading-8 text-slate-700">{{ $job->{$field} }}</div>
    @endif
   @endforeach
  </section>
 </div>

 <aside class="space-y-6 lg:sticky lg:top-24 lg:self-start">
  <section class="rounded-2xl bg-white p-6 ring-1 ring-[#DCE5DF]" aria-labelledby="glance-heading">
   <h2 id="glance-heading" class="font-bold text-[#13261D]">{{ __('At a glance') }}</h2>
   <dl class="mt-4 divide-y divide-[#EEF3F0] text-sm">
    @foreach([
        ['Salary', __($job->salary_label)],
        ['Age limit', $job->age_limit],
        ['Application fee', $job->application_fee],
        ['Vacancies', $job->vacancies],
        ['Location', $job->location_label],
        ['Adv. No.', $job->circular_no],
    ] as [$label, $value])
     @if(filled($value))
      <div class="grid grid-cols-[110px_minmax(0,1fr)] gap-3 py-3">
       <dt class="text-slate-500">{{ __($label) }}</dt>
       <dd class="break-words font-medium text-[#13261D]">{{ $value }}</dd>
      </div>
     @endif
    @endforeach
   </dl>
  </section>

  <section id="apply-panel" class="scroll-mt-24 rounded-2xl bg-white p-6 ring-1 ring-[#DCE5DF]">
   @auth
    @if(auth()->user()->role === 'admin' || (auth()->user()->role === 'employer' && auth()->user()->id === $job->employer_id))
     <a href="{{ route('jobs.edit', $job) }}" class="mb-4 inline-flex text-sm font-semibold text-[#0E6B43] hover:underline">{{ __('Edit this listing') }}</a>
    @endif
   @endauth
   <h2 class="font-bold text-[#13261D]">{{ __('How to apply') }}</h2>
   @if($job->application_method)<p class="mt-2 whitespace-pre-line text-sm leading-6 text-slate-600">{{ $job->application_method }}</p>@endif
   @if($status === 'upcoming' && $startAt)
    <p class="mt-3 rounded-lg bg-amber-50 p-3 text-sm text-amber-800">{{ __('Online application opens on :date.', ['date' => $startAt->translatedFormat('d M Y, h:i A')]) }}</p>
   @endif
   @if($job->source_url)
    <a href="{{ $job->source_url }}" target="_blank" rel="noopener nofollow" class="mt-3 inline-flex text-sm font-semibold text-[#0E6B43] hover:underline">{{ __('View official notice') }}</a>
   @endif
   @auth
    @if(auth()->user()->role === 'job_seeker')
     <form method="POST" action="{{ route('jobs.save', $job) }}" class="mt-4">
      @csrf
      <button class="w-full rounded-xl p-3 text-sm font-semibold text-[#0E6B43] ring-1 ring-[#CFE3D6] hover:bg-[#EAF4EE]">{{ __('Save Job') }}</button>
     </form>
    @endif
   @endauth
   <p class="mt-4 text-xs leading-5 text-slate-500">{{ __('Apply only through the official method shown in this listing. Never pay an employer to get a job.') }}</p>
  </section>

  @if($job->company)
  <section class="rounded-2xl bg-white p-6 ring-1 ring-[#DCE5DF]">
   <h2 class="font-bold text-[#13261D]">{{ __('Issuing office') }}</h2>
   <p class="mt-2 font-medium text-[#13261D]">{{ $job->company_name }}</p>
   @if($job->company->address)<p class="text-sm text-slate-500">{{ $job->company->address }}</p>@endif
   @if($job->company->website)
    <a href="{{ $job->company->website }}" target="_blank" rel="noopener nofollow" class="mt-3 inline-flex text-sm font-semibold text-[#0E6B43] hover:underline">{{ parse_url($job->company->website, PHP_URL_HOST) ?: __('Official website') }}</a>
   @endif
  </section>
  @endif
 </aside>
</div>

@include('jobs._related')

@if($job->apply_url && $status !== 'closed')
<div class="fixed inset-x-0 bottom-0 z-40 border-t border-[#DCE5DF] bg-white/95 px-4 py-3 backdrop-blur lg:hidden">
 <div class="mx-auto flex max-w-xl items-center gap-3">
  <div class="min-w-0 flex-1">
   <p class="truncate text-xs {{ $urgent ? 'text-[#C8102E]' : 'text-slate-500' }}">{{ $statusText }}</p>
   <p class="truncate text-sm font-semibold text-[#13261D]">{{ $job->deadline_label }}</p>
  </div>
  <a href="{{ $job->apply_url }}" target="_blank" rel="noopener nofollow" class="shrink-0 rounded-xl bg-[#0E6B43] px-5 py-2.5 text-sm font-semibold text-white">{{ __('Apply') }}</a>
 </div>
</div>
<div class="h-20 lg:hidden" aria-hidden="true"></div>
@endif
