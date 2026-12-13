<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrUpdateTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:255'],
            'is_completed' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Please enter a task title.',
            'title.max' => 'The task title cannot be longer than 255 characters.',
            'description.required' => 'Please enter a task description.',
            'description.max' => 'The task description cannot be longer than 255 characters.',
            'description.string' => 'The description must be valid text.',
            'is_completed.boolean' => 'The completed status must be checked or unchecked.',
        ];
    }
}
