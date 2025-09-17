<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class WorkScheduleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
{
    // Оновлення PUT/PATCH
    if ($this->isMethod('put') || $this->isMethod('patch')) {
        return [
            'employee_id' => ['sometimes', 'exists:employees,id'],
            'start_time' => ['sometimes', 'nullable', 'date_format:H:i'],
            'end_time' => ['sometimes', 'nullable', 'date_format:H:i'],
            'date' => ['sometimes', 'date_format:Y-m-d'],
        ];
    }

    // Створення новго запису (POST)
    return [
        'employee_id' => ['required', 'exists:employees,id'],
        'start_time' => ['required', 'date_format:H:i'],
        'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
        'date' => ['required', 'date_format:Y-m-d'],
    ];
}
}
