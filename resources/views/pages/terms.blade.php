@extends('layouts.app')
@section('title', __('Terms and Conditions').' | All Job Circular')
@section('content')
<article class="container mx-auto max-w-4xl px-4 py-12">
    <h1 class="text-3xl font-black">{{ __('Terms and Conditions') }}</h1>
    <p class="mt-2 text-sm text-slate-500">{{ __('Last updated:') }} {{ now()->translatedFormat('d M Y') }}</p>
    <div class="mt-6 space-y-5 rounded-2xl border bg-white p-6 leading-7 text-slate-700">
        <section><h2 class="font-bold">{{ __('Using the portal') }}</h2><p>{{ __('Provide accurate account and application information. Keep your credentials private and use the portal lawfully.') }}</p></section>
        <section><h2 class="font-bold">{{ __('Job listings and applications') }}</h2><p>{{ __('Employers are responsible for the accuracy and legality of their listings. Listings require review before publication. Applicants should verify opportunities independently and must not pay to obtain a job.') }}</p></section>
        <section><h2 class="font-bold">{{ __('Prohibited use') }}</h2><p>{{ __('Do not post fraudulent, discriminatory, misleading, or unlawful content, or use another person\'s personal information without permission. We may restrict accounts or remove content that violates these rules.') }}</p></section>
        <section><h2 class="font-bold">{{ __('Service status') }}</h2><p>{{ __('Listings and application status are provided as submitted by portal users. The portal does not guarantee employment or the accuracy of third-party statements.') }}</p></section>
        <section><h2 class="font-bold">{{ __('Online payments') }}</h2><p>{{ __('Online payment processing is not currently enabled. No job seeker should pay an employer through this portal.') }}</p></section>
        <p class="border-t pt-4 text-sm text-slate-500">{{ __('These starter terms require review by qualified counsel before production use.') }}</p>
    </div>
</article>
@endsection
