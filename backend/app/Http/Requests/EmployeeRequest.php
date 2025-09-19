<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // rules для свтоерння
        if ($this->isMethod('POST')) {
            return [
                'first_name' => 'required|string|max:20',
                'last_name' => 'required|string|max:40',
                'date_of_birth' => 'nullable|date|before:today',
                'place_of_birth' => 'nullable|string|max:100',
                'sex' => 'required|in:M,F',
                'hiring_date' => 'required|date',
                'is_permanent' => 'nullable|boolean',
                'contract_end_date' => 'nullable|date|required_if:is_permanent,false',
                'hours_per_week' => 'required|integer|min:0|max:168',
                'passport_number' => 'nullable|string|max:20|unique:employees,passport_number',
                'passport_expiration_date' => 'nullable|date',
                'bsn' => 'nullable|string|max:20|unique:employees,bsn',
                'city_id' => 'nullable|exists:cities,id',
                'postcode' => 'nullable|string|max:15',
                'street' => 'nullable|string|max:50',
                'iban' => 'nullable|string|max:50|unique:employees,iban',
                'bank_account_name' => 'nullable|string|max:50',
                'email' => 'required|email|unique:users,email',
                'password' => 'required|string|min:8',
                'contact_info' => 'nullable|array',
                'contact_info.*.type' => 'required_with:contact_info.*.contact|in:telephone,messenger,email',
                'contact_info.*.contact' => 'required_with:contact_info.*.type|string|max:100',
            ];
        }

        // Правила для оновлення Put і Patch
        $employeeId = $this->route('employee');

        return [
            'first_name' => 'sometimes|string|max:20',
            'last_name' => 'sometimes|string|max:40',
            'date_of_birth' => 'sometimes|nullable|date|before:today',
            'place_of_birth' => 'sometimes|nullable|string|max:100',
            'sex' => 'sometimes|in:M,F',
            'hiring_date' => 'sometimes|date',
            'is_permanent' => 'sometimes|nullable|boolean',
            'contract_end_date' => 'sometimes|nullable|date|required_if:is_permanent,0',
            'hours_per_week' => 'sometimes|integer|min:0|max:168',
            'passport_number' => 'sometimes|nullable|string|max:20|unique:employees,passport_number,' . $employeeId,
            'passport_expiration_date' => 'sometimes|nullable|date',
            'bsn' => 'sometimes|nullable|string|max:20|unique:employees,bsn,' . $employeeId,
            'city_id' => 'sometimes|nullable|exists:cities,id',
            'postcode' => 'sometimes|nullable|string|max:15',
            'street' => 'sometimes|nullable|string|max:50',
            'iban' => 'sometimes|nullable|string|max:50|unique:employees,iban,' . $employeeId,
            'bank_account_name' => 'sometimes|nullable|string|max:50',
            'contact_info' => 'nullable|array',
            'contact_info.*.type' => 'required_with:contact_info.*.contact|in:telephone,messenger,email',
            'contact_info.*.contact' => 'required_with:contact_info.*.type|string|max:100',
        ];
    }
    public function messages(): array
{
    return [
        'contract_end_date.required_if' => 'This is a required field.',
    ];
}
}