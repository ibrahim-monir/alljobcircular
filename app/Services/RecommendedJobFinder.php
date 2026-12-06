<?php

namespace App\Services;

use App\Models\Job;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class RecommendedJobFinder
{
    public function for(User $candidate, int $limit = 6): Collection
    {
        $terms = collect([$candidate->headline, $candidate->skills, $candidate->education])
            ->filter()
            ->flatMap(fn ($value) => preg_split('/[^\pL\pN+#.-]+/u', $value))
            ->map(fn ($term) => trim($term, '.- '))
            ->filter(fn ($term) => mb_strlen($term) >= 3)
            ->unique(fn ($term) => mb_strtolower($term))
            ->take(8)
            ->values();

        $query = $this->availableTo($candidate);
        if ($terms->isNotEmpty() || filled($candidate->location)) {
            $query->where(function (Builder $query) use ($terms, $candidate) {
                foreach ($terms as $term) {
                    $like = '%'.$term.'%';
                    $query->orWhere(fn (Builder $query) => $query
                        ->where('title', 'like', $like)
                        ->orWhere('category', 'like', $like)
                        ->orWhere('subcategory', 'like', $like)
                        ->orWhere('requirements', 'like', $like)
                        ->orWhere('description', 'like', $like));
                }

                if (filled($candidate->location)) {
                    $location = '%'.$candidate->location.'%';
                    $query->orWhere(fn (Builder $query) => $query
                        ->where('location', 'like', $location)
                        ->orWhere('district', 'like', $location)
                        ->orWhere('upazila', 'like', $location));
                }
            });
        }

        $recommended = $query
            ->with(['company:id,type,logo_path,updated_at', 'employer:id,role,company_logo_path', 'latestUpdate'])
            ->orderByDesc('featured')
            ->latest()
            ->take($limit)
            ->get();

        if ($recommended->count() < $limit) {
            $fallback = $this->availableTo($candidate)
                ->whereNotIn('id', $recommended->modelKeys())
                ->with(['company:id,type,logo_path,updated_at', 'employer:id,role,company_logo_path', 'latestUpdate'])
                ->orderByDesc('featured')
                ->latest()
                ->take($limit - $recommended->count())
                ->get();

            $recommended = $recommended->concat($fallback);
        }

        return $recommended;
    }

    private function availableTo(User $candidate): Builder
    {
        return Job::published()
            ->whereDoesntHave('applications', fn (Builder $query) => $query->where('job_seeker_id', $candidate->id))
            ->whereDoesntHave('savedBy', fn (Builder $query) => $query->where('users.id', $candidate->id));
    }
}
