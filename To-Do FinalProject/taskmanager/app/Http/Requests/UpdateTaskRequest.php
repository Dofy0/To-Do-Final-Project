<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'category_id' => ['required', 'exists:categories,id'],
            'due_date'    => ['required', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'       => 'A task title is required.',
            'category_id.required' => 'Please select a category.',
            'category_id.exists'   => 'The selected category is invalid.',
            'due_date.required'    => 'A due date is required.',
        ];
    }
}
