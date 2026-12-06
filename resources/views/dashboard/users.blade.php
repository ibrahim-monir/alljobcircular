@extends('layouts.dashboard')
@section('title', __('Manage Users').' | Job Khobor')
@section('content')
<div class="container mx-auto px-4 py-10">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div><p class="text-sm font-bold uppercase tracking-wide text-blue-700">{{ __('Administration') }}</p><h1 class="mt-1 text-3xl font-black">{{ __('Manage Users') }}</h1></div>
        <a href="{{ route('dashboard') }}" class="rounded-lg border bg-white px-4 py-3 font-semibold">{{ __('Back to Dashboard') }}</a>
    </div>

    <form class="mt-6 grid gap-3 rounded-2xl border bg-white p-4 sm:grid-cols-2 lg:grid-cols-4">
        <input name="q" value="{{ request('q') }}" placeholder="{{ __('Search name, email or company') }}" class="rounded-lg border p-3">
        <select name="role" class="rounded-lg border p-3">
            <option value="">{{ __('All roles') }}</option>
            @foreach(['admin', 'employer', 'job_seeker'] as $role)
                <option value="{{ $role }}" @selected(request('role') === $role)>{{ __(ucfirst(str_replace('_', ' ', $role))) }}</option>
            @endforeach
        </select>
        <select name="status" class="rounded-lg border p-3">
            <option value="">{{ __('All statuses') }}</option>
            <option value="active" @selected(request('status') === 'active')>{{ __('Active') }}</option>
            <option value="inactive" @selected(request('status') === 'inactive')>{{ __('Inactive') }}</option>
        </select>
        <button class="rounded-lg bg-blue-700 p-3 font-bold text-white">{{ __('Filter Users') }}</button>
    </form>

    <div class="mt-6 overflow-hidden rounded-2xl border bg-white">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-100 text-slate-600"><tr><th class="p-3">{{ __('User') }}</th><th class="p-3">{{ __('Role') }}</th><th class="p-3">{{ __('Joined') }}</th><th class="p-3">{{ __('Status') }}</th><th class="p-3">{{ __('Action') }}</th></tr></thead>
                <tbody>
                    @forelse($users as $user)
                        <tr class="border-t">
                            <td class="p-3">
                                <div class="flex items-center gap-3">
                                    @if($user->profile_photo_path)
                                        <img src="{{ route('profile.photo', $user) }}" alt="" loading="lazy" class="h-10 w-10 shrink-0 rounded-full bg-slate-100 object-cover ring-1 ring-slate-200">
                                    @else
                                        <span aria-hidden="true" class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-blue-100 text-sm font-bold text-blue-700">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($user->name, 0, 1)) }}</span>
                                    @endif
                                    <div class="min-w-0">
                                        <div class="font-semibold">{{ $user->name }}</div>
                                        <div class="text-slate-500">{{ $user->email }}</div>
                                        @if($user->company_name)<div class="text-slate-500">{{ $user->company_name }}</div>@endif
                                    </div>
                                </div>
                            </td>
                            <td class="p-3">{{ __(ucfirst(str_replace('_', ' ', $user->role))) }}</td>
                            <td class="p-3">{{ $user->created_at->translatedFormat('d M Y') }}</td>
                            <td class="p-3"><span class="rounded-full px-3 py-1 {{ $user->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">{{ $user->is_active ? __('Active') : __('Inactive') }}</span></td>
                            <td class="p-3">
                                @if(auth()->user()->is($user))
                                    <span class="text-slate-500">{{ __('Current account') }}</span>
                                @else
                                    <form method="POST" action="{{ route('admin.users.status', $user) }}">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="is_active" value="{{ $user->is_active ? 0 : 1 }}">
                                        <button class="rounded-lg border px-3 py-2 {{ $user->is_active ? 'text-red-700' : 'text-green-700' }}">{{ $user->is_active ? __('Deactivate') : __('Activate') }}</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="p-6 text-center text-slate-500">{{ __('No matching users.') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t p-4">{{ $users->links() }}</div>
    </div>
</div>
@endsection