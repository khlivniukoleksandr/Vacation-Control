<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Employee;

class EmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [

            'first_name' => 'required|string|max:20',
            'last_name' => 'required|string|max:40',
            'date_of_birth' => 'date|before:today',
            'place_of_birth' => 'string|max:100',
            'sex' => 'required|in:M,F',
            'hiring_date' => 'required|date',
            'is_permanent' => 'boolean',
            'contract_end_date' => 'nullable|date',
            'hours_per_week' => 'required|integer|min:0|max:168',
            'passport_number' => 'string|max:20',
            'passport_expiration_date' => 'date',
            'bsn' => 'string|max:20',
            'city_id' => 'required|exists:cities,id',
            'postcode' => 'string|max:15',
            'street' => 'string|max:50',
            'iban' => 'string|max:50',
            'bank_account_name' => 'string|max:50',
            'contact_info' => 'nullable|array',
            'contact_info.*.type' => 'required_with:contact_info.*.contact|in:telephone,messenger,email',
            'contact_info.*.contact' => 'required_with:contact_info.*.type|string|max:100',
        ];

        if ($this->isMethod('POST')) {
        $rules['email'] = 'required|email|unique:users,email';
        $rules['password'] = 'required|string|min:8';
        $rules['name'] = 'required|string|max:255';
        $rules['iban'] .= '|unique:employees,iban';
    }


        return $rules;
    }
}
