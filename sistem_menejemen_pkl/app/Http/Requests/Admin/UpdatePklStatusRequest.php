<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePklStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', 'in:submitted,reviewed,approved,rejected,ongoing,completed'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}

