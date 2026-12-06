@php
 $jobsFilterAction = request()->routeIs('admin.jobs.index') ? route('admin.jobs.index') : route('dashboard');
 $statusStyles = [
  'published' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
  'pending' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
  'rejected' => 'bg-rose-50 text-rose-700 ring-rose-600/20',
  'draft' => 'bg-slate-100 text-slate-600 ring-slate-500/20',
  'expired' => 'bg-slate-200 text-slate-700 ring-slate-500/20',
 ];
@endphp
<section id="jobs" class="mt-6 scroll-mt-24 overflow-hidden rounded-2xl border border-slate-200/70 bg-white shadow-sm">
 <div class="flex flex-col gap-3 border-b border-slate-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
  <div><h2 class="font-bold text-slate-900">{{ __('Manage Job Circulars') }}</h2><p class="text-xs text-slate-500">{{ __('Latest 30 job posts') }}</p></div>
  <div class="flex flex-wrap gap-2">
   <a href="{{ route('jobs.import.create') }}" class="inline-flex items-center gap-1.5 self-start rounded-xl border border-indigo-200 bg-white px-4 py-2 text-sm font-bold text-indigo-700">{{ __('Import CSV') }}</a>
   <a href="{{ route('jobs.create') }}" class="inline-flex items-center gap-1.5 self-start rounded-xl bg-indigo-600 px-4 py-2 text-sm font-bold text-white shadow-sm transition hover:bg-indigo-700">
    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" class="h-4 w-4"><path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/></svg>{{ __('Post a Job') }}
   </a>
  </div>
 </div>
 <form method="GET" action="{{ $jobsFilterAction }}" class="flex flex-col gap-2 border-b border-slate-100 px-5 py-3 sm:flex-row sm:items-center">
  <label for="job-search" class="sr-only">{{ __('Search job posts') }}</label>
  <input id="job-search" type="search" name="q" value="{{ request('q') }}" maxlength="120" placeholder="{{ __('Search title, company, category, location or circular no.') }}" class="min-w-0 flex-1 rounded-lg border border-slate-200 px-3 py-2 text-sm">
  <label for="job-status-filter" class="sr-only">{{ __('Filter by status') }}</label>
  <select id="job-status-filter" name="status" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm">
   <option value="">{{ __('All statuses') }}</option>
   @foreach(['pending', 'published', 'rejected', 'draft', 'expired'] as $status)
    <option value="{{ $status }}" @selected(request('status') === $status)>{{ __(ucfirst($status)) }}</option>
   @endforeach
  </select>
  @if(auth()->user()->role === 'admin')
   <label for="job-featured-filter" class="sr-only">{{ __('Featured status') }}</label>
   <select id="job-featured-filter" name="featured" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm">
    <option value="">{{ __('Any featured status') }}</option>
    <option value="1" @selected(request('featured') === '1')>{{ __('Featured only') }}</option>
   </select>
   <label for="job-duplicate-filter" class="sr-only">{{ __('Duplicate status') }}</label>
   <select id="job-duplicate-filter" name="possible_duplicate" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm">
    <option value="">{{ __('Any duplicate status') }}</option>
    <option value="1" @selected(request('possible_duplicate') === '1')>{{ __('Possible duplicates only') }}</option>
   </select>
  @endif
  <button class="rounded-lg border border-indigo-200 bg-indigo-50 px-4 py-2 text-sm font-bold text-indigo-700">{{ __('Filter') }}</button>
  @if(request()->filled('q') || request()->filled('status') || request()->filled('featured') || request()->filled('possible_duplicate'))
   <a href="{{ $jobsFilterAction }}" class="rounded-lg px-3 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-100">{{ __('Clear filters') }}</a>
  @endif
 </form>
 <form id="bulk-jobs-form" method="POST" action="{{ route('admin.jobs.bulk-action') }}" class="flex flex-col gap-2 border-b border-slate-100 bg-slate-50/70 px-5 py-3 sm:flex-row sm:items-center">
  @csrf
  <label for="bulk-job-action" class="sr-only">{{ __('Bulk action') }}</label>
  <select id="bulk-job-action" name="action" required class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm">
   <option value="">{{ __('Choose bulk action') }}</option>
   <option value="approve">{{ __('Approve / Publish selected') }}</option>
   <option value="reject">{{ __('Reject selected') }}</option>
   <option value="delete">{{ __('Delete selected') }}</option>
   <option value="feature">{{ __('Feature selected') }}</option>
   <option value="unfeature">{{ __('Remove featured from selected') }}</option>
   <option value="urgent">{{ __('Mark selected urgent') }}</option>
   <option value="clear_urgent">{{ __('Clear urgent badge') }}</option>
   <option value="verify">{{ __('Verify selected jobs') }}</option>
   <option value="unverify">{{ __('Remove verification') }}</option>
  </select>
  <button class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-bold text-white transition hover:bg-indigo-700">{{ __('Apply to selected') }}</button>
 </form>
 <div class="overflow-x-auto">
  <table class="w-full text-left text-sm">
   <thead class="bg-slate-50/80 text-xs uppercase tracking-wide text-slate-500">
    <tr>
     <th class="px-5 py-3 font-semibold"><input id="select-all-jobs" type="checkbox" aria-label="{{ __('Select all jobs') }}" class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500"></th>
     <th class="px-5 py-3 font-semibold">{{ __('Job') }}</th><th class="px-5 py-3 font-semibold">{{ __('Company') }}</th><th class="px-5 py-3 font-semibold">{{ __('Status') }}</th><th class="px-5 py-3 text-right font-semibold">{{ __('Actions') }}</th>
    </tr>
   </thead>
   <tbody class="divide-y divide-slate-100">
    @forelse($jobs as $job)
     <tr class="transition hover:bg-slate-50/70">
      <td class="px-5 py-3.5"><input type="checkbox" name="job_ids[]" value="{{ $job->id }}" form="bulk-jobs-form" class="bulk-job-checkbox rounded border-slate-300 text-indigo-600 focus:ring-indigo-500" aria-label="{{ __('Select job: :title', ['title' => $job->title]) }}"></td>
      <td class="px-5 py-3.5">
       <div class="flex items-center gap-3">
        @if($logoUrl = $job->displayLogoUrl())
         <img src="{{ $logoUrl }}" alt="" loading="lazy" class="h-10 w-10 shrink-0 rounded-lg border border-slate-200 bg-white object-contain p-1">
        @else
         <span aria-hidden="true" class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-slate-200 bg-slate-50 text-sm font-bold text-slate-500">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($job->company_name, 0, 1)) }}</span>
        @endif
        <div class="min-w-0">
         <p class="font-semibold text-slate-900">{{ $job->title }}</p>
         <p class="text-xs text-slate-500">{{ $job->company_name }}@if($job->deadline) · {{ __('Deadline:') }} {{ $job->deadline->translatedFormat('d M Y') }}@endif</p>
         <p class="mt-1 text-xs text-slate-500">{{ $job->category_label }} · {{ $job->location_label }}</p>
         <div class="mt-1 flex flex-wrap gap-1">
          @if($job->featured)<span class="rounded-full bg-amber-100 px-2 py-0.5 text-[10px] font-semibold text-amber-800">{{ __('Featured') }}</span>@endif
          @if($job->urgent)<span class="rounded-full bg-rose-100 px-2 py-0.5 text-[10px] font-semibold text-rose-800">{{ __('Urgent') }}</span>@endif
          @if($job->verified)<span class="rounded-full bg-sky-100 px-2 py-0.5 text-[10px] font-semibold text-sky-800">{{ __('Verified') }}</span>@endif
         </div>
         @if($job->possible_duplicate)
          <p class="mt-1 text-xs font-semibold text-amber-700">{{ __('Possible duplicate') }}</p>
         @endif
         @if($job->scheduled_at?->isFuture())
          <p class="mt-1 text-xs font-semibold text-indigo-700">{{ __('Scheduled:') }} {{ $job->scheduled_at->translatedFormat('d M Y, h:i A') }}</p>
         @endif
        </div>
       </div>
      </td>
      <td class="px-5 py-3.5 text-slate-600">{{ $job->employer?->name ?? '—' }}</td>
      <td class="px-5 py-3.5"><span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset {{ $statusStyles[$job->status] ?? 'bg-slate-100 text-slate-600 ring-slate-500/20' }}">{{ __(ucfirst($job->status)) }}</span></td>
      <td class="px-5 py-3.5">
       <div class="flex flex-wrap items-center justify-end gap-1.5">
        @if(! in_array($job->status, ['published', 'expired'], true))
         <form method="POST" action="{{ route('admin.jobs.approve', $job) }}">@csrf<button class="rounded-lg bg-emerald-600 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-emerald-700">{{ __('Approve') }}</button></form>
        @endif
        <form method="POST" action="{{ route('admin.jobs.reject', $job) }}">@csrf<button class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-600 transition hover:border-rose-200 hover:bg-rose-50 hover:text-rose-700">{{ __('Reject') }}</button></form>
        @if(in_array($job->status, ['published', 'expired'], true))
         <a href="{{ route('jobs.show', $job) }}" class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-indigo-600 transition hover:bg-indigo-50">{{ __('View') }}</a>
        @endif
        <a href="{{ route('jobs.edit', $job) }}" class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-100">{{ __('Edit') }}</a>
        @if(in_array($job->status, ['published', 'expired'], true) && ! $job->scheduled_at?->isFuture())
         <form method="POST" action="{{ route('jobs.renew', $job) }}">@csrf<button class="rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700">{{ __('Renew 30 days') }}</button></form>
        @endif
        <form method="POST" action="{{ route('jobs.destroy', $job) }}" onsubmit="return confirm(@js(__('Delete this job and its applications?')))">
         @csrf @method('DELETE')
         <button class="rounded-lg p-1.5 text-slate-400 transition hover:bg-rose-50 hover:text-rose-600" title="{{ __('Delete') }}"><span class="sr-only">{{ __('Delete') }}</span><svg viewBox="0 0 24 24" fill="none" aria-hidden="true" class="h-4 w-4"><path d="M4 7h16M10 11v6M14 11v6M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2l1-12M9 7V4h6v3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
        </form>
       </div>
      </td>
     </tr>
    @empty
     <tr><td colspan="5" class="px-5 py-12 text-center text-sm text-slate-500">{{ request()->filled('q') || request()->filled('status') ? __('No jobs match your filters.') : __('No job posts yet.') }}</td></tr>
    @endforelse
   </tbody>
  </table>
 </div>
 @if($jobs instanceof \Illuminate\Pagination\AbstractPaginator)
  <div class="border-t border-slate-100 px-5 py-4">{{ $jobs->links() }}</div>
 @endif
 <script>
  document.getElementById('select-all-jobs')?.addEventListener('change', function () {
   document.querySelectorAll('.bulk-job-checkbox').forEach((checkbox) => { checkbox.checked = this.checked; });
  });
  document.getElementById('bulk-jobs-form')?.addEventListener('submit', function (event) {
   if (!document.querySelector('.bulk-job-checkbox:checked')) {
    event.preventDefault();
    window.alert(@js(__('Select at least one job.')));
    return;
   }
   if (this.querySelector('[name="action"]').value === 'delete' && !window.confirm(@js(__('Delete selected jobs and their applications?')))) {
    event.preventDefault();
   }
  });
 </script>
</section>
