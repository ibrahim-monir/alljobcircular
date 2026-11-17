<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', __('All Job Circular | Your Career, Your Future'))</title>
<meta name="description" content="@yield('description', __('The latest job circulars in Bangladesh'))">
<link rel="canonical" href="{{ request()->url() }}">
<meta property="og:type" content="website">
<meta property="og:title" content="@yield('title', __('All Job Circular | Your Career, Your Future'))">
<meta property="og:description" content="@yield('description', __('The latest job circulars in Bangladesh'))">
<meta property="og:url" content="{{ request()->url() }}">
<script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@type' => 'Organization', 'name' => config('app.name'), 'url' => url('/')], JSON_UNESCAPED_SLASHES|JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_AMP|JSON_HEX_QUOT) !!}</script>
<script src="https://cdn.tailwindcss.com"></script>
<style>body{font-family:system-ui,'Noto Sans Bengali',sans-serif}.container{max-width:1180px}</style>
@stack('head')
</head>
<body class="bg-slate-50 text-slate-800">
<header class="sticky top-0 z-30 border-b border-slate-200/80 bg-white/95 shadow-[0_8px_24px_-20px_rgba(15,23,42,0.65)] backdrop-blur-xl">
 <div class="container mx-auto px-4">
  <div class="flex min-h-[76px] flex-wrap items-center justify-between gap-x-5 gap-y-3 py-3 xl:grid xl:grid-cols-[minmax(0,1fr)_auto_minmax(0,1fr)]">
   <a href="{{ route('home') }}" class="group flex shrink-0 items-center gap-3" aria-label="{{ __('All Job Circular home') }}">
    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-blue-700 to-indigo-600 text-white shadow-lg shadow-blue-900/20 transition group-hover:-translate-y-0.5">
     <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" class="h-5 w-5">
      <rect x="3.5" y="7.5" width="17" height="13" rx="2" stroke="currentColor" stroke-width="1.8"/>
      <path d="M8 7.5V5.8A1.8 1.8 0 0 1 9.8 4h4.4A1.8 1.8 0 0 1 16 5.8v1.7M3.5 12h17M10 12v2h4v-2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
     </svg>
    </span>
    <span class="leading-tight">
     <span class="block text-sm font-black tracking-[0.12em] text-slate-900 sm:text-base">ALL JOB CIRCULAR</span>
     <span class="mt-1 hidden text-[10px] font-semibold uppercase tracking-[0.18em] text-slate-500 sm:block">{{ __('Your Career, Your Future') }}</span>
    </span>
   </a>

   <nav aria-label="{{ __('Primary navigation') }}" class="hidden items-center gap-1 xl:col-start-2 xl:flex xl:justify-self-center">
    <a class="rounded-full px-3 py-2 text-sm font-semibold text-slate-600 transition hover:bg-blue-50 hover:text-blue-700" href="{{ route('jobs.index') }}">{{ __('Find jobs') }}</a>
    <a class="rounded-full px-3 py-2 text-sm font-semibold text-slate-600 transition hover:bg-blue-50 hover:text-blue-700" href="{{ route('companies.index') }}">{{ __('Employers') }}</a>
    <a class="rounded-full px-3 py-2 text-sm font-semibold text-slate-600 transition hover:bg-blue-50 hover:text-blue-700" href="{{ route('job-seekers.index') }}">{{ __('Job Seekers') }}</a>
    <a class="rounded-full px-3 py-2 text-sm font-semibold text-slate-600 transition hover:bg-blue-50 hover:text-blue-700" href="{{ route('articles.index') }}">{{ __('Articles') }}</a>
    <a class="rounded-full px-3 py-2 text-sm font-semibold text-slate-600 transition hover:bg-blue-50 hover:text-blue-700" href="{{ route('jobs.index',['category'=>'Government']) }}">{{ __('Government Jobs') }}</a>
    <a class="rounded-full px-3 py-2 text-sm font-semibold text-slate-600 transition hover:bg-blue-50 hover:text-blue-700" href="{{ route('jobs.index',['category'=>'Private']) }}">{{ __('Private Jobs') }}</a>
    <a class="rounded-full px-3 py-2 text-sm font-semibold text-slate-600 transition hover:bg-blue-50 hover:text-blue-700" href="{{ route('about') }}">{{ __('About Us') }}</a>
   </nav>

   <div class="ml-auto flex shrink-0 items-center gap-2 sm:gap-3 xl:col-start-3 xl:justify-self-end xl:ml-0">
    <div role="group" aria-label="{{ __('Switch language') }}" class="inline-flex items-center rounded-full border border-slate-200 bg-slate-100 p-1 shadow-inner">
     <a href="{{ route('language','bn') }}" hreflang="bn" lang="bn" title="{{ __('Bangla') }}" aria-current="{{ app()->getLocale() === 'bn' ? 'true' : 'false' }}" class="rounded-full px-2.5 py-1.5 text-xs font-bold tracking-wide transition {{ app()->getLocale() === 'bn' ? 'bg-white text-blue-700 shadow-sm' : 'text-slate-500 hover:text-slate-900' }}">BN</a>
     <a href="{{ route('language','en') }}" hreflang="en" lang="en" title="{{ __('English') }}" aria-current="{{ app()->getLocale() === 'en' ? 'true' : 'false' }}" class="rounded-full px-2.5 py-1.5 text-xs font-bold tracking-wide transition {{ app()->getLocale() === 'en' ? 'bg-white text-blue-700 shadow-sm' : 'text-slate-500 hover:text-slate-900' }}">EN</a>
    </div>
    @auth
     <a class="rounded-full border border-blue-100 bg-blue-50 px-3 py-2 text-xs font-bold text-blue-800 transition hover:border-blue-200 hover:bg-blue-100 sm:text-sm" href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a>
     <form method="POST" action="{{ route('logout') }}">@csrf<button class="rounded-full px-2 py-2 text-xs font-semibold text-slate-500 transition hover:bg-slate-100 hover:text-slate-900 sm:text-sm">{{ __('Logout') }}</button></form>
    @else
     <a class="rounded-full px-2 py-2 text-xs font-semibold text-slate-600 transition hover:bg-slate-100 hover:text-slate-900 sm:px-3 sm:text-sm" href="{{ route('login') }}">{{ __('Login') }}</a>
     <a class="rounded-full bg-gradient-to-r from-blue-700 to-indigo-600 px-3 py-2 text-xs font-bold text-white shadow-md shadow-blue-900/15 transition hover:-translate-y-0.5 hover:shadow-lg sm:px-4 sm:text-sm" href="{{ route('register') }}">{{ __('Register') }}</a>
    @endauth
   </div>
  </div>

  <nav aria-label="{{ __('Primary navigation') }}" class="-mx-4 flex gap-1 overflow-x-auto border-t border-slate-100 px-4 py-2 text-xs font-semibold xl:hidden">
   <a class="shrink-0 rounded-full px-3 py-2 text-slate-600 transition hover:bg-blue-50 hover:text-blue-700" href="{{ route('jobs.index') }}">{{ __('Find jobs') }}</a>
   <a class="shrink-0 rounded-full px-3 py-2 text-slate-600 transition hover:bg-blue-50 hover:text-blue-700" href="{{ route('companies.index') }}">{{ __('Employers') }}</a>
   <a class="shrink-0 rounded-full px-3 py-2 text-slate-600 transition hover:bg-blue-50 hover:text-blue-700" href="{{ route('job-seekers.index') }}">{{ __('Job Seekers') }}</a>
   <a class="shrink-0 rounded-full px-3 py-2 text-slate-600 transition hover:bg-blue-50 hover:text-blue-700" href="{{ route('articles.index') }}">{{ __('Articles') }}</a>
   <a class="shrink-0 rounded-full px-3 py-2 text-slate-600 transition hover:bg-blue-50 hover:text-blue-700" href="{{ route('jobs.index',['category'=>'Government']) }}">{{ __('Government Jobs') }}</a>
   <a class="shrink-0 rounded-full px-3 py-2 text-slate-600 transition hover:bg-blue-50 hover:text-blue-700" href="{{ route('jobs.index',['category'=>'Private']) }}">{{ __('Private Jobs') }}</a>
   <a class="shrink-0 rounded-full px-3 py-2 text-slate-600 transition hover:bg-blue-50 hover:text-blue-700" href="{{ route('about') }}">{{ __('About Us') }}</a>
  </nav>
 </div>
</header>
@if(session('success'))<div class="container mx-auto px-4 pt-4"><div class="bg-green-50 text-green-800 p-3 rounded-lg">{{ session('success') }}</div></div>@endif
@if($errors->any())<div class="container mx-auto px-4 pt-4"><div class="rounded-lg bg-red-50 p-3 text-red-800"><ul class="list-inside list-disc">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div></div>@endif
<main>@yield('content')</main>
<footer class="mt-16 bg-slate-950 text-slate-300"><div class="container mx-auto px-4 py-10 grid gap-6 md:grid-cols-2 lg:grid-cols-4"><div><div class="font-black text-white text-xl">ALL JOB CIRCULAR</div><p class="mt-2 text-sm">{{ __('Your Career, Your Future') }}</p></div><div><h3 class="font-bold text-white">{{ __('Quick Links') }}</h3><a class="block mt-2" href="{{ route('jobs.index') }}">{{ __('All Jobs') }}</a><a class="block mt-2" href="{{ route('companies.index') }}">{{ __('Employers') }}</a><a class="block mt-2" href="{{ route('job-seekers.index') }}">{{ __('Job Seekers') }}</a><a class="block mt-2" href="{{ route('articles.index') }}">{{ __('Career Articles') }}</a><a class="block mt-2" href="{{ route('register') }}">{{ __('Create Account') }}</a></div><div><h3 class="font-bold text-white">{{ __('Information') }}</h3><a class="block mt-2" href="{{ route('about') }}">{{ __('About Us') }}</a><a class="block mt-2" href="{{ route('contact') }}">{{ __('Contact Us') }}</a><a class="block mt-2" href="{{ route('privacy') }}">{{ __('Privacy Policy') }}</a><a class="block mt-2" href="{{ route('terms') }}">{{ __('Terms and Conditions') }}</a></div><div><h3 class="font-bold text-white">{{ __('Career Newsletter') }}</h3><p class="mt-2 text-sm">{{ __('Opt in for occasional job and career updates.') }}</p><form method="POST" action="{{ route('newsletter.subscribe') }}" class="mt-3 space-y-3">@csrf<label class="sr-only" for="newsletter-email">{{ __('Email address') }}</label><input id="newsletter-email" type="email" name="email" required maxlength="254" value="{{ old('email') }}" placeholder="{{ __('Email address') }}" class="w-full rounded-lg border border-slate-700 bg-slate-900 p-2 text-white"><label class="flex items-start gap-2 text-xs"><input type="checkbox" name="consent" value="1" required class="mt-1"><span>{{ __('I agree to receive the newsletter. I can unsubscribe at any time.') }}</span></label><button class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-bold text-white">{{ __('Subscribe') }}</button></form></div></div><div class="border-t border-slate-800 text-center py-4 text-xs">© {{ date('Y') }} {{ __('All rights reserved.') }}</div></footer>
</body></html>
