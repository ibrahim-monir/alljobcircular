@extends('layouts.app')
@section('content')
<div class="container mx-auto px-4 py-16 max-w-md"><form method="POST" action="{{ route('register.submit') }}" class="bg-white border rounded-2xl p-7">@csrf<h1 class="text-2xl font-black">{{ __('Create Account') }}</h1>
<label class="block mt-5 text-sm font-semibold">{{ __('Full Name') }}<input name="name" value="{{ old('name') }}" required class="w-full border rounded-lg p-3 mt-1"></label>
<label class="block mt-4 text-sm font-semibold">{{ __('Email') }}<input type="email" name="email" value="{{ old('email') }}" required class="w-full border rounded-lg p-3 mt-1"></label>
<label class="block mt-4 text-sm font-semibold">{{ __('Phone') }}<input name="phone" value="{{ old('phone') }}" class="w-full border rounded-lg p-3 mt-1"></label>
<label class="block mt-4 text-sm font-semibold">{{ __('Account Type') }}<select name="role" class="w-full border rounded-lg p-3 mt-1"><option value="job_seeker">{{ __('Job Seeker') }}</option><option value="employer">{{ __('Employer') }}</option></select></label>
<label class="block mt-4 text-sm font-semibold">{{ __('Password') }}<input type="password" name="password" required class="w-full border rounded-lg p-3 mt-1"></label>
<label class="block mt-4 text-sm font-semibold">{{ __('Confirm Password') }}<input type="password" name="password_confirmation" required class="w-full border rounded-lg p-3 mt-1"></label>
@if($errors->any())<div class="text-red-600 text-sm mt-3">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
<button class="w-full bg-blue-700 text-white rounded-lg p-3 mt-5 font-bold">{{ __('Register') }}</button></form></div>
@endsection
