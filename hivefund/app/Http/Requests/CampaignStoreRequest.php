<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CampaignStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * It cleans the values so "01" becomes 1 (valid integer).
     */
    protected function prepareForValidation()
    {
        $this->merge([
            'day' => $this->day !== null ? (int) $this->day : null,
            'month' => $this->month !== null ? (int) $this->month : null,
            'year' => $this->year !== null ? (int) $this->year : null,
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'goal' => 'required|numeric|min:50|max:99999999.99',
            'description' => 'required|string',
            'day' => 'required|integer|min:1|max:31',
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer|min:2025',
            'organization' => 'nullable|integer|exists:organization,id',
            'photos.*' => 'nullable|image|max:2048',
        ];
    }

    public function messages(): array
    {
        return [

            // Title
            'title.required' => 'Please enter a title for the campaign.',
            'title.string'   => 'The title must be a valid text string.',
            'title.max'      => 'The title may not exceed 255 characters.',

            // Category
            'category.required' => 'Please select a campaign category.',
            'category.string'   => 'The category must be a valid text string.',
            'category.max'      => 'The category may not exceed 255 characters.',

            // Goal
            'goal.required' => 'Please enter a fundraising goal.',
            'goal.numeric'  => 'The campaign goal must be a valid number.',
            'goal.min'      => 'The campaign goal must be at least 50.',
            'goal.max'      => 'The campaign goal may not exceed 99,999,999.99.',

            // Description
            'description.required' => 'Please enter a campaign description.',
            'description.string'   => 'The description must be a valid text string.',

            // Day
            'day.required' => 'Please enter the deadline day.',
            'day.integer'  => 'The deadline day must be an integer.',
            'day.min'      => 'The deadline day must be at least 1.',
            'day.max'      => 'The deadline day may not exceed 31.',

            // Month
            'month.required' => 'Please enter the deadline month.',
            'month.integer'  => 'The deadline month must be an integer.',
            'month.min'      => 'The deadline month must be at least 1.',
            'month.max'      => 'The deadline month may not exceed 12.',

            // Year
            'year.required' => 'Please enter the deadline year.',
            'year.integer'  => 'The deadline year must be an integer.',
            'year.min'      => 'The deadline year must be 2025 or later.',

            // Organization
            'organization.integer' => 'The selected organization ID must be a valid number.',
            'organization.exists'  => 'The selected organization was not found.',
            
            // Photos
            'photos.*.image'    => 'Every uploaded file must be an image.',
            'photos.*.mimes'    => 'Images must be in one of the following formats: jpeg, png, jpg, gif, svg.',
            'photos.*.max'      => 'Each uploaded image must not exceed the allowed size.',
        ];
    }

}
