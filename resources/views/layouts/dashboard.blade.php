<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>@yield('title', __('Dashboard').' | Job Khobor')</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<script id="tw-config">tailwind.config={theme:{extend:{fontFamily:{sans:['Inter','Hind Siliguri','system-ui','sans-serif']}}}}</script>
<style>
 body{font-family:Inter,'Hind Siliguri',system-ui,sans-serif}
 html[lang="bn"] body{font-family:'Hind Siliguri',Inter,system-ui,sans-serif}
 .container{max-width:1240px}
 .dash-scroll::-webkit-scrollbar{width:6px}.dash-scroll::-webkit-scrollbar-thumb{background:rgba(255,255,255,.12);border-radius:9px}
 .dash-main .container{padding-left:0;padding-right:0}
</style>
@stack('head')
</head>
@php
 $dashUser = auth()->user();
 $dashRole = $dashUser?->role;
 $ico = [
  'home' => 'M3 10.5 12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6h-6v6H4a1 1 0 0 1-1-1z',
  'briefcase' => 'M3.5 8.5h17v11a1 1 0 0 1-1 1h-15a1 1 0 0 1-1-1zM8 8.5V6a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2.5M3.5 13h17',
  'building' => 'M4 21V5a1 1 0 0 1 1-1h9a1 1 0 0 1 1 1v16M15 9h4a1 1 0 0 1 1 1v11M2.5 21h19M8 8h3M8 12h3M8 16h3',
  'plus' => 'M12 5v14M5 12h14',
  'users' => 'M16 20v-1.5a3.5 3.5 0 0 0-3.5-3.5h-5A3.5 3.5 0 0 0 4 18.5V20m6-8a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm6-7.5a4 4 0 0 1 0 7.8m2 3.2a3.5 3.5 0 0 1 2 3.1V20',
  'tag' => 'M3 12V4a1 1 0 0 1 1-1h8l9 9-9 9zM7.5 7.5h.01',
  'doc' => 'M7 3h7l5 5v12a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1zM14 3v5h5M9 13h6M9 17h6',
  'mail' => 'M3.5 6.5h17v11a1 1 0 0 1-1 1h-15a1 1 0 0 1-1-1zM3.5 7l8.5 6 8.5-6',
  'megaphone' => 'M4 10v4a1 1 0 0 0 1 1h2l6 4V5L7 9H5a1 1 0 0 0-1 1zM17 8.5a5 5 0 0 1 0 7',
  'layout' => 'M3.5 4.5h17v15h-17zM3.5 9.5h17M9.5 9.5v10',
  'chart' => 'M4 20V10M10 20V4M16 20v-7M22 20H2',
  'inbox' => 'M3.5 13.5 6 5h12l2.5 8.5V19a1 1 0 0 1-1 1h-15a1 1 0 0 1-1-1zM3.5 13.5H9l1 2h4l1-2h5.5',
  'shield' => 'M12 3 4.5 6v5.5c0 4.5 3.2 8.2 7.5 9.5 4.3-1.3 7.5-5 7.5-9.5V6z',
  'search' => 'M11 18a7 7 0 1 0 0-14 7 7 0 0 0 0 14zM21 21l-4.3-4.3',
  'user' => 'M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM4 21a8 8 0 0 1 16 0',
  'globe' => 'M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18zM3 12h18M12 3c2.5 2.6 3.8 5.6 3.8 9s-1.3 6.4-3.8 9c-2.5-2.6-3.8-5.6-3.8-9S9.5 5.6 12 3z',
  'logout' => 'M15 4h4a1 1 0 0 1 1 1v14a1 1 0 0 1-1 1h-4M10 16l-4-4 4-4M6 12h10',
 ];
  $primaryNav = [__('Dashboard'), route('dashboard'), 'home', request()->routeIs('dashboard'), 0];
 if ($dashRole === 'admin') {
  $pendingJobsBadge = \App\Models\Job::where('status', 'pending')->count();
  $pendingReportsBadge = \App\Models\JobReport::where('status', 'pending')->count();
  $unreadBadge = \App\Models\ContactMessage::where('is_read', false)->count();
  $navGroups = [
   __('Jobs') => [
    [__('Manage Job Circulars'), route('admin.jobs.index'), 'briefcase', request()->routeIs('admin.jobs.index'), $pendingJobsBadge],
    [__('Job Reports'), route('admin.job-reports.index'), 'inbox', request()->routeIs('admin.job-reports.*'), $pendingReportsBadge],
    [__('Post a Job'), route('jobs.create'), 'plus', request()->routeIs('jobs.create'), 0],
    [__('Categories & Locations'), route('admin.catalog.index'), 'tag', request()->routeIs('admin.catalog.*'), 0],
   ],
   __('People') => [
    [__('Manage Users'), route('admin.users.index'), 'users', request()->routeIs('admin.users.*'), 0],
    [__('Companies'), route('admin.companies.index'), 'building', request()->routeIs('admin.companies.*'), 0],
    [__('Contact Messages'), route('admin.messages.index'), 'inbox', request()->routeIs('admin.messages.*'), $unreadBadge],
   ],
   __('Content') => [
    [__('Manage Articles'), route('admin.articles.index'), 'doc', request()->routeIs('admin.articles.*'), 0],
    [__('Newsletter'), route('admin.newsletter.index'), 'mail', request()->routeIs('admin.newsletter.*'), 0],
    [__('Advertisements'), route('admin.advertisements.index'), 'megaphone', request()->routeIs('admin.advertisements.*'), 0],
    [__('Homepage Settings'), route('admin.site-settings.edit'), 'layout', request()->routeIs('admin.site-settings.*'), 0],
   ],
   __('System') => [
    [__('Analytics'), route('admin.analytics.index'), 'chart', request()->routeIs('admin.analytics.*'), 0],
    [__('Audit Logs'), route('admin.audit-logs.index'), 'shield', request()->routeIs('admin.audit-logs.*'), 0],
    [__('Backup & Restore'), route('admin.backups.index'), 'doc', request()->routeIs('admin.backups.*'), 0],
   ],
  ];
 } elseif ($dashRole === 'employer') {
  $navGroups = [
   __('Hiring') => [
    [__('Post a Job'), route('jobs.create'), 'plus', request()->routeIs('jobs.create'), 0],
    [__('Candidates'), route('job-seekers.index'), 'search', request()->routeIs('job-seekers.*'), 0],
   ],
  ];
 } else {
  $navGroups = [
   __('Jobs') => [
    [__('Find jobs'), route('jobs.index'), 'search', false, 0],
    [__('Companies'), route('companies.index'), 'briefcase', false, 0],
    [__('Candidates'), route('job-seekers.index'), 'users', request()->routeIs('job-seekers.*'), 0],
   ],
  ];
 }
  [$primaryLabel, $primaryUrl, $primaryIcon, $primaryActive] = $primaryNav;
 $roleLabel = ['admin' => __('Administrator'), 'employer' => __('Company'), 'job_seeker' => __('Candidate')][$dashRole] ?? '';
 $initials = collect(explode(' ', trim($dashUser?->name ?? 'U')))->filter()->take(2)->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('');
@endphp
<body class="bg-[#f4f6fb] text-slate-800 antialiased">
<div class="min-h-screen lg:pl-[272px]">

 {{-- Mobile overlay --}}
 <div id="dash-overlay" class="fixed inset-0 z-40 hidden bg-slate-950/50 backdrop-blur-sm lg:hidden" onclick="dashToggle(false)"></div>

 {{-- Sidebar --}}
 <aside id="dash-sidebar" class="fixed inset-y-0 left-0 z-50 flex w-[272px] -translate-x-full flex-col bg-[#0f1640] text-indigo-100 shadow-2xl shadow-indigo-950/40 transition-transform duration-300 lg:translate-x-0">
  <div aria-hidden="true" class="pointer-events-none absolute inset-0 overflow-hidden">
   <div class="absolute -left-24 -top-24 h-64 w-64 rounded-full bg-indigo-500/20 blur-3xl"></div>
   <div class="absolute -bottom-24 -right-20 h-64 w-64 rounded-full bg-emerald-400/10 blur-3xl"></div>
  </div>

  <a href="{{ route('home') }}" class="relative flex items-center gap-3 px-5 py-5">
   <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-500 to-blue-600 text-white shadow-lg shadow-indigo-900/40">
    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" class="h-5 w-5"><path d="{{ $ico['briefcase'] }}" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
   </span>
   <span class="leading-tight">
    <span class="block text-sm font-black tracking-[0.12em] text-white">JOB KHOBOR</span>
    <span class="mt-0.5 block text-[10px] font-semibold uppercase tracking-[0.18em] text-indigo-300/80">{{ __('Control panel') }}</span>
   </span>
  </a>

  <nav class="dash-scroll relative flex-1 overflow-y-auto px-3 pb-4" aria-label="{{ __('Dashboard navigation') }}">
   <a href="{{ $primaryUrl }}" @if($primaryActive) aria-current="page" @endif
      class="group relative mt-3 flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-bold transition {{ $primaryActive ? 'bg-white/10 text-white shadow-inner shadow-white/5' : 'text-indigo-200/80 hover:bg-white/5 hover:text-white' }}">
    @if($primaryActive)<span class="absolute left-0 top-1/2 h-6 w-1 -translate-y-1/2 rounded-r-full bg-emerald-300"></span>@endif
    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" class="h-[18px] w-[18px] shrink-0 {{ $primaryActive ? 'text-emerald-300' : 'text-indigo-300/70 group-hover:text-indigo-100' }}"><path d="{{ $ico[$primaryIcon] }}" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
    <span class="flex-1 truncate">{{ $primaryLabel }}</span>
   </a>
   @foreach($navGroups as $group => $items)
    @php
     $groupIsActive = collect($items)->contains(fn ($item) => $item[3]);
     $submenuId = 'nav-submenu-'.$loop->index;
    @endphp
    <div class="mt-3" data-nav-group data-active="{{ $groupIsActive ? 'true' : 'false' }}">
     <button type="button" aria-expanded="true" aria-controls="{{ $submenuId }}" data-nav-group-toggle
      class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left text-[10px] font-bold uppercase tracking-[0.18em] transition {{ $groupIsActive ? 'text-emerald-200' : 'text-indigo-300/60 hover:bg-white/5 hover:text-indigo-100' }}">
      <span class="flex-1">{{ $group }}</span>
      <svg viewBox="0 0 20 20" fill="none" aria-hidden="true" data-nav-chevron class="h-4 w-4 shrink-0 transition-transform"><path d="m5 7.5 5 5 5-5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
     </button>
     <ul id="{{ $submenuId }}" data-nav-submenu class="ml-3 space-y-0.5 border-l border-white/10 pl-2">
      @foreach($items as [$label, $url, $icon, $active, $badge])
       <li>
        <a href="{{ $url }}" @if($active) aria-current="page" @endif
           class="group relative flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition {{ $active ? 'bg-white/10 text-white shadow-inner shadow-white/5' : 'text-indigo-200/80 hover:bg-white/5 hover:text-white' }}">
         @if($active)<span class="absolute left-0 top-1/2 h-6 w-1 -translate-y-1/2 rounded-r-full bg-emerald-300"></span>@endif
         <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" class="h-[18px] w-[18px] shrink-0 {{ $active ? 'text-emerald-300' : 'text-indigo-300/70 group-hover:text-indigo-100' }}"><path d="{{ $ico[$icon] }}" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
         <span class="flex-1 truncate">{{ $label }}</span>
         @if($badge > 0)<span class="rounded-full bg-rose-500 px-2 py-0.5 text-[10px] font-bold text-white">{{ $badge }}</span>@endif
        </a>
       </li>
      @endforeach
     </ul>
    </div>
   @endforeach
  </nav>

  <div class="relative border-t border-white/10 p-3">
   <a href="{{ route('home') }}" class="flex items-center gap-3 rounded-xl px-3 py-2 text-sm text-indigo-200/80 transition hover:bg-white/5 hover:text-white">
    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" class="h-[18px] w-[18px]"><path d="{{ $ico['globe'] }}" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>{{ __('View Website') }}
   </a>
   <div class="mt-2 flex items-center gap-3 rounded-xl bg-white/5 p-2.5">
    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-emerald-300 to-teal-400 text-xs font-black text-[#0f1640]">{{ $initials }}</span>
    <a href="{{ route('profile.edit') }}" class="min-w-0 flex-1">
     <span class="block truncate text-sm font-semibold text-white">{{ $dashUser?->name }}</span>
     <span class="block truncate text-[11px] text-indigo-300/80">{{ $roleLabel }}</span>
    </a>
    <form method="POST" action="{{ route('logout') }}">@csrf
     <button title="{{ __('Logout') }}" class="rounded-lg p-2 text-indigo-300 transition hover:bg-white/10 hover:text-white"><span class="sr-only">{{ __('Logout') }}</span><svg viewBox="0 0 24 24" fill="none" aria-hidden="true" class="h-4 w-4"><path d="{{ $ico['logout'] }}" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
    </form>
   </div>
  </div>
 </aside>

 {{-- Top bar --}}
 <header class="sticky top-0 z-30 border-b border-slate-200/70 bg-white/80 backdrop-blur-xl">
  <div class="flex h-16 items-center gap-3 px-4 sm:px-6 lg:px-8">
   <button type="button" onclick="dashToggle(true)" class="rounded-lg border border-slate-200 p-2 text-slate-600 lg:hidden" aria-controls="dash-sidebar" aria-label="{{ __('Open menu') }}">
    <svg viewBox="0 0 24 24" fill="none" class="h-5 w-5" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
   </button>
   <form action="{{ route('jobs.index') }}" class="relative hidden max-w-md flex-1 md:block">
    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"><path d="{{ $ico['search'] }}" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
    <input name="q" placeholder="{{ __('Search by job title or company') }}" class="h-10 w-full rounded-xl border border-slate-200 bg-slate-50 pl-9 pr-3 text-sm outline-none transition focus:border-indigo-300 focus:bg-white focus:ring-4 focus:ring-indigo-100">
   </form>
   <div class="ml-auto flex items-center gap-2 sm:gap-3">
    <div role="group" aria-label="{{ __('Switch language') }}" class="inline-flex items-center rounded-full border border-slate-200 bg-slate-100 p-1">
     <a href="{{ route('language','bn') }}" class="rounded-full px-2.5 py-1 text-xs font-bold {{ app()->getLocale() === 'bn' ? 'bg-white text-indigo-700 shadow-sm' : 'text-slate-500 hover:text-slate-900' }}">BN</a>
     <a href="{{ route('language','en') }}" class="rounded-full px-2.5 py-1 text-xs font-bold {{ app()->getLocale() === 'en' ? 'bg-white text-indigo-700 shadow-sm' : 'text-slate-500 hover:text-slate-900' }}">EN</a>
    </div>
    @if($dashRole === 'admin')
     <a href="{{ route('admin.messages.index') }}" class="relative rounded-xl border border-slate-200 bg-white p-2 text-slate-600 transition hover:text-indigo-700" title="{{ __('Contact Messages') }}">
      <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" class="h-5 w-5"><path d="M6 8a6 6 0 1 1 12 0c0 7 3 8 3 8H3s3-1 3-8M10 20a2 2 0 0 0 4 0" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
      @if(($unreadBadge ?? 0) > 0)<span class="absolute -right-1 -top-1 flex h-4 min-w-4 items-center justify-center rounded-full bg-rose-500 px-1 text-[10px] font-bold text-white">{{ $unreadBadge }}</span>@endif
     </a>
    @endif
    @if(in_array($dashRole, ['admin', 'employer']))
     <a href="{{ route('jobs.create') }}" class="hidden items-center gap-1.5 rounded-xl bg-gradient-to-r from-indigo-600 to-blue-600 px-4 py-2 text-sm font-bold text-white shadow-md shadow-indigo-900/20 transition hover:-translate-y-0.5 sm:inline-flex">
      <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" class="h-4 w-4"><path d="{{ $ico['plus'] }}" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/></svg>{{ __('Post a Job') }}
     </a>
    @endif
   </div>
  </div>
 </header>

 <main class="dash-main px-4 py-6 sm:px-6 lg:px-8">
  @if(session('success'))<div class="mb-5 flex items-center gap-2 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800"><svg viewBox="0 0 24 24" fill="none" class="h-5 w-5 shrink-0" aria-hidden="true"><path d="m5 12 5 5 9-10" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>{{ session('success') }}</div>@endif
  @if($errors->any())<div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800"><ul class="list-inside list-disc">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
  @yield('content')
  <p class="mt-10 border-t border-slate-200 pt-5 text-center text-xs text-slate-400">© {{ date('Y') }} Job Khobor · {{ __('All rights reserved.') }}</p>
 </main>
</div>
<script>
 function dashToggle(open){
  document.getElementById('dash-sidebar').classList.toggle('-translate-x-full', !open);
  document.getElementById('dash-overlay').classList.toggle('hidden', !open);
 }
 document.addEventListener('keydown', e => { if (e.key === 'Escape') dashToggle(false); });
 document.querySelectorAll('[data-nav-group]').forEach(group => {
  const button = group.querySelector('[data-nav-group-toggle]');
  const submenu = group.querySelector('[data-nav-submenu]');
  const chevron = group.querySelector('[data-nav-chevron]');
  const setOpen = open => {
   button.setAttribute('aria-expanded', String(open));
   submenu.hidden = !open;
   chevron.classList.toggle('rotate-180', open);
  };
  if (group.dataset.active !== 'true') setOpen(false);
  button.addEventListener('click', () => setOpen(button.getAttribute('aria-expanded') !== 'true'));
 });
</script>
</body>
</html>