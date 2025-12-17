<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

use App\Http\Requests\AccountUpdateRequest;
use Illuminate\Validation\Rule;


class OrganizationUpdateRequest extends AccountUpdateRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $id_account = $this->route('id');

        return Auth::user()->id == $id_account || Auth::user()->isAdmin();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $id_org = $this->route('id');
        $baseRules = parent::rules();
        $orgRules = [

            'contact_email' => [
                'required',
                'email',
                'max:250',
                Rule::unique('account', 'email')->ignore($id_org),

            ],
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
