<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BaseRegisterRequest extends FormRequest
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
            'name' => 'required|string|max:40|min:5',
            'email' => 'required|email|max:250|unique:account',
            'password' => 'required|min:4|confirmed',
        ];
    }


    public function messages(): array
    {
        return [
            'name.max' => 'Maximum of 40 characters in name',
            'name.min' => 'Minimum of 5 characters in name',
            'password.min' => 'Minimum of 4 characters in password',
        ];
    }
}


