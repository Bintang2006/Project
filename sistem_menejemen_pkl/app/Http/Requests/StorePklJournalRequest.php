<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePklJournalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'log_date' => ['required', 'date'],
            'activity' => ['required', 'string', 'max:2000'],
        ];
    }
}

