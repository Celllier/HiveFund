<?php

namespace App\Http\Requests;

use App\Http\Requests\BaseRegisterRequest;


class RegisterUserRequest extends BaseRegisterRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return parent::authorize();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $baseRules = parent::rules();
        $userRules = [
            'birth_date' => 'nullable|date|before_or_equal:-13 years'
        ];
        
        return array_merge($baseRules, $userRules);
    }


    public function messages(): array
    {
        $baseMessages = parent::messages();
        $userMessages = [
            'birth_date.before_or_equal' => 'Users need to have a minimum age 13 years',
        ];

        return array_merge($baseMessages, $userMessages);
    }
}
