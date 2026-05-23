<?php

namespace App\Http\Requests\Admin\Customers;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class CustomerImportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'file' => [
                'required',
                'file',
                'max:5120',
            ],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $file = $this->file('file');
            if (! $file || ! $file->isValid()) {
                return;
            }
            $ext = strtolower($file->getClientOriginalExtension());
            if (! in_array($ext, ['csv', 'txt'], true)) {
                $validator->errors()->add('file', 'The file must be a .csv or .txt file.');
            }
        });
    }

    public function messages(): array
    {
        return [
            'file.required' => 'Please choose a CSV file to import.',
            'file.max' => 'The file may not be greater than 5 MB.',
        ];
    }
}
