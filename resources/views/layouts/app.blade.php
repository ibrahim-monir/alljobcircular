<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', __('Job Khobor | Latest Job Circulars in Bangladesh'))</title>
<meta name="description" content="@yield('description', __('The latest job circulars in Bangladesh'))">
<link rel="canonical" href="{{ request()->url() }}">
<link rel="icon" href="/favicon.ico" sizes="any">
<link rel="icon" type="image/svg+xml" href="/favicon.svg">
<link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
<link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
<link rel="manifest" href="/site.webmanifest">
<meta name="theme-color" content="#1d4ed8">
<meta property="og:type" content="@yield('og_type', 'website')">
<meta property="og:title" content="@yield('title', __('Job Khobor | Latest Job Circulars in Bangladesh'))">
<meta property="og:description" content="@yield('description', __('The latest job circulars in Bangladesh'))">
<meta property="og:url" content="{{ request()->url() }}">
<meta property="og:site_name" content="Job Khobor">
<meta property="og:image" content="@yield('og_image', asset('og-image.jpg'))">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:image" content="@yield('og_image', asset('og-image.jpg'))">
<meta name="twitter:title" content="@yield('title', __('Job Khobor | Latest Job Circulars in Bangladesh'))">
<meta name="twitter:description" content="@yield('description', __('The latest job circulars in Bangladesh'))">
<script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@type' => 'Organization', 'name' => config('app.name'), 'url' => url('/')], JSON_UNESCAPED_SLASHES|JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_AMP|JSON_HEX_QUOT) !!}</script>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<script id="tw-config">tailwind.config={theme:{extend:{fontFamily:{sans:['Inter','Hind Siliguri','system-ui','sans-serif']}}}}</script>
<style>body{font-family:Inter,'Hind Siliguri',system-ui,sans-serif;-webkit-font-smoothing:antialiased}html[lang="bn"] body{font-family:'Hind Siliguri',Inter,system-ui,sans-serif}.container{max-width:1200px}</style>
@stack('head')
</head>
<body class="bg-slate-50 text-slate-800 antialiased">
<header class="sticky top-0 z-30 border-b border-slate-200/80 bg-white/95 shadow-[0_8px_24px_-20px_rgba(15,23,42,0.65)] backdrop-blur-xl">
 <div class="container mx-auto px-4">
  <div class="flex min-h-[76px] flex-wrap items-center justify-between gap-x-5 gap-y-3 py-3 xl:grid xl:grid-cols-[minmax(0,1fr)_auto_minmax(0,1fr)]">
   <a href="{{ route('home') }}" class="group flex shrink-0 items-center gap-3" aria-label="{{ __('Job Khobor home') }}">
    <img src="{{ asset('jobkhobor-logo.png') }}" alt="Job Khobor — Your Career, Your Future" width="736" height="160" class="h-10 w-auto transition group-hover:-translate-y-0.5 sm:h-11">
   </a>

   <nav aria-label="{{ __('Primary navigation') }}" class="hidden items-center gap-0.5 xl:col-start-2 xl:flex xl:justify-self-center">
    <a class="whitespace-nowrap rounded-full px-2.5 py-2 text-sm font-semibold transition {{ request()->routeIs('jobs.index') && ! request('category') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}" href="{{ route('jobs.index') }}">{{ __('Find jobs') }}</a>
    <a class="whitespace-nowrap rounded-full px-2.5 py-2 text-sm font-semibold transition {{ request()->routeIs('companies.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}" href="{{ route('companies.index') }}">{{ __('Companies') }}</a>
    <a class="whitespace-nowrap rounded-full px-2.5 py-2 text-sm font-semibold transition {{ request()->routeIs('job-seekers.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}" href="{{ route('job-seekers.index') }}">{{ __('Candidates') }}</a>
    <a class="whitespace-nowrap rounded-full px-2.5 py-2 text-sm font-semibold transition {{ request('category') === 'Government' ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}" href="{{ route('jobs.index',['category'=>'Government']) }}">{{ __('Government Jobs') }}</a>
    <a class="whitespace-nowrap rounded-full px-2.5 py-2 text-sm font-semibold transition {{ request('category') === 'Private' ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}" href="{{ route('jobs.index',['category'=>'Private']) }}">{{ __('Private Jobs') }}</a>
    <a class="whitespace-nowrap rounded-full px-2.5 py-2 text-sm font-semibold transition {{ request()->routeIs('updates.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}" href="{{ route('updates.index') }}">{{ __('Admit & Results') }}</a>
   </nav>

   <div class="ml-auto flex shrink-0 items-center gap-2 sm:gap-3 xl:col-start-3 xl:justify-self-end xl:ml-0">
    <div role="group" aria-label="{{ __('Switch language') }}" class="inline-flex items-center rounded-full border border-slate-200 bg-slate-100 p-1 shadow-inner">
     <a href="{{ route('language','bn') }}" hreflang="bn" lang="bn" title="{{ __('Bangla') }}" aria-current="{{ app()->getLocale() === 'bn' ? 'true' : 'false' }}" class="rounded-full px-2.5 py-1.5 text-xs font-bold tracking-wide transition {{ app()->getLocale() === 'bn' ? 'bg-white text-blue-700 shadow-sm' : 'text-slate-500 hover:text-slate-900' }}">BN</a>
     <a href="{{ route('language','en') }}" hreflang="en" lang="en" title="{{ __('English') }}" aria-current="{{ app()->getLocale() === 'en' ? 'true' : 'false' }}" class="rounded-full px-2.5 py-1.5 text-xs font-bold tracking-wide transition {{ app()->getLocale() === 'en' ? 'bg-white text-blue-700 shadow-sm' : 'text-slate-500 hover:text-slate-900' }}">EN</a>
    </div>
    @auth
     @if(in_array(auth()->user()->role, ['employer', 'admin']))<a class="hidden rounded-full px-3 py-2 text-xs font-bold text-slate-700 transition hover:bg-slate-100 sm:inline-flex sm:text-sm" href="{{ route('my-companies.index') }}">{{ __('My Companies') }}</a>@endif<a class="rounded-full border border-blue-100 bg-blue-50 px-3 py-2 text-xs font-bold text-blue-800 transition hover:border-blue-200 hover:bg-blue-100 sm:text-sm" href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a>
     <form method="POST" action="{{ route('logout') }}">@csrf<button class="rounded-full px-2 py-2 text-xs font-semibold text-slate-500 transition hover:bg-slate-100 hover:text-slate-900 sm:text-sm">{{ __('Logout') }}</button></form>
    @else
     <a class="rounded-full px-2 py-2 text-xs font-semibold text-slate-600 transition hover:bg-slate-100 hover:text-slate-900 sm:px-3 sm:text-sm" href="{{ route('login') }}">{{ __('Login') }}</a>
     <a class="rounded-full bg-gradient-to-r from-blue-700 to-indigo-600 px-3 py-2 text-xs font-bold text-white shadow-md shadow-blue-900/15 transition hover:-translate-y-0.5 hover:shadow-lg sm:px-4 sm:text-sm" href="{{ route('register') }}">{{ __('Register') }}</a>
    @endauth
   </div>
  </div>

  <nav aria-label="{{ __('Primary navigation') }}" class="-mx-4 flex gap-1 overflow-x-auto border-t border-slate-100 px-4 py-2 text-xs font-semibold xl:hidden">
   <a class="shrink-0 rounded-full px-3 py-2 transition {{ request()->routeIs('jobs.index') && ! request('category') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}" href="{{ route('jobs.index') }}">{{ __('Find jobs') }}</a>
   <a class="shrink-0 rounded-full px-3 py-2 transition {{ request()->routeIs('companies.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}" href="{{ route('companies.index') }}">{{ __('Companies') }}</a>
   <a class="shrink-0 rounded-full px-3 py-2 transition {{ request()->routeIs('job-seekers.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}" href="{{ route('job-seekers.index') }}">{{ __('Candidates') }}</a>
   <a class="shrink-0 rounded-full px-3 py-2 transition {{ request('category') === 'Government' ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}" href="{{ route('jobs.index',['category'=>'Government']) }}">{{ __('Government Jobs') }}</a>
   <a class="shrink-0 rounded-full px-3 py-2 transition {{ request('category') === 'Private' ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}" href="{{ route('jobs.index',['category'=>'Private']) }}">{{ __('Private Jobs') }}</a>
   <a class="shrink-0 rounded-full px-3 py-2 transition {{ request()->routeIs('updates.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}" href="{{ route('updates.index') }}">{{ __('Admit & Results') }}</a>
  </nav>
 </div>
</header>
@if(session('success'))<div class="container mx-auto px-4 pt-4"><div class="bg-green-50 text-green-800 p-3 rounded-lg">{{ session('success') }}</div></div>@endif
@if($errors->any())<div class="container mx-auto px-4 pt-4"><div class="rounded-lg bg-red-50 p-3 text-red-800"><ul class="list-inside list-disc">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div></div>@endif
<main>@yield('content')</main>
<footer class="relative {{ request()->routeIs('home') ? '' : 'mt-16' }} overflow-hidden bg-[#0d1338] text-slate-300">
 <div aria-hidden="true" class="pointer-events-none absolute inset-0">
  <div class="absolute -left-32 -top-32 h-96 w-96 rounded-full bg-indigo-600/20 blur-3xl"></div>
  <div class="absolute -bottom-40 right-0 h-96 w-96 rounded-full bg-emerald-500/10 blur-3xl"></div>
 </div>
 <div class="container relative mx-auto px-4">
  <div class="grid gap-10 py-14 md:grid-cols-2 lg:grid-cols-12">
   <div class="lg:col-span-4">
    <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
     <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-blue-600 to-indigo-600 text-white shadow-lg shadow-indigo-950/40">
      <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" class="h-5 w-5"><rect x="3.5" y="7.5" width="17" height="13" rx="2" stroke="currentColor" stroke-width="1.8"/><path d="M8 7.5V5.8A1.8 1.8 0 0 1 9.8 4h4.4A1.8 1.8 0 0 1 16 5.8v1.7M3.5 12h17M10 12v2h4v-2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
     </span>
     <span class="leading-tight">
      <span class="block text-base font-black tracking-[0.12em] text-white">JOB KHOBOR</span>
      <span class="mt-0.5 block text-[10px] font-semibold uppercase tracking-[0.18em] text-slate-400">{{ __('Your Career, Your Future') }}</span>
     </span>
    </a>
    <p class="mt-5 max-w-sm text-sm leading-6 text-slate-400">{{ __('The latest government, private and NGO job circulars in Bangladesh — searchable, up to date and free for job seekers.') }}</p>
    <div class="mt-6 flex flex-wrap gap-2">
     <a href="{{ route('jobs.index') }}" class="inline-flex items-center gap-2 rounded-lg bg-white/5 px-3.5 py-2 text-xs font-semibold text-white ring-1 ring-white/10 transition hover:bg-white/10">{{ __('Find jobs') }} →</a>
     <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 rounded-lg bg-white/5 px-3.5 py-2 text-xs font-semibold text-white ring-1 ring-white/10 transition hover:bg-white/10">{{ __('Contact Us') }}</a>
    </div>
   </div>

   <nav class="lg:col-span-2" aria-label="{{ __('For job seekers') }}">
    <h3 class="text-xs font-bold uppercase tracking-[0.16em] text-white">{{ __('For job seekers') }}</h3>
    <ul class="mt-4 space-y-2.5 text-sm">
     <li><a class="transition hover:text-white" href="{{ route('jobs.index') }}">{{ __('All Jobs') }}</a></li>
     <li><a class="transition hover:text-white" href="{{ route('jobs.index', ['category' => 'Government']) }}">{{ __('Government Jobs') }}</a></li>
     <li><a class="transition hover:text-white" href="{{ route('jobs.index', ['category' => 'Private']) }}">{{ __('Private Jobs') }}</a></li>
     <li><a class="transition hover:text-white" href="{{ route('updates.index') }}">{{ __('Admit & Results') }}</a></li>
     <li><a class="transition hover:text-white" href="{{ route('articles.index') }}">{{ __('Career Articles') }}</a></li>
     <li><a class="transition hover:text-white" href="{{ route('register') }}">{{ __('Create Account') }}</a></li>
    </ul>
   </nav>

   <nav class="lg:col-span-2" aria-label="{{ __('For employers') }}">
    <h3 class="text-xs font-bold uppercase tracking-[0.16em] text-white">{{ __('For employers') }}</h3>
    <ul class="mt-4 space-y-2.5 text-sm">
     <li><a class="transition hover:text-white" href="{{ auth()->check() && in_array(auth()->user()->role, ['employer', 'admin']) ? route('jobs.create') : route('register') }}">{{ __('Post a Job') }}</a></li>
     <li><a class="transition hover:text-white" href="{{ route('companies.index') }}">{{ __('Companies') }}</a></li>
     <li><a class="transition hover:text-white" href="{{ route('job-seekers.index') }}">{{ __('Candidates') }}</a></li>
     <li><a class="transition hover:text-white" href="{{ route('about') }}">{{ __('About Us') }}</a></li>
    </ul>
   </nav>

   <div class="md:col-span-2 lg:col-span-4">
    <h3 class="text-xs font-bold uppercase tracking-[0.16em] text-white">{{ __('Career Newsletter') }}</h3>
    <p class="mt-4 text-sm text-slate-400">{{ __('Opt in for occasional job and career updates.') }}</p>
    <form method="POST" action="{{ route('newsletter.subscribe') }}" class="mt-4">
     @csrf
     <label class="sr-only" for="newsletter-email">{{ __('Email address') }}</label>
     <div class="flex rounded-xl bg-white/5 p-1.5 ring-1 ring-white/10 focus-within:ring-indigo-400">
      <input id="newsletter-email" type="email" name="email" required maxlength="254" value="{{ old('email') }}" placeholder="{{ __('Email address') }}" class="min-w-0 flex-1 bg-transparent px-3 text-sm text-white placeholder:text-slate-500 focus:outline-none">
      <button class="shrink-0 rounded-lg bg-emerald-300 px-4 py-2 text-sm font-bold text-[#0d1338] transition hover:bg-emerald-200">{{ __('Subscribe') }}</button>
     </div>
     <label class="mt-3 flex items-start gap-2 text-xs text-slate-400"><input type="checkbox" name="consent" value="1" required class="mt-0.5 rounded border-slate-600 bg-transparent"><span>{{ __('I agree to receive the newsletter. I can unsubscribe at any time.') }}</span></label>
    </form>
   </div>
  </div>

  <div class="flex flex-col gap-4 border-t border-white/10 py-6 text-xs text-slate-500 sm:flex-row sm:items-center sm:justify-between">
   <p>© {{ date('Y') }} Job Khobor. {{ __('All rights reserved.') }}</p>
   <nav class="flex flex-wrap items-center gap-x-5 gap-y-2" aria-label="{{ __('Information') }}">
    <a class="transition hover:text-white" href="{{ route('privacy') }}">{{ __('Privacy Policy') }}</a>
    <a class="transition hover:text-white" href="{{ route('terms') }}">{{ __('Terms and Conditions') }}</a>
    <a class="transition hover:text-white" href="{{ route('contact') }}">{{ __('Contact Us') }}</a>
    <span class="hidden h-3 w-px bg-white/15 sm:block"></span>
    <a class="{{ app()->getLocale() === 'bn' ? 'font-bold text-white' : 'transition hover:text-white' }}" href="{{ route('language', 'bn') }}" lang="bn">বাংলা</a>
    <a class="{{ app()->getLocale() === 'en' ? 'font-bold text-white' : 'transition hover:text-white' }}" href="{{ route('language', 'en') }}" lang="en">English</a>
   </nav>
  </div>
 </div>
</footer>
</body></html>