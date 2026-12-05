@extends('layouts.dashboard')
@section('title', __('Manage Advertisements').' | Job Khobor')
@section('content')
<div class="container mx-auto px-4 py-10">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div><p class="text-sm font-bold uppercase tracking-wide text-blue-700">{{ __('Administration') }}</p><h1 class="mt-1 text-3xl font-black">{{ __('Advertisements') }}</h1></div>
        <div class="flex gap-2"><a href="{{ route('dashboard') }}" class="rounded-lg border bg-white px-4 py-3 font-semibold">{{ __('Dashboard') }}</a><a href="{{ route('admin.advertisements.create') }}" class="rounded-lg bg-blue-700 px-4 py-3 font-semibold text-white">{{ __('New Advertisement') }}</a></div>
    </div>
    <div class="mt-6 overflow-x-auto rounded-2xl border bg-white">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-100 text-slate-600"><tr><th class="p-3">{{ __('Banner') }}</th><th class="p-3">{{ __('Placement') }}</th><th class="p-3">{{ __('Schedule') }}</th><th class="p-3">{{ __('Enabled') }}</th><th class="p-3">{{ __('Actions') }}</th></tr></thead>
            <tbody>
                @forelse($advertisements as $advertisement)
                    <tr class="border-t"><td class="p-3"><img src="{{ route('advertisements.image', $advertisement) }}" alt="" class="h-14 w-28 rounded border object-contain"><p class="mt-1 font-semibold">{{ $advertisement->title }}</p></td><td class="p-3">{{ __( \App\Models\Advertisement::PLACEMENTS[$advertisement->placement] ?? $advertisement->placement) }}</td><td class="p-3">{{ $advertisement->starts_at?->translatedFormat('d M Y H:i') ?? __('Any start') }}<br>{{ $advertisement->ends_at?->translatedFormat('d M Y H:i') ?? __('No end') }}</td><td class="p-3">{{ $advertisement->is_active ? __('Yes') : __('No') }}</td><td class="p-3"><div class="flex gap-3"><a href="{{ route('admin.advertisements.edit', $advertisement) }}" class="font-semibold text-blue-700">{{ __('Edit') }}</a><form method="POST" action="{{ route('admin.advertisements.destroy', $advertisement) }}" onsubmit="return confirm(@js(__('Delete this advertisement?')))">@csrf @method('DELETE')<button class="font-semibold text-red-700">{{ __('Delete') }}</button></form></div></td></tr>
                @empty
                    <tr><td colspan="5" class="p-6 text-center text-slate-500">{{ __('No advertisements have been added.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-4">{{ $advertisements->links() }}</div>
    </div>
</div>
@endsection