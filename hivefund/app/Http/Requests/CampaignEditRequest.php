<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Campaign;

class CampaignEditRequest extends FormRequest
{
    /**
     * Load the campaign before validation so rules() can use it.
     * Trim initial 0's
     */
    public function prepareForValidation()
    {
        $this->campaign = Campaign::find($this->route('id'));
        $this->merge([
            'day' => $this->day !== null ? (int) $this->day : null,
            'month' => $this->month !== null ? (int) $this->month : null,
            'year' => $this->year !== null ? (int) $this->year : null,
        ]);
    }

    public function authorize(): bool
    {
        return true; // Gate handles actual authorization in controller
    }

    public function rules(): array
    {
        $rules = [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ];

        // If no money has been raised, goal and deadline can be changed
        if ($this->campaign && $this->campaign->amount_raised == 0) {
            $rules = array_merge($rules, [
                'goal'  => 'required|numeric|min:50|max:99999999.99',

                'day'   => 'required|integer|min:1|max:31',
                'month' => 'required|integer|min:1|max:12',
                'year'  => 'required|integer|min:2025',
            ]);
        }

        return $rules;
    }

    public function messages(): array
    {
        return [

            // Title
            'title.required' => 'Please enter a title for the campaign.',
            'title.string'   => 'The title must be a valid text string.',
            'title.max'      => 'The title may not exceed 255 characters.',

            // Description
            'description.required' => 'Please enter a campaign description.',
            'description.string'   => 'The description must be a valid text string.',

            // Goal
            'goal.required' => 'Please enter a goal for the campaign.',
            'goal.numeric'  => 'The goal must be a valid number.',
            'goal.min'      => 'The goal must be at least 50.',
            'goal.max'      => 'The goal may not exceed 99,999,999.99.',

            // Day
            'day.required' => 'Please enter the deadline day.',
            'day.integer'  => 'The deadline day must be a number.',
            'day.min'      => 'The deadline day must be at least 1.',
            'day.max'      => 'The deadline day may not exceed 31.',

            // Month
            'month.required' => 'Please enter the deadline month.',
            'month.integer'  => 'The deadline month must be a number.',
            'month.min'      => 'The deadline month must be at least 1.',
            'month.max'      => 'The deadline month may not exceed 12.',

            // Year
            'year.required' => 'Please enter the deadline year.',
            'year.integer'  => 'The deadline year must be a number.',
            'year.min'      => 'The deadline year must be 2025 or later.',
        ];
    }
}

