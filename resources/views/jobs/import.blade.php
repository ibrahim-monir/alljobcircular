@extends('layouts.dashboard')
@section('title', __('Import Jobs from CSV').' | Job Khobor')
@section('content')
<div class="container mx-auto max-w-3xl px-4 py-10">
    <a href="{{ route('dashboard') }}" class="text-sm font-semibold text-blue-700 hover:underline">← {{ __('Dashboard') }}</a>
    <h1 class="mt-4 text-3xl font-black">{{ __('Import Jobs from CSV') }}</h1>
    <p class="mt-2 text-slate-600">{{ __('Upload up to 100 jobs using the CSV template. Employer submissions remain pending approval.') }}</p>
    <a href="{{ route('jobs.import.template') }}" class="mt-4 inline-flex rounded-lg border border-blue-200 bg-blue-50 px-4 py-2 font-semibold text-blue-800">{{ __('Download CSV template') }}</a>

    @if($errors->any())
        <div class="mt-5 rounded-xl bg-red-50 p-4 text-sm text-red-800">
            @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
        </div>
    @endif
    @if(session('import_errors'))
        <div class="mt-5 rounded-xl bg-amber-50 p-4 text-sm text-amber-900">
            <p class="font-bold">{{ __('Rows skipped due to errors:') }}</p>
            <ul class="mt-2 list-inside list-disc">@foreach(session('import_errors') as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form method="POST" action="{{ route('jobs.import') }}" enctype="multipart/form-data" class="mt-6 space-y-5 rounded-2xl border bg-white p-6">
        @csrf
        <label class="block text-sm font-semibold">
            {{ __('Verified company') }}
            <select name="company_id" required class="mt-1 w-full rounded-lg border p-3">
                <option value="">{{ __('Select company') }}</option>
                @foreach($companies as $company)
                    <option value="{{ $company->id }}" @selected(old('company_id') == $company->id)>{{ $company->name }}</option>
                @endforeach
            </select>
            @if($companies->isEmpty())
                <span class="mt-2 block text-xs font-normal text-amber-700">{{ __('Create and verify a company before importing job posts.') }} <a href="{{ route('my-companies.index') }}" class="font-semibold underline">{{ __('Manage companies') }}</a></span>
            @endif
        </label>
        <label class="block text-sm font-semibold">
            {{ __('CSV file') }}
            <input type="file" name="file" required accept=".csv,text/csv" class="mt-1 block w-full rounded-lg border p-3">
            <span class="mt-1 block text-xs font-normal text-slate-500">{{ __('CSV only, up to 5 MB. Required columns: title, category, job_type, location, deadline, description.') }}</span>
        </label>
        <button class="rounded-lg bg-blue-700 px-5 py-3 font-bold text-white">{{ __('Import jobs') }}</button>
    </form>
</div>
@endsection
