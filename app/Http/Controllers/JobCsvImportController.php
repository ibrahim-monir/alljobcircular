<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Job;
use App\Models\JobCategory;
use App\Models\Location;
use App\Services\JobDuplicateDetector;
use App\Services\JobPublisher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class JobCsvImportController extends Controller
{
    private const HEADERS = [
        'title', 'category', 'subcategory', 'job_type', 'location', 'district', 'upazila',
        'deadline', 'description', 'requirements', 'salary', 'salary_min', 'salary_max',
        'vacancies', 'education', 'experience',
    ];

    public function create(Request $request)
    {
        $companies = Company::selectableFor($request->user())->orderBy('name')->get(['id', 'name']);

        return view('jobs.import', compact('companies'));
    }

    public function template(): StreamedResponse
    {
        return response()->streamDownload(function () {
            $output = fopen('php://output', 'w');
            fputcsv($output, self::HEADERS);
            fputcsv($output, [
                'Customer Support Officer', 'Private', '', 'Full-time', 'Dhaka', 'Dhaka', 'Savar',
                now()->addMonth()->toDateString(),
                'Describe the role and main duties for the position here.',
                'Previous customer service experience is preferred.',
                'Negotiable', '', '', '2', 'Bachelor degree', '1 year preferred',
            ]);
            fclose($output);
        }, 'job-import-template.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function store(Request $request, JobPublisher $publisher, JobDuplicateDetector $duplicateDetector)
    {
        $validated = $request->validate([
            'company_id' => ['required', 'integer'],
            'file' => ['required', 'file', 'mimes:csv,txt', 'max:5120'],
        ]);
        $company = Company::selectableFor($request->user())->find($validated['company_id']);
        if (! $company) {
            return back()->withErrors(['company_id' => __('Please select one of your verified companies.')]);
        }

        $handle = fopen($request->file('file')->getRealPath(), 'r');
        if ($handle === false) {
            return back()->withErrors(['file' => __('The uploaded CSV file could not be read.')]);
        }

        $headers = fgetcsv($handle, null, ',', '"', '\\');
        if (! is_array($headers)) {
            fclose($handle);

            return back()->withErrors(['file' => __('The CSV file is empty or invalid.')]);
        }
        $headers[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $headers[0]);
        $headers = array_map(fn ($header) => strtolower(trim((string) $header)), $headers);
        $missing = array_values(array_diff(['title', 'category', 'job_type', 'location', 'deadline', 'description'], $headers));
        if ($missing) {
            fclose($handle);

            return back()->withErrors(['file' => __('Required CSV columns are missing: :columns', ['columns' => implode(', ', $missing)])]);
        }

        $imported = 0;
        $errors = [];
        $rowNumber = 1;
        $employerId = $company->user_id ?: $request->user()->id;
        $status = $request->user()->role === 'admin' ? 'published' : 'pending';

        while (($values = fgetcsv($handle, null, ',', '"', '\\')) !== false) {
            $rowNumber++;
            if (count(array_filter($values, fn ($value) => trim((string) $value) !== '')) === 0) {
                continue;
            }
            if ($rowNumber > 101) {
                $errors[] = __('Only 100 job rows can be imported at a time.');
                break;
            }

            $values = array_slice(array_pad($values, count($headers), null), 0, count($headers));
            $row = array_combine($headers, $values);
            if (! is_array($row)) {
                $errors[] = __('Row :row could not be read.', ['row' => $rowNumber]);

                continue;
            }
            $row = array_map(fn ($value) => is_string($value) ? trim($value) : $value, $row);

            $categoryId = JobCategory::whereNull('parent_id')->where('name', $row['category'] ?? null)->value('id');
            $locationId = Location::whereNull('parent_id')
                ->whereIn('level', ['division', 'other'])
                ->where('name', $row['location'] ?? null)
                ->value('id');
            $districtId = $locationId && filled($row['district'] ?? null)
                ? Location::where('parent_id', $locationId)->where('level', 'district')->where('name', $row['district'])->value('id')
                : null;

            $rules = [
                'title' => ['required', 'string', 'max:180'],
                'category' => ['required', 'string', Rule::exists('job_categories', 'name')->where(fn ($query) => $query->whereNull('parent_id'))],
                'subcategory' => ['nullable', 'string', 'max:100', Rule::exists('job_categories', 'name')->where(fn ($query) => $query->where('parent_id', $categoryId ?? 0))],
                'job_type' => ['required', 'in:Full-time,Part-time,Contract,Internship,Remote'],
                'location' => ['required', 'string', Rule::exists('locations', 'name')->where(fn ($query) => $query->whereNull('parent_id')->whereIn('level', ['division', 'other']))],
                'district' => ['nullable', 'string', 'max:160', Rule::exists('locations', 'name')->where(fn ($query) => $query->where('parent_id', $locationId ?? 0)->where('level', 'district'))],
                'upazila' => ['nullable', 'string', 'max:160', Rule::exists('locations', 'name')->where(fn ($query) => $query->where('parent_id', $districtId ?? 0)->where('level', 'upazila'))],
                'deadline' => ['required', 'date', 'after_or_equal:today'],
                'description' => ['required', 'string', 'min:30', 'max:50000'],
                'requirements' => ['nullable', 'string', 'max:30000'],
                'salary' => ['nullable', 'string', 'max:100'],
                'salary_min' => ['nullable', 'numeric', 'min:0'],
                'salary_max' => ['nullable', 'numeric', 'min:0'],
                'vacancies' => ['nullable', 'integer', 'min:1', 'max:100000'],
                'education' => ['nullable', 'string', 'max:500'],
                'experience' => ['nullable', 'string', 'max:500'],
            ];
            $validator = Validator::make($row, $rules);
            if ($validator->fails()) {
                $errors[] = __('Row :row: :errors', ['row' => $rowNumber, 'errors' => $validator->errors()->first()]);

                continue;
            }
            if (isset($row['salary_min'], $row['salary_max']) && (float) $row['salary_max'] < (float) $row['salary_min']) {
                $errors[] = __('Row :row: maximum salary must be at least minimum salary.', ['row' => $rowNumber]);

                continue;
            }

            $data = array_intersect_key($row, array_flip(self::HEADERS));
            $data['company_id'] = $company->id;
            $data['company_name'] = $company->name;
            $data['employer_id'] = $employerId;
            $data['status'] = $status;
            $duplicate = $duplicateDetector->find(
                (int) $employerId,
                $data['title'],
                collect([$data['location'], $data['district'] ?? null, $data['upazila'] ?? null])->filter()->implode(', ')
            );
            $data['possible_duplicate'] = (bool) $duplicate;
            $data['duplicate_of_job_id'] = $duplicate?->id;

            $job = Job::create($data);
            $publisher->notifyIfReady($job);
            $imported++;
        }
        fclose($handle);

        if ($imported === 0) {
            return back()
                ->withErrors(['file' => __('No valid jobs were imported.')])
                ->with('import_errors', $errors);
        }

        return redirect()->route('jobs.import.create')
            ->with('success', __(':count job(s) imported. Employer-submitted jobs are pending admin approval.', ['count' => $imported]))
            ->with('import_errors', $errors);
    }
}
