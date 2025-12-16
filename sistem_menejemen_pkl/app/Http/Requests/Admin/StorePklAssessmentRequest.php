<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StorePklAssessmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'assessor_name' => ['required', 'string', 'max:255'],
            'assessor_role' => ['nullable', 'string', 'max:100'],
            'score' => ['required', 'integer', 'between:0,100'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'assessed_at' => ['nullable', 'date'],
        ];
    }
}

