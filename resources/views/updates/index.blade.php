@extends('layouts.app')
@section('title', __('Admit card, exam and result updates').' | Job Khobor')
@section('description', __('Latest admit card, exam date, viva and result notices for government job circulars in Bangladesh.'))
@section('content')
@php($types = \App\Models\JobUpdate::TYPES)
<section class="border-b border-slate-200 bg-[#F6F7F8]">
 <div class="container mx-auto px-4 py-6">
  <nav aria-label="{{ __('Breadcrumb') }}" class="flex flex-wrap items-center gap-2 text-[15px]">
   <a href="{{ route('home') }}" class="text-[#0E6B43] hover:underline">{{ __('Home') }}</a>
   <span class="text-slate-400" aria-hidden="true">/</span>
   <span class="font-medium text-slate-900">{{ __('Updates') }}</span>
  </nav>
  <h1 class="mt-3 text-2xl font-bold text-slate-900 sm:text-3xl">{{ __('Admit card, exam and result updates') }}</h1>
  <p class="mt-1 max-w-2xl text-sm text-slate-600">{{ __('Every new notice for the circulars on Job Khobor, newest first.') }}</p>
  <nav aria-label="{{ __('Update type') }}" class="-mx-1 mt-4 flex gap-2 overflow-x-auto px-1 pb-1 [scrollbar-width:none]">
   @php($tab = 'shrink-0 rounded-full px-3.5 py-1.5 text-sm font-medium ring-1')
   <a href="{{ route('updates.index') }}" class="{{ $tab }} {{ ! $type ? 'bg-[#0E6B43] text-white ring-[#0E6B43]' : 'bg-white text-slate-700 ring-slate-200 hover:ring-slate-400' }}">{{ __('All') }}</a>
   @foreach($types as $key => $label)
    <a href="{{ route('updates.index', ['type' => $key]) }}" @if($type === $key) aria-current="page" @endif class="{{ $tab }} {{ $type === $key ? 'bg-[#0E6B43] text-white ring-[#0E6B43]' : 'bg-white text-slate-700 ring-slate-200 hover:ring-slate-400' }}">{{ __($label) }}</a>
   @endforeach
  </nav>
 </div>
</section>

<section class="container mx-auto px-4 pb-14 pt-6">
 @if($updates->isEmpty())
  <div class="rounded-3xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
   <p class="font-semibold text-slate-700">{{ __('No updates yet.') }}</p>
   <a href="{{ route('jobs.index', ['category' => 'Government']) }}" class="mt-4 inline-block text-sm font-semibold text-[#0E6B43] hover:underline">{{ __('Browse government jobs') }}</a>
  </div>
 @else
  <ul class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
   @foreach($updates as $update)
    @php($job = $update->job)
    <li class="group relative flex flex-col rounded-2xl bg-white p-5 ring-1 ring-slate-200 transition hover:ring-[#0E6B43]/50">
     <div class="flex items-center gap-2">
      <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 {{ $update->badgeClass() }}">{{ $update->typeLabel() }}</span>
      <span class="ml-auto text-xs text-slate-500">{{ $update->created_at->translatedFormat('d M Y') }}</span>
     </div>
     <h2 class="mt-3 font-semibold leading-snug text-slate-900">
      <a href="{{ route('jobs.show', $job->slug) }}#updates" class="after:absolute after:inset-0">{{ $update->title }}</a>
     </h2>
     @if($update->event_date)<p class="mt-1 text-sm text-slate-700">{{ __('Date') }}: <b>{{ $update->event_date->translatedFormat('d M Y') }}</b></p>@endif
     <p class="mt-auto pt-3 text-sm text-slate-500"><span class="line-clamp-1">{{ $job->company_name }}</span></p>
    </li>
   @endforeach
  </ul>
  @if($updates->hasPages())<div class="mt-10">{{ $updates->links() }}</div>@endif
 @endif
</section>
@endsection
