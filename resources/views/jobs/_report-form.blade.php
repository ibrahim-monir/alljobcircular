@auth
    @if(auth()->user()->role === 'job_seeker')
        <section class="container mx-auto max-w-4xl px-4 pb-8">
            <div class="rounded-2xl border border-amber-200 bg-amber-50 p-5">
                @if($hasReported)
                    <p class="text-sm font-semibold text-amber-900">{{ __('Thank you for helping keep job listings safe. Your report is under review.') }}</p>
                @else
                    <h2 class="font-bold text-amber-950">{{ __('Report a suspicious job') }}</h2>
                    <p class="mt-1 text-sm text-amber-900">{{ __('Tell our review team if this listing appears fake, misleading, or unsafe.') }}</p>
                    <form method="POST" action="{{ route('jobs.report', $job) }}" class="mt-4 grid gap-3 sm:grid-cols-[minmax(0,1fr)_2fr_auto]">
                        @csrf
                        <label class="text-sm font-semibold text-slate-800">
                            {{ __('Reason') }}
                            <select name="reason" required class="mt-1 w-full rounded-lg border border-slate-300 text-sm">
                                <option value="fake">{{ __('Fake job') }}</option>
                                <option value="scam">{{ __('Scam or payment request') }}</option>
                                <option value="misleading">{{ __('Misleading information') }}</option>
                                <option value="incorrect">{{ __('Incorrect details') }}</option>
                                <option value="other">{{ __('Other concern') }}</option>
                            </select>
                        </label>
                        <label class="text-sm font-semibold text-slate-800">
                            {{ __('Details (optional)') }}
                            <textarea name="details" maxlength="2000" rows="2" class="mt-1 w-full rounded-lg border border-slate-300 text-sm" placeholder="{{ __('Add details that can help us review this listing.') }}">{{ old('details') }}</textarea>
                            @error('details')<span class="mt-1 block font-normal text-red-700">{{ $message }}</span>@enderror
                        </label>
                        <button class="self-end rounded-lg bg-amber-800 px-4 py-2.5 text-sm font-bold text-white hover:bg-amber-900">{{ __('Send report') }}</button>
                        @error('reason')<span class="text-sm text-red-700 sm:col-span-3">{{ $message }}</span>@enderror
                    </form>
                @endif
            </div>
        </section>
    @endif
@endauth
