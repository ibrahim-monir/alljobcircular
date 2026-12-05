@php
    $inviteJobs = auth()->check()
        ? \App\Models\Job::where('employer_id', auth()->id())->whereIn('status', ['published', 'pending'])->latest()->limit(50)->get(['id', 'title'])
        : collect();
    $inviteField = 'mt-1 w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm font-normal outline-none focus:border-indigo-300 focus:ring-4 focus:ring-indigo-100';
@endphp
<fieldset class="mt-4 rounded-xl border border-slate-200 bg-slate-50/70 p-4">
    <legend class="px-1 text-sm font-bold text-slate-800">{{ __('Interview details') }} <span class="font-normal text-slate-500">({{ __('optional') }})</span></legend>
    <p class="text-xs leading-5 text-slate-500">{{ __('Fill these in to invite the candidate to an interview. Leave them empty to send a general hiring invitation.') }}</p>
    @if($inviteJobs->isNotEmpty())
        <label class="mt-3 block text-sm font-medium text-slate-700">{{ __('For which job?') }}
            <select name="job_id" class="{{ $inviteField }}">
                <option value="">{{ __('Not for a specific job') }}</option>
                @foreach($inviteJobs as $inviteJob)
                    <option value="{{ $inviteJob->id }}" @selected((string) old('job_id') === (string) $inviteJob->id)>{{ $inviteJob->title }}</option>
                @endforeach
            </select>
        </label>
    @endif
    <div class="mt-3 grid gap-3 sm:grid-cols-2">
        <label class="block text-sm font-medium text-slate-700">{{ __('Interview type') }}
            <select name="interview_type" class="{{ $inviteField }}">
                <option value="">{{ __('Select') }}</option>
                <option value="online" @selected(old('interview_type') === 'online')>{{ __('Online') }}</option>
                <option value="in_person" @selected(old('interview_type') === 'in_person')>{{ __('In person') }}</option>
                <option value="phone" @selected(old('interview_type') === 'phone')>{{ __('Phone call') }}</option>
            </select>
        </label>
        <label class="block text-sm font-medium text-slate-700">{{ __('Date & time') }}
            <input type="datetime-local" name="interview_at" value="{{ old('interview_at') }}" min="{{ now()->format('Y-m-d\TH:i') }}" class="{{ $inviteField }}">
        </label>
    </div>
    <label class="mt-3 block text-sm font-medium text-slate-700">{{ __('Address or meeting link') }}
        <input type="text" name="interview_location" maxlength="500" value="{{ old('interview_location') }}" placeholder="{{ __('e.g. office address, or a Google Meet / Zoom link') }}" class="{{ $inviteField }}">
    </label>
</fieldset>
