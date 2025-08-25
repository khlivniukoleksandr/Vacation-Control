<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AccrualVacationRequest extends FormRequest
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
        return [
            'vacation_hours' => [
                'required',
                'numeric',
                'min:0',
                'regex:/^\d+(\.\d{1,15})?$/'
            ],

            'added_at' => 'nullable|date',
            'comment' => 'string|nullable',
        ];
    }
}
