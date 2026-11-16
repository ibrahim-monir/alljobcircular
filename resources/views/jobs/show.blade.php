@extends('layouts.app')
@section('title',$job->title.' | All Job Circular')
@section('description',Str::limit(strip_tags($job->description),155))
@push('head')
<script type="application/ld+json">{!! json_encode(['@context'=>'https://schema.org/','@type'=>'JobPosting','title'=>$job->title,'description'=>strip_tags($job->description),'datePosted'=>$job->created_at->toDateString(),'validThrough'=>$job->deadline->toISOString(),'employmentType'=>$job->job_type,'hiringOrganization'=>['@type'=>'Organization','name'=>$job->company_name],'jobLocation'=>['@type'=>'Place','address'=>['@type'=>'PostalAddress','addressLocality'=>$job->location,'addressCountry'=>'BD']]], JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_AMP|JSON_HEX_QUOT) !!}</script>
@endpush
@section('content')
<div class="container mx-auto px-4 py-10 grid lg:grid-cols-3 gap-6">
 <div class="lg:col-span-2 bg-white rounded-2xl border p-7"><span class="text-sm text-blue-700 font-bold">{{ $job->category }}</span><h1 class="text-3xl font-black mt-2">{{ $job->title }}</h1><p class="text-slate-500 mt-2">{{ $job->company_name }} · {{ $job->location }}</p>
 <div class="flex flex-wrap gap-2 mt-5"><span class="bg-slate-100 rounded-full px-3 py-2 text-sm">{{ __($job->job_type) }}</span><span class="bg-slate-100 rounded-full px-3 py-2 text-sm">{{ __($job->salary_label) }}</span>@if($job->vacancies)<span class="bg-slate-100 rounded-full px-3 py-2 text-sm">{{ $job->vacancies }} {{ __('vacancies') }}</span>@endif</div>
 @if($job->education || $job->experience)<div class="mt-5 grid gap-3 sm:grid-cols-2">@if($job->education)<p><b>{{ __('Education') }}:</b> {{ $job->education }}</p>@endif @if($job->experience)<p><b>{{ __('Experience') }}:</b> {{ $job->experience }}</p>@endif</div>@endif
 <h2 class="font-bold text-xl mt-8">{{ __('Job Description') }}</h2><div class="prose max-w-none mt-3 whitespace-pre-line">{{ $job->description }}</div>
 @if($job->requirements)<h2 class="font-bold text-xl mt-8">{{ __('Requirements') }}</h2><div class="mt-3 whitespace-pre-line">{{ $job->requirements }}</div>@endif
 @if($job->responsibilities)<h2 class="font-bold text-xl mt-8">{{ __('Job responsibilities') }}</h2><div class="mt-3 whitespace-pre-line">{{ $job->responsibilities }}</div>@endif
 @if($job->benefits)<h2 class="font-bold text-xl mt-8">{{ __('Benefits') }}</h2><div class="mt-3 whitespace-pre-line">{{ $job->benefits }}</div>@endif
 <div class="mt-8 text-sm text-slate-500">{{ __('Deadline:') }} {{ $job->deadline->translatedFormat('d M Y') }}</div></div>
 <aside class="bg-white rounded-2xl border p-6 h-fit">@auth @if(auth()->user()->role==='admin'||(auth()->user()->role==='employer'&&auth()->user()->id===$job->employer_id))<a href="{{ route('jobs.edit',$job) }}" class="mb-4 block text-sm font-semibold text-blue-700">{{ __('Edit this listing') }}</a>@endif @endauth<h2 class="font-bold text-xl">{{ __('Apply for this job') }}</h2>
 @auth @if(auth()->user()->role==='job_seeker')<form method="POST" action="{{ route('jobs.apply',$job) }}" class="mt-4">@csrf<textarea name="cover_letter" class="w-full border rounded-lg p-3" rows="5" placeholder="{{ __('Cover letter (optional)') }}"></textarea><button class="w-full bg-blue-700 text-white rounded-lg p-3 mt-3 font-bold">{{ __('Apply Now') }}</button></form><form method="POST" action="{{ route('jobs.save',$job) }}" class="mt-2">@csrf<button class="w-full border border-blue-700 text-blue-700 rounded-lg p-3">{{ __('Save Job') }}</button></form>@else<p class="text-sm text-slate-500 mt-3">{{ __('Use a Job Seeker account to apply.') }}</p>@endif
 @else<a class="block text-center bg-blue-700 text-white rounded-lg p-3 mt-4" href="{{ route('login') }}">{{ __('Login to Apply') }}</a>@endauth
 @if($job->application_method)<div class="mt-4 rounded-lg bg-slate-50 p-3 text-sm"><b>{{ __('Additional application instructions') }}</b><p class="mt-1 whitespace-pre-line">{{ $job->application_method }}</p></div>@endif
 <p class="text-xs text-slate-500 mt-4">{{ __('Apply only through the official method shown in this listing. Never pay an employer to get a job.') }}</p></aside>
</div>
@endsection
