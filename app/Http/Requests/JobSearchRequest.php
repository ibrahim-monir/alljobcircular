<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class JobSearchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'q' => 'nullable|string|max:120',
            'company' => 'nullable|string|max:160',
            'location' => 'nullable|string|max:160',
            'category' => 'nullable|string|max:100',
            'subcategory' => 'nullable|string|max:100',
            'type' => 'nullable|in:Full-time,Part-time,Contract,Internship,Remote',
            'sector' => 'nullable|in:government,private',
            'min_salary' => 'nullable|numeric|min:0',
            'max_salary' => 'nullable|numeric|min:0',
            'experience' => 'nullable|string|max:120',
            'education' => 'nullable|string|max:120',
            'posted_within' => 'nullable|integer|in:1,7,30,90',
            'deadline_within' => 'nullable|integer|in:1,7,30',
            'deadline_from' => 'nullable|date',
            'deadline_to' => 'nullable|date',
            'sort' => 'nullable|in:featured,latest,updated,oldest,deadline',
        ];

        if ($this->filled('min_salary')) {
            $rules['max_salary'] .= '|gte:min_salary';
        }

        if ($this->filled('deadline_from')) {
            $rules['deadline_to'] .= '|after_or_equal:deadline_from';
        }

        return $rules;
    }
}
