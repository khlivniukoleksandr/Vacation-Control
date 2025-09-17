<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;

class VacationUsageRequest extends FormRequest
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
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'status' => 'in:requested,confirmed,declined',
            'comment' => 'nullable|string',
        ];
    }

    
public function withValidator($validator)
{
    $validator->after(function ($validator) {
        $user = $this->user();
        $startDate = Carbon::parse($this->input('start_date'));

        if ($user->role !== 'admin' && $startDate->lt(Carbon::now()->addDays(14))) {
            $validator->errors()->add('start_date', 'Vacation requests must be submitted at least 14 days in advance!');
        }
    });
}


}
