<?php

namespace App\Http\Controllers;

use App\Models\JobAlert;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class JobAlertController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'keywords' => 'nullable|string|max:120',
            'category' => 'nullable|string|max:100',
            'location' => 'nullable|string|max:160',
        ]);
        $criteria = collect(['keywords', 'category', 'location'])
            ->mapWithKeys(fn ($field) => [$field => filled($data[$field] ?? null) ? trim($data[$field]) : null])
            ->all();

        if (! collect($criteria)->filter()->isNotEmpty()) {
            throw ValidationException::withMessages([
                'search' => __('Add a keyword, category, or location before saving this search.'),
            ]);
        }

        $normalized = array_map(fn ($value) => Str::lower((string) $value), $criteria);
        $criteriaHash = hash('sha256', json_encode($normalized, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR));
        $alert = $request->user()->jobAlerts()->firstOrCreate(
            ['criteria_hash' => $criteriaHash],
            $criteria
        );

        return back()->with(
            'success',
            $alert->wasRecentlyCreated
                ? __('Job alert saved.')
                : __('This search is already saved as an alert.')
        );
    }

    public function destroy(Request $request, JobAlert $jobAlert)
    {
        abort_unless((int) $jobAlert->user_id === (int) $request->user()->id, 404);
        $jobAlert->delete();

        return back()->with('success', __('Job alert deleted.'));
    }

    public function unsubscribe(Request $request, JobAlert $jobAlert)
    {
        if ($request->isMethod('get')) {
            return view('job-alerts.unsubscribe', compact('jobAlert'));
        }

        $jobAlert->delete();

        return redirect()->route('job-alerts.unsubscribed');
    }
}
