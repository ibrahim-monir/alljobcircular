@extends('layouts.dashboard')
@section('title', ($advertisement->exists ? __('Edit') : __('Create')).' '.__('Advertisement').' | Job Khobor')
@section('content')
<div class="container mx-auto max-w-3xl px-4 py-10">
    <a href="{{ route('admin.advertisements.index') }}" class="font-semibold text-blue-700">← {{ __('Manage advertisements') }}</a>
    <h1 class="mt-3 text-3xl font-black">{{ $advertisement->exists ? __('Edit Advertisement') : __('Create Advertisement') }}</h1>
    <form method="POST" enctype="multipart/form-data" action="{{ $advertisement->exists ? route('admin.advertisements.update', $advertisement) : route('admin.advertisements.store') }}" class="mt-6 space-y-5 rounded-2xl border bg-white p-6">
        @csrf
        @if($advertisement->exists) @method('PUT') @endif
        <label class="block text-sm font-semibold">{{ __('Title') }}<input name="title" value="{{ old('title', $advertisement->title) }}" required maxlength="160" class="mt-1 w-full rounded-lg border p-3">@error('title')<span class="text-red-600">{{ $message }}</span>@enderror</label>
        <label class="block text-sm font-semibold">{{ __('Destination URL') }}<input type="url" name="target_url" value="{{ old('target_url', $advertisement->target_url) }}" required maxlength="2048" placeholder="https://example.com" class="mt-1 w-full rounded-lg border p-3">@error('target_url')<span class="text-red-600">{{ $message }}</span>@enderror</label>
        <label class="block text-sm font-semibold">{{ __('Accessible image description') }}<input name="alt_text" value="{{ old('alt_text', $advertisement->alt_text) }}" required maxlength="180" class="mt-1 w-full rounded-lg border p-3">@error('alt_text')<span class="text-red-600">{{ $message }}</span>@enderror</label>
        <label class="block text-sm font-semibold">{{ __('Placement') }}<select name="placement" required class="mt-1 w-full rounded-lg border p-3">@foreach($placements as $value => $label)<option value="{{ $value }}" @selected(old('placement', $advertisement->placement) === $value)>{{ __($label) }}</option>@endforeach</select>@error('placement')<span class="text-red-600">{{ $message }}</span>@enderror</label>
        <label class="block text-sm font-semibold">{{ __('Banner image (JPG, PNG, or WebP; max 2 MB)') }}<input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" {{ $advertisement->exists ? '' : 'required' }} class="mt-1 w-full rounded-lg border p-3">@error('image')<span class="text-red-600">{{ $message }}</span>@enderror</label>
        @if($advertisement->exists)<img src="{{ route('advertisements.image', $advertisement) }}" alt="" class="max-h-48 rounded border object-contain">@endif
        <div class="grid gap-5 sm:grid-cols-2"><label class="block text-sm font-semibold">{{ __('Start time (optional)') }}<input type="datetime-local" name="starts_at" value="{{ old('starts_at', $advertisement->starts_at?->format('Y-m-d\TH:i')) }}" class="mt-1 w-full rounded-lg border p-3">@error('starts_at')<span class="text-red-600">{{ $message }}</span>@enderror</label><label class="block text-sm font-semibold">{{ __('End time (optional)') }}<input type="datetime-local" name="ends_at" value="{{ old('ends_at', $advertisement->ends_at?->format('Y-m-d\TH:i')) }}" class="mt-1 w-full rounded-lg border p-3">@error('ends_at')<span class="text-red-600">{{ $message }}</span>@enderror</label></div>
        <label class="flex items-center gap-2 text-sm font-semibold"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $advertisement->is_active))> {{ __('Enable advertisement') }}</label>
        <p class="text-sm text-slate-500">{{ __('Only validated image banners and HTTP/HTTPS destinations are supported; scripts and embedded HTML are not allowed.') }}</p>
        <button class="rounded-lg bg-blue-700 px-5 py-3 font-bold text-white">{{ __('Save Advertisement') }}</button>
    </form>
</div>
@endsection