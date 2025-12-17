<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CampaignUpdateStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'photos.*' => 'nullable|image|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Please enter a title for the update.',
            'title.string' => 'Your title must be a string.',
            'title.max' => 'Your title can have up to 255 characters.',
            'message.required' => 'Please enter a message for the update.',
            'photos.*.image' => 'Each uploaded file must be an image.',
        ];
    }
}
