<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class AccountUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {   
        $id_account = $this->route('id');

        return Auth::user()->id === $id_account || Auth::user()->isAdmin();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $id_account = $this->route('id');
        return [
            'name' => 'required|string|max:40|min:5',
            'password' => 'nullable|min:4|confirmed',
            'description' => 'nullable|string|max:1000',
            'profile_picture' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'email' => [
                'required',
                'email',
                'max:250',
                Rule::unique('account', 'email')->ignore($id_account),
            ],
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
