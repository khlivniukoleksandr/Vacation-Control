<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EmployeeRequest extends FormRequest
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
    $employeeId = $this->route('employee');

    return [
        'user_id' => 'nullable|exists:users,id',
        'first_name' => 'string|required|max:20',
        'last_name'=> 'string|required|max:40',
        'date_of_birth' => 'date|before:today',
        'place_of_birth' => 'string|max:100',
        'sex' => 'required|in:M,F',
        'hiring_date' => 'required|date',
        'is_permanent' => 'boolean',
        'contract_end_date' => 'nullable|date',
        'hours_per_week' => 'required|integer|min:0|max:168',
        'passport_number' => 'string|max:20|unique:employees,passport_number,' . $employeeId,
        'passport_expiration_date' => 'date',
        'bsn' => 'string|max:20|unique:employees,bsn,' . $employeeId,
        'city_id' => 'required|exists:cities,id',
        'postcode' => 'string|max:15',
        'street' => 'string|max:50',
        'iban' => 'string|max:50|unique:employees,iban,' . $employeeId,
        'name' => 'string|max:50',
        'contact_info' => 'nullable|array',
        'contact_info.*.type' => 'required_with:contact_info.*.contact|in:telephone,messenger,email',
        'contact_info.*.contact' => 'required_with:contact_info.*.type|string|max:100',
    ];
}
}
