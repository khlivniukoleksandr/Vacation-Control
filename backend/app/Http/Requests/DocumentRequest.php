<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DocumentRequest extends FormRequest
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
                'file_name' => 'required|string|max:100',
                'document' => 'required|file|max:20480|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,txt,rtf,jpg,jpeg,png,gif',
                'category' => 'required|in:general,monthly',

            ];
    }
    public function messages(): array{
        return [
            'file_name.required' => 'File name is required',
            'document.required' => 'Document is required',
            'document.max' => 'Max size of document - 20Mb',
            'document.mimes' => 'Allowed file types: pdf,doc,docx,xls,xlsx,ppt,pptx,txt,rtf,jpg,jpeg,png,gif',
        ];
    }
}
