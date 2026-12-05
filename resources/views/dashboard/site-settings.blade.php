@extends('layouts.dashboard')
@section('title', __('Homepage Settings').' | Job Khobor')
@section('content')
<div class="container mx-auto max-w-3xl px-4 py-10">
    <div class="flex items-center justify-between gap-4">
        <div><p class="text-sm font-bold uppercase tracking-wide text-blue-700">{{ __('Administration') }}</p><h1 class="mt-1 text-3xl font-black">{{ __('Homepage Settings') }}</h1></div>
        <a href="{{ route('dashboard') }}" class="rounded-lg border bg-white px-4 py-3 font-semibold">{{ __('Dashboard') }}</a>
    </div>
    <form method="POST" action="{{ route('admin.site-settings.update') }}" class="mt-6 space-y-5 rounded-2xl border bg-white p-6">
        @csrf @method('PUT')
        <fieldset class="space-y-3">
            <legend class="text-sm font-bold">{{ __('Hero eyebrow') }}</legend>
            <label class="block text-sm font-semibold">{{ __('English') }}<input name="hero_eyebrow_en" value="{{ old('hero_eyebrow_en', $settings->hero_eyebrow_en) }}" required maxlength="120" class="mt-1 w-full rounded-lg border p-3">@error('hero_eyebrow_en')<span class="text-red-600">{{ $message }}</span>@enderror</label>
            <label class="block text-sm font-semibold">{{ __('Bangla') }}<input name="hero_eyebrow_bn" value="{{ old('hero_eyebrow_bn', $settings->hero_eyebrow_bn) }}" required maxlength="120" class="mt-1 w-full rounded-lg border p-3">@error('hero_eyebrow_bn')<span class="text-red-600">{{ $message }}</span>@enderror</label>
        </fieldset>
        <fieldset class="space-y-3">
            <legend class="text-sm font-bold">{{ __('Hero heading') }}</legend>
            <label class="block text-sm font-semibold">{{ __('English') }}<input name="hero_title_en" value="{{ old('hero_title_en', $settings->hero_title_en) }}" required maxlength="180" class="mt-1 w-full rounded-lg border p-3">@error('hero_title_en')<span class="text-red-600">{{ $message }}</span>@enderror</label>
            <label class="block text-sm font-semibold">{{ __('Bangla') }}<input name="hero_title_bn" value="{{ old('hero_title_bn', $settings->hero_title_bn) }}" required maxlength="180" class="mt-1 w-full rounded-lg border p-3">@error('hero_title_bn')<span class="text-red-600">{{ $message }}</span>@enderror</label>
        </fieldset>
        <fieldset class="space-y-3">
            <legend class="text-sm font-bold">{{ __('Hero subtitle') }}</legend>
            <label class="block text-sm font-semibold">{{ __('English') }}<textarea name="hero_subtitle_en" required maxlength="250" rows="2" class="mt-1 w-full rounded-lg border p-3">{{ old('hero_subtitle_en', $settings->hero_subtitle_en) }}</textarea>@error('hero_subtitle_en')<span class="text-red-600">{{ $message }}</span>@enderror</label>
            <label class="block text-sm font-semibold">{{ __('Bangla') }}<textarea name="hero_subtitle_bn" required maxlength="250" rows="2" class="mt-1 w-full rounded-lg border p-3">{{ old('hero_subtitle_bn', $settings->hero_subtitle_bn) }}</textarea>@error('hero_subtitle_bn')<span class="text-red-600">{{ $message }}</span>@enderror</label>
        </fieldset>
        <fieldset class="space-y-3">
            <legend class="text-sm font-bold">{{ __('Featured jobs heading') }}</legend>
            <label class="block text-sm font-semibold">{{ __('English') }}<input name="featured_jobs_heading_en" value="{{ old('featured_jobs_heading_en', $settings->featured_jobs_heading_en) }}" required maxlength="120" class="mt-1 w-full rounded-lg border p-3">@error('featured_jobs_heading_en')<span class="text-red-600">{{ $message }}</span>@enderror</label>
            <label class="block text-sm font-semibold">{{ __('Bangla') }}<input name="featured_jobs_heading_bn" value="{{ old('featured_jobs_heading_bn', $settings->featured_jobs_heading_bn) }}" required maxlength="120" class="mt-1 w-full rounded-lg border p-3">@error('featured_jobs_heading_bn')<span class="text-red-600">{{ $message }}</span>@enderror</label>
        </fieldset>
        <fieldset class="space-y-3">
            <legend class="text-sm font-bold">{{ __('Latest jobs heading') }}</legend>
            <label class="block text-sm font-semibold">{{ __('English') }}<input name="latest_jobs_heading_en" value="{{ old('latest_jobs_heading_en', $settings->latest_jobs_heading_en) }}" required maxlength="120" class="mt-1 w-full rounded-lg border p-3">@error('latest_jobs_heading_en')<span class="text-red-600">{{ $message }}</span>@enderror</label>
            <label class="block text-sm font-semibold">{{ __('Bangla') }}<input name="latest_jobs_heading_bn" value="{{ old('latest_jobs_heading_bn', $settings->latest_jobs_heading_bn) }}" required maxlength="120" class="mt-1 w-full rounded-lg border p-3">@error('latest_jobs_heading_bn')<span class="text-red-600">{{ $message }}</span>@enderror</label>
        </fieldset>
        <fieldset class="space-y-3 border-t pt-5">
            <legend class="text-sm font-bold">{{ __('Job listing') }}</legend>
            <label class="flex items-start gap-3 rounded-lg border p-4">
                <input type="hidden" name="show_sector_ribbon" value="0">
                <input type="checkbox" name="show_sector_ribbon" value="1" @checked(old('show_sector_ribbon', \App\Models\SiteSetting::flag('show_sector_ribbon'))) class="mt-1 h-5 w-5 rounded text-blue-700">
                <span>
                    <span class="block text-sm font-semibold">{{ __('Show Government / Private ribbon on job cards') }}</span>
                    <span class="mt-0.5 block text-xs text-slate-500">{{ __('The coloured corner ribbon on each card in the jobs list.') }}</span>
                </span>
            </label>
        </fieldset>
        <button class="rounded-lg bg-blue-700 px-5 py-3 font-bold text-white">{{ __('Save Homepage') }}</button>
    </form>
</div>
@endsection