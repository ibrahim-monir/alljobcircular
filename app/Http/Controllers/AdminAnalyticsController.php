<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Job;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class AdminAnalyticsController extends Controller
{
    public function index()
    {
        $start = today()->subDays(13);
        $dailyUsers = $this->dailyCounts('users', $start);
        $dailyJobs = $this->dailyCounts('jobs', $start);
        $dailyApplications = $this->dailyCounts('applications', $start);
        $series = collect(range(13, 0))->map(function (int $offset) use ($dailyUsers, $dailyJobs, $dailyApplications) {
            $date = today()->subDays($offset)->toDateString();

            return [
                'date' => $date,
                'users' => (int) $dailyUsers->get($date, 0),
                'jobs' => (int) $dailyJobs->get($date, 0),
                'applications' => (int) $dailyApplications->get($date, 0),
            ];
        });
        $maxDaily = max(1, (int) $series->max(fn ($row) => max($row['users'], $row['jobs'], $row['applications'])));
        $totals = [
            'users' => User::count(),
            'jobs' => Job::count(),
            'applications' => Application::count(),
        ];

        return view('dashboard.analytics', compact('series', 'totals', 'maxDaily'));
    }

    private function dailyCounts(string $table, $start): Collection
    {
        return DB::table($table)
            ->selectRaw('DATE(created_at) as day, COUNT(*) as total')
            ->where('created_at', '>=', $start)
            ->groupBy('day')
            ->pluck('total', 'day');
    }
}
