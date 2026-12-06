@extends('layouts.dashboard')
@section('title', __('Profile Settings').' | Job Khobor')
@section('content')
<div class="container mx-auto max-w-3xl px-4 py-10">
    <p class="text-sm font-bold uppercase tracking-wide text-blue-700">{{ __('Account settings') }}</p>
    <h1 class="mt-1 text-3xl font-black">{{ __('Edit Profile') }}</h1>

    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="mt-6 space-y-6">
        @csrf @method('PUT')
        <section class="grid gap-4 rounded-2xl border bg-white p-6 sm:grid-cols-2">
            <h2 class="text-xl font-bold sm:col-span-2">{{ __('Personal Information') }}</h2>
            <label class="text-sm font-semibold">{{ __('Full name') }}
                <input name="name" value="{{ old('name', $user->name) }}" required maxlength="120" class="mt-1 w-full rounded-lg border p-3">
                @error('name')<span class="mt-1 block font-normal text-red-600">{{ $message }}</span>@enderror
            </label>
            <label class="text-sm font-semibold">{{ __('Email') }}
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="mt-1 w-full rounded-lg border p-3">
                @error('email')<span class="mt-1 block font-normal text-red-600">{{ $message }}</span>@enderror
            </label>
            <label class="text-sm font-semibold sm:col-span-2">{{ __('Phone') }}
                <input name="phone" value="{{ old('phone', $user->phone) }}" maxlength="30" class="mt-1 w-full rounded-lg border p-3">
                @error('phone')<span class="mt-1 block font-normal text-red-600">{{ $message }}</span>@enderror
            </label>
        </section>

        @if($user->role === 'employer')
            <section class="grid gap-4 rounded-2xl border bg-white p-6 sm:grid-cols-2">
                <h2 class="text-xl font-bold sm:col-span-2">{{ __('Company Profile') }}</h2>
                @if($user->company_logo_path)
                    <img src="{{ route('companies.logo', $user) }}" alt="{{ $user->company_name }} {{ __('logo') }}" class="h-20 w-20 rounded-lg border object-contain p-1 sm:col-span-2">
                @endif
                <label class="text-sm font-semibold">{{ __('Company name') }}
                    <input name="company_name" value="{{ old('company_name', $user->company_name) }}" maxlength="160" class="mt-1 w-full rounded-lg border p-3">
                    @error('company_name')<span class="mt-1 block font-normal text-red-600">{{ $message }}</span>@enderror
                </label>
                <label class="text-sm font-semibold">{{ __('Company website') }}
                    <input type="url" name="company_website" value="{{ old('company_website', $user->company_website) }}" placeholder="https://" class="mt-1 w-full rounded-lg border p-3">
                    @error('company_website')<span class="mt-1 block font-normal text-red-600">{{ $message }}</span>@enderror
                </label>
                <label class="text-sm font-semibold sm:col-span-2">{{ __('Company logo (JPG, PNG or WebP; max 2 MB)') }}
                    <input type="file" name="company_logo" accept="image/jpeg,image/png,image/webp" class="mt-1 w-full rounded-lg border p-3">
                    @error('company_logo')<span class="mt-1 block font-normal text-red-600">{{ $message }}</span>@enderror
                </label>
                <label class="text-sm font-semibold sm:col-span-2">{{ __('About the company') }}
                    <textarea name="company_description" rows="5" class="mt-1 w-full rounded-lg border p-3">{{ old('company_description', $user->company_description) }}</textarea>
                    @error('company_description')<span class="mt-1 block font-normal text-red-600">{{ $message }}</span>@enderror
                </label>
            </section>
        @elseif($user->role === 'job_seeker')
            <section class="grid gap-4 rounded-2xl border bg-white p-6">
                <h2 class="text-xl font-bold">{{ __('Candidate Profile') }}</h2>
                @if($user->profile_photo_path)
                    <img src="{{ route('profile.photo', $user) }}" alt="{{ __('Profile photo') }}" class="h-24 w-24 rounded-full border object-cover">
                @endif
                <label class="text-sm font-semibold">{{ __('Profile photo (JPG, PNG or WebP; max 2 MB)') }}
                    <input type="file" name="profile_photo" accept="image/jpeg,image/png,image/webp" class="mt-1 w-full rounded-lg border p-3">
                    @error('profile_photo')<span class="mt-1 block font-normal text-red-600">{{ $message }}</span>@enderror
                </label>
                <div class="grid gap-4 sm:grid-cols-2">
                <label class="text-sm font-semibold sm:col-span-2">{{ __('Professional headline') }}
                    <input name="headline" value="{{ old('headline', $user->headline) }}" maxlength="160" placeholder="{{ __('e.g. Laravel developer with 3 years of experience') }}" class="mt-1 w-full rounded-lg border p-3 font-normal">
                    @error('headline')<span class="mt-1 block font-normal text-red-600">{{ $message }}</span>@enderror
                </label>
                <label class="text-sm font-semibold">{{ __('Location') }}
                    <input name="location" list="profileLocations" value="{{ old('location', $user->location) }}" maxlength="120" placeholder="{{ __('e.g. Dhaka') }}" class="mt-1 w-full rounded-lg border p-3 font-normal">
                    <datalist id="profileLocations">@foreach(\App\Models\Location::orderBy('name')->pluck('name') as $loc)<option value="{{ $loc }}">@endforeach</datalist>
                    @error('location')<span class="mt-1 block font-normal text-red-600">{{ $message }}</span>@enderror
                </label>
                <label class="text-sm font-semibold">{{ __('Total experience (years)') }}
                    <input type="number" name="experience_years" min="0" max="60" value="{{ old('experience_years', $user->experience_years) }}" class="mt-1 w-full rounded-lg border p-3 font-normal">
                    @error('experience_years')<span class="mt-1 block font-normal text-red-600">{{ $message }}</span>@enderror
                </label>
                <label class="text-sm font-semibold sm:col-span-2">{{ __('Availability') }}
                    <select name="availability" class="mt-1 w-full rounded-lg border p-3 font-normal">
                        <option value="">{{ __('Not specified') }}</option>
                        @foreach(\App\Models\User::AVAILABILITY as $value)
                            <option value="{{ $value }}" @selected(old('availability', $user->availability) === $value)>{{ \App\Models\User::availabilityLabel($value) }}</option>
                        @endforeach
                    </select>
                    @error('availability')<span class="mt-1 block font-normal text-red-600">{{ $message }}</span>@enderror
                </label>
            </div>
            <label class="text-sm font-semibold">{{ __('Education') }}
                    <textarea name="education" rows="4" class="mt-1 w-full rounded-lg border p-3" placeholder="{{ __('Degree, institution, year') }}">{{ old('education', $user->education) }}</textarea>
                    @error('education')<span class="mt-1 block font-normal text-red-600">{{ $message }}</span>@enderror
                </label>
                <label class="text-sm font-semibold">{{ __('Work experience') }}
                    <textarea name="work_experience" rows="5" class="mt-1 w-full rounded-lg border p-3" placeholder="{{ __('Role, company, duration and key responsibilities') }}">{{ old('work_experience', $user->work_experience) }}</textarea>
                    @error('work_experience')<span class="mt-1 block font-normal text-red-600">{{ $message }}</span>@enderror
                </label>
                <label class="text-sm font-semibold">{{ __('Skills') }}
                    <textarea name="skills" rows="3" class="mt-1 w-full rounded-lg border p-3" placeholder="{{ __('Separate skills with commas') }}">{{ old('skills', $user->skills) }}</textarea>
                    @error('skills')<span class="mt-1 block font-normal text-red-600">{{ $message }}</span>@enderror
                </label>
                <label class="flex items-start gap-3 rounded-xl border border-blue-100 bg-blue-50 p-4 text-sm sm:col-span-2">
                    <input type="checkbox" name="is_profile_visible_to_employers" value="1" @checked(old('is_profile_visible_to_employers', $user->is_profile_visible_to_employers)) class="mt-1 rounded border-slate-300 text-blue-700 focus:ring-blue-500">
                    <span>
                        <span class="block font-semibold text-slate-900">{{ __('Show my profile to employers') }}</span>
                        <span class="mt-1 block font-normal leading-6 text-slate-600">{{ __('Your professional profile is visible to verified employers. Your email and phone are shared with an employer only after you accept their invitation and while this setting is on. Your CV stays private.') }}</span>
                    </span>
                </label>
                <label class="flex items-start gap-3 rounded-xl border border-amber-100 bg-amber-50 p-4 text-sm sm:col-span-2">
                    <input type="checkbox" name="is_profile_public" value="1" @checked(old('is_profile_public', $user->is_profile_public)) class="mt-1 rounded border-slate-300 text-blue-700 focus:ring-blue-500">
                    <span>
                        <span class="block font-semibold text-slate-900">{{ __('Make my professional profile public') }}</span>
                        <span class="mt-1 block font-normal leading-6 text-slate-600">{{ __('Anyone can see your name, skills, education, and experience in the public candidate directory. Your email, phone, and CV are never public. Employers may invite you; to share contact details after accepting, also enable employer visibility.') }}</span>
                    </span>
                </label>
            </section>
        @endif

        <div class="flex justify-end">
            <button class="rounded-lg bg-blue-700 px-6 py-3 font-bold text-white">{{ __('Save Profile') }}</button>
        </div>
    </form>
    @if($user->role === 'job_seeker')
        <div class="mt-4 flex flex-wrap justify-end gap-2">
            <a href="{{ route('cv.preview') }}" class="rounded-lg border border-blue-200 px-5 py-3 font-bold text-blue-700">{{ __('Preview My CV') }}</a>
            <a href="{{ route('cv.generated-download') }}" class="rounded-lg bg-slate-900 px-5 py-3 font-bold text-white">{{ __('Download CV as PDF') }}</a>
        </div>
    @endif
</div>
@endsection