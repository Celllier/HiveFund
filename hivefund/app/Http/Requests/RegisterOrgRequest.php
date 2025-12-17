<?php

namespace App\Http\Requests;

use App\Http\Requests\BaseRegisterRequest;

class RegisterOrgRequest extends BaseRegisterRequest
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
        $baseRules = parent::rules();
        $orgRules = [
            'registration_number' => [
                            'required',
                            'unique:organization',
                            'regex:/^(\d{2}-?\d{7}|\d{3}-?\d{3}-?\d{3}|\d{9})$/u'],
            'contact_email' => 'required|email|max:250|unique:organization',
            'address' => 'nullable|string|max:80',
            'established_year' => 'required|numeric|min:1800|max:2026'
        ];
        
        return array_merge($baseRules, $orgRules);
    }

    public function messages(): array
    {
        $baseMessages = parent::messages();
        $orgMessages = [
            'established_year.min' => 'The established year must be at least 1800.',
            'established_year.max' => 'The established year cannot be in the future.',
            'registration_number.regex' => 'Your registration number does not match standarts (12-3456789 or 123-456-789  or 123456789)'
        ];

        return array_merge($baseMessages, $orgMessages);
    }
}
