<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePklApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'company_id' => ['required', 'exists:companies,id'],
            'mentor_id' => ['required', 'exists:mentors,id'],
            'academic_year_id' => ['required', 'exists:academic_years,id'],
            'period_start' => ['required', 'date'],
            'period_end' => ['required', 'date', 'after_or_equal:period_start'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}

