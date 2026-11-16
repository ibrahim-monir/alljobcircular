@extends('layouts.app')
@section('content')
<div class="container mx-auto px-4 py-16 max-w-md"><form method="POST" action="{{ route('login.submit') }}" class="bg-white border rounded-2xl p-7">@csrf<h1 class="text-2xl font-black">{{ __('Login') }}</h1>
<label class="block mt-5 text-sm font-semibold">{{ __('Email') }}<input type="email" name="email" value="{{ old('email') }}" required class="w-full border rounded-lg p-3 mt-1"></label>
<label class="block mt-4 text-sm font-semibold">{{ __('Password') }}<input type="password" name="password" required class="w-full border rounded-lg p-3 mt-1"></label>
<a href="{{ route('password.request') }}" class="mt-2 inline-block text-sm text-blue-700">{{ __('Forgot password?') }}</a>
<label class="flex gap-2 items-center mt-4 text-sm"><input type="checkbox" name="remember"> {{ __('Remember me') }}</label>
@if($errors->any())<p class="text-red-600 text-sm mt-3">{{ $errors->first() }}</p>@endif
<button class="w-full bg-blue-700 text-white rounded-lg p-3 mt-5 font-bold">{{ __('Login') }}</button><p class="mt-4 text-sm">{{ __('No account?') }} <a class="text-blue-700" href="{{ route('register') }}">{{ __('Register') }}</a></p></form></div>
@endsection
