@extends('layouts.app')
@section('title', __('Privacy Policy').' | Job Khobor')
@section('content')
<article class="container mx-auto max-w-4xl px-4 py-12">
    <h1 class="text-3xl font-black">{{ __('Privacy Policy') }}</h1>
    <p class="mt-2 text-sm text-slate-500">{{ __('Last updated:') }} {{ now()->translatedFormat('d M Y') }}</p>
    <div class="mt-6 space-y-5 rounded-2xl border bg-white p-6 leading-7 text-slate-700">
        <section><h2 class="font-bold">{{ __('Information we store') }}</h2><p>{{ __('Account details, profile information, CVs, saved jobs, recent searches and viewed jobs, job reports, applications, and messages submitted through this site are stored to provide the job portal services.') }}</p></section>
        <section><h2 class="font-bold">{{ __('Search history') }}</h2><p>{{ __('Recent searches are saved to the account of signed-in job seekers; only the latest 10 distinct searches are kept.') }}</p></section>
        <section><h2 class="font-bold">{{ __('CV and application access') }}</h2><p>{{ __('A CV is stored privately. It is made available to an administrator or to an employer only when you have applied for a job posted by that employer.') }}</p></section>
        <section><h2 class="font-bold">{{ __('Candidate directory and invitations') }}</h2><p>{{ __('Candidates who separately opt in to public visibility have their name, skills, education, and work experience shown to any visitor on the public candidate directory and profile pages. Employer-only visibility does not enable public visibility. Email, phone, and CV are never public. Contact details are shared with an inviting employer only after the candidate accepts and while employer visibility remains enabled. CVs are never shared through the candidate directory or hiring invitations.') }}</p></section>
        <section><h2 class="font-bold">{{ __('Use and retention') }}</h2><p>{{ __('Information is used to operate accounts, listings, and applications. Do not upload sensitive information that is not needed for a job application. Contact us to ask about your account or information.') }}</p></section>
        <section><h2 class="font-bold">{{ __('Newsletter') }}</h2><p>{{ __('If you opt in to career emails, your email address is used for newsletter messages. Subscription requires email confirmation, and every newsletter includes an unsubscribe link. Unsubscribed addresses are retained to honor that request.') }}</p></section>
        <section><h2 class="font-bold">{{ __('Payments') }}</h2><p>{{ __('This site does not currently process online payments. Do not send payment details through the contact form or to an employer to obtain a job.') }}</p></section>
        <section><h2 class="font-bold">{{ __('Contact') }}</h2><p>{{ __('For privacy questions, use the') }} <a href="{{ route('contact') }}" class="text-blue-700 underline">{{ __('contact form') }}</a>.</p></section>
        <p class="border-t pt-4 text-sm text-slate-500">{{ __('This initial policy should be reviewed and completed for the operator\'s jurisdiction and actual deployment practices before production launch.') }}</p>
    </div>
</article>
@endsection
