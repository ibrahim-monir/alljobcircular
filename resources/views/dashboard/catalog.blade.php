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
            <p class="mt-1 text-sm text-slate-500">{{ __('Add a main category or select one to add its subcategory.') }}</p>
            <form method="POST" action="{{ route('admin.catalog.categories.store') }}" class="mt-4 grid gap-2 sm:grid-cols-[1fr_1fr_auto]">@csrf
                <input name="name" maxlength="100" required placeholder="{{ __('Category or subcategory name') }}" class="min-w-0 rounded-lg border p-3">
                <select name="parent_id" class="rounded-lg border bg-white p-3">
                    <option value="">{{ __('Main category (no parent)') }}</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) old('parent_id') === (string) $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
                <button class="rounded-lg bg-blue-700 px-4 font-semibold text-white">{{ __('Add') }}</button>
            </form>
            <ul class="mt-4 divide-y">
                @forelse($categories as $category)
                    <li class="py-3">
                        <div class="flex items-center justify-between gap-3">
                            <span class="font-semibold">{{ $category->name }}</span>
                            <form method="POST" action="{{ route('admin.catalog.categories.destroy', $category) }}" onsubmit="return confirm(@js(__('Delete this category?')))">@csrf @method('DELETE')<button class="text-sm text-red-700">{{ __('Delete') }}</button></form>
                        </div>
                        @foreach($category->children as $subcategory)
                            <div class="ml-4 mt-2 flex items-center justify-between gap-3 border-l-2 border-slate-200 pl-3 text-sm">
                                <span>{{ $subcategory->name }}</span>
                                <form method="POST" action="{{ route('admin.catalog.categories.destroy', $subcategory) }}" onsubmit="return confirm(@js(__('Delete this category?')))">@csrf @method('DELETE')<button class="text-red-700">{{ __('Delete') }}</button></form>
                            </div>
                        @endforeach
                    </li>
                @empty<p class="py-4 text-slate-500">{{ __('No categories yet.') }}</p>@endforelse
            </ul>
        </section>
        <section class="rounded-2xl border bg-white p-5">
            <h2 class="text-xl font-bold">{{ __('Locations') }}</h2>
            <p class="mt-1 text-sm text-slate-500">{{ __('Add a division, district under a division, or upazila under a district.') }}</p>
            <form method="POST" action="{{ route('admin.catalog.locations.store') }}" class="mt-4 grid gap-2 sm:grid-cols-[1fr_1fr_auto]">@csrf
                <input name="name" maxlength="160" required placeholder="{{ __('Location name') }}" class="min-w-0 rounded-lg border p-3">
                <select name="parent_id" class="rounded-lg border bg-white p-3">
                    <option value="">{{ __('Top-level division or remote') }}</option>
                    @foreach($locationParents as $parent)
                        <option value="{{ $parent->id }}" @selected((string) old('parent_id') === (string) $parent->id)>
                            {{ $parent->level === 'district' ? $parent->name.' - '.($parent->parent->name ?? '') : $parent->name }}
                        </option>
                    @endforeach
                </select>
                <button class="rounded-lg bg-blue-700 px-4 font-semibold text-white">{{ __('Add') }}</button>
            </form>
            <ul class="mt-4 divide-y">
                @forelse($locations as $location)
                    <li class="py-3">
                        <div class="flex items-center justify-between gap-3">
                            <span class="font-semibold">{{ $location->name }} <span class="text-xs font-normal text-slate-500">{{ __($location->level) }}</span></span>
                            <form method="POST" action="{{ route('admin.catalog.locations.destroy', $location) }}" onsubmit="return confirm(@js(__('Delete this location?')))">@csrf @method('DELETE')<button class="text-sm text-red-700">{{ __('Delete') }}</button></form>
                        </div>
                        @foreach($location->children as $district)
                            <div class="ml-4 mt-2 border-l-2 border-slate-200 pl-3">
                                <div class="flex items-center justify-between gap-3 text-sm">
                                    <span>{{ $district->name }} <span class="text-xs text-slate-500">{{ __('district') }}</span></span>
                                    <form method="POST" action="{{ route('admin.catalog.locations.destroy', $district) }}" onsubmit="return confirm(@js(__('Delete this location?')))">@csrf @method('DELETE')<button class="text-red-700">{{ __('Delete') }}</button></form>
                                </div>
                                @foreach($district->children as $upazila)
                                    <div class="ml-4 mt-2 flex items-center justify-between gap-3 border-l-2 border-slate-100 pl-3 text-sm">
                                        <span>{{ $upazila->name }} <span class="text-xs text-slate-500">{{ __('upazila') }}</span></span>
                                        <form method="POST" action="{{ route('admin.catalog.locations.destroy', $upazila) }}" onsubmit="return confirm(@js(__('Delete this location?')))">@csrf @method('DELETE')<button class="text-red-700">{{ __('Delete') }}</button></form>
                                    </div>
                                @endforeach
                            </div>
                        @endforeach
                    </li>
                @empty<p class="py-4 text-slate-500">{{ __('No locations yet.') }}</p>@endforelse
            </ul>
        </section>
    </div>
</div>
@endsection