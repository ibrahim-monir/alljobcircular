{{-- Follow-up notices for a circular: admit card, exam date, results. Admins can add or remove them here. --}}
@php($updates = $job->updates)
@php($isAdmin = auth()->user()?->role === 'admin')
@if($updates->isNotEmpty() || $isAdmin)
<section id="updates" class="scroll-mt-24" aria-labelledby="updates-heading">
 <div class="flex flex-wrap items-baseline justify-between gap-2 border-b border-[#DCE5DF] pb-3">
  <h2 id="updates-heading" class="text-xl font-bold text-[#13261D]">{{ __('Latest updates') }}</h2>
  @if($updates->isNotEmpty())<p class="text-sm text-slate-500">{{ __('Admit card, exam and result notices for this circular') }}</p>@endif
 </div>

 @if($updates->isNotEmpty())
  <ol class="mt-4 space-y-3">
   @foreach($updates as $update)
    <li class="relative rounded-2xl bg-white p-4 ring-1 {{ $loop->first ? 'ring-[#0E6B43]/40 shadow-sm' : 'ring-[#DCE5DF]' }} sm:p-5">
     <div class="flex flex-wrap items-center gap-2">
      <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 {{ $update->badgeClass() }}">{{ $update->typeLabel() }}</span>
      @if($loop->first)<span class="text-xs font-semibold text-[#0E6B43]">{{ __('Newest') }}</span>@endif
      <span class="ml-auto text-xs text-slate-500">{{ __('Published') }} {{ $update->created_at->translatedFormat('d M Y') }}</span>
     </div>
     <h3 class="mt-2 font-semibold text-slate-900">{{ $update->title }}</h3>
     @if($update->event_date)
      <p class="mt-1 text-sm text-slate-700">{{ __('Date') }}: <b>{{ $update->event_date->translatedFormat('d F Y, l') }}</b>
       @if($update->event_date->isToday())<span class="ml-1 rounded bg-rose-50 px-1.5 text-xs font-semibold text-rose-700">{{ app()->getLocale() === 'bn' ? 'আজ' : 'Today' }}</span>
       @elseif($update->event_date->isFuture())<span class="ml-1 text-xs text-slate-500">({{ __(':count days left', ['count' => (int) now()->startOfDay()->diffInDays($update->event_date)]) }})</span>@endif
      </p>
     @endif
     @if($update->body)<p class="mt-2 whitespace-pre-line text-sm leading-6 text-slate-600">{{ $update->body }}</p>@endif
     @if($update->link || $update->file_path || $isAdmin)
      <div class="mt-3 flex flex-wrap items-center gap-2">
       @if($update->link)
        <a href="{{ $update->link }}" target="_blank" rel="noopener nofollow" class="inline-flex items-center gap-1.5 rounded-lg bg-[#0E6B43] px-3.5 py-2 text-sm font-semibold text-white hover:bg-[#0B5636]">
         {{ $update->type === 'admit_card' ? __('Download admit card') : __('Open official link') }}
         <svg aria-hidden="true" viewBox="0 0 20 20" fill="none" class="h-4 w-4"><path d="M8 4h8v8M16 4 7 13" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </a>
       @endif
       @if($update->file_path)
        <a href="{{ route('job-updates.file', $update) }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 rounded-lg px-3.5 py-2 text-sm font-semibold text-[#0E6B43] ring-1 ring-[#0E6B43]/30 hover:bg-[#EAF4EE]">{{ __('View notice') }}</a>
       @endif
       @if($isAdmin)
        <form method="POST" action="{{ route('job-updates.destroy', $update) }}" class="ml-auto" onsubmit="return confirm(@js(__('Delete this update?')))">
         @csrf @method('DELETE')
         <button class="rounded-lg px-3 py-2 text-xs font-semibold text-rose-700 hover:bg-rose-50">{{ __('Delete') }}</button>
        </form>
       @endif
      </div>
     @endif
    </li>
   @endforeach
  </ol>
 @endif

 @if($isAdmin)
  <details class="mt-4 rounded-2xl bg-[#F4F8F5] ring-1 ring-[#DCE5DF]" @if($errors->hasAny(['type','title','event_date','link','body','file'])) open @endif>
   <summary class="cursor-pointer list-none px-5 py-4 text-sm font-semibold text-[#0E6B43] [&::-webkit-details-marker]:hidden">+ {{ __('Add an update (admit card, exam date, result)') }}</summary>
   <form method="POST" action="{{ route('job-updates.store', $job) }}" enctype="multipart/form-data" class="grid gap-4 px-5 pb-5 sm:grid-cols-2">
    @csrf
    @php($fieldCls = 'mt-1 w-full rounded-xl border-0 bg-white px-3 py-2.5 text-sm ring-1 ring-[#DCE5DF] focus:ring-2 focus:ring-[#0E6B43]')
    <label class="text-sm font-medium text-slate-700">{{ __('Type') }}
     <select name="type" required class="{{ $fieldCls }}">
      @foreach(\App\Models\JobUpdate::TYPES as $key => $label)<option value="{{ $key }}" @selected(old('type') === $key)>{{ __($label) }}</option>@endforeach
     </select>
    </label>
    <label class="text-sm font-medium text-slate-700">{{ __('Date (exam, admit card download etc.)') }}
     <input type="date" name="event_date" value="{{ old('event_date') }}" class="{{ $fieldCls }}">
    </label>
    <label class="text-sm font-medium text-slate-700 sm:col-span-2">{{ __('Title') }}
     <input name="title" required maxlength="255" value="{{ old('title') }}" placeholder="{{ __('e.g. Admit card download for the written exam') }}" class="{{ $fieldCls }}">
     @error('title')<span class="mt-1 block text-xs text-rose-600">{{ $message }}</span>@enderror
    </label>
    <label class="text-sm font-medium text-slate-700 sm:col-span-2">{{ __('Official link (optional)') }}
     <input type="url" name="link" value="{{ old('link') }}" placeholder="https://dcfeni.teletalk.com.bd/admit" class="{{ $fieldCls }}">
     @error('link')<span class="mt-1 block text-xs text-rose-600">{{ $message }}</span>@enderror
    </label>
    <label class="text-sm font-medium text-slate-700 sm:col-span-2">{{ __('Details (optional)') }}
     <textarea name="body" rows="3" class="{{ $fieldCls }}">{{ old('body') }}</textarea>
    </label>
    <label class="text-sm font-medium text-slate-700">{{ __('Notice file (PDF or image, optional)') }}
     <input type="file" name="file" accept=".pdf,image/*" class="mt-1 block w-full text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-white file:px-3 file:py-2 file:font-semibold file:text-[#0E6B43]">
     @error('file')<span class="mt-1 block text-xs text-rose-600">{{ $message }}</span>@enderror
    </label>
    <label class="flex items-center gap-2 self-end text-sm text-slate-700">
     <input type="checkbox" name="notify" value="1" checked class="rounded text-[#0E6B43] focus:ring-[#0E6B43]">
     {{ __('Email everyone who saved this job (:count)', ['count' => $job->savedBy()->count()]) }}
    </label>
    <div class="sm:col-span-2"><button class="rounded-xl bg-[#0E6B43] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#0B5636]">{{ __('Publish update') }}</button></div>
   </form>
  </details>
 @endif
</section>
@endif
