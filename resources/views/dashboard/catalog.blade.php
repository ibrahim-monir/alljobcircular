@extends('layouts.dashboard')
@section('title', __('Job Categories and Locations').' | Job Khobor')
@section('content')
<div class="container mx-auto px-4 py-10">
    <div class="flex items-center justify-between">
        <div><p class="text-sm font-bold uppercase tracking-wide text-blue-700">{{ __('Administration') }}</p><h1 class="mt-1 text-3xl font-black">{{ __('Job Categories & Locations') }}</h1></div>
        <a href="{{ route('dashboard') }}" class="rounded-lg border bg-white px-4 py-3 font-semibold">{{ __('Back to Dashboard') }}</a>
    </div>
    @if($errors->any())
        <div class="mt-5 rounded-lg bg-red-50 p-4 text-sm text-red-700"><ul class="list-inside list-disc">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif
    <div class="mt-7 grid gap-6 lg:grid-cols-2">
        <section class="rounded-2xl border bg-white p-5">
            <h2 class="text-xl font-bold">{{ __('Categories') }}</h2>
            <form method="POST" action="{{ route('admin.catalog.categories.store') }}" class="mt-4 flex gap-2">@csrf<input name="name" maxlength="100" required placeholder="{{ __('Add category') }}" class="min-w-0 flex-1 rounded-lg border p-3"><button class="rounded-lg bg-blue-700 px-4 font-semibold text-white">{{ __('Add') }}</button></form>
            <ul class="mt-4 divide-y">
                @forelse($categories as $category)
                    <li class="flex items-center justify-between gap-3 py-3"><span>{{ $category->name }}</span>
                        <form method="POST" action="{{ route('admin.catalog.categories.destroy', $category) }}" onsubmit="return confirm(@js(__('Delete this category?')))">@csrf @method('DELETE')<button class="text-sm text-red-700">{{ __('Delete') }}</button></form>
                    </li>
                @empty<p class="py-4 text-slate-500">{{ __('No categories yet.') }}</p>@endforelse
            </ul>
        </section>
        <section class="rounded-2xl border bg-white p-5">
            <h2 class="text-xl font-bold">{{ __('Locations') }}</h2>
            <form method="POST" action="{{ route('admin.catalog.locations.store') }}" class="mt-4 flex gap-2">@csrf<input name="name" maxlength="160" required placeholder="{{ __('Add location') }}" class="min-w-0 flex-1 rounded-lg border p-3"><button class="rounded-lg bg-blue-700 px-4 font-semibold text-white">{{ __('Add') }}</button></form>
            <ul class="mt-4 divide-y">
                @forelse($locations as $location)
                    <li class="flex items-center justify-between gap-3 py-3"><span>{{ $location->name }}</span>
                        <form method="POST" action="{{ route('admin.catalog.locations.destroy', $location) }}" onsubmit="return confirm(@js(__('Delete this location?')))">@csrf @method('DELETE')<button class="text-sm text-red-700">{{ __('Delete') }}</button></form>
                    </li>
                @empty<p class="py-4 text-slate-500">{{ __('No locations yet.') }}</p>@endforelse
            </ul>
        </section>
    </div>
</div>
@endsection