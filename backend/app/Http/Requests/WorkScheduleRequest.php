<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class WorkScheduleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
    $id = $this->route('calendar');

    if ($this->isMethod('put') || $this->isMethod('patch')) {
        return [
            'employee_id' => 'required|exists:employees,id',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'date' => 'required|date_format:Y-m-d',
            'total_hours' => 'nullable|numeric|min:0|max:24',
        ];
    }

    return [
        'employee_id' => 'required|exists:employees,id',
        'start_time' => 'required|date_format:H:i',
        'end_time' => 'required|date_format:H:i|after:start_time',
        'date' => 'required|date_format:Y-m-d',
        'total_hours' => 'nullable|numeric|min:0|max:24',
    ];
    }
}
