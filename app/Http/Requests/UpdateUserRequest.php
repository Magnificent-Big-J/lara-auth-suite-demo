<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('users.update') ?? false;
    }

    public function rules(): array
    {
        return [
            'name'  => ['sometimes', 'required', 'string', 'max:255'],
            'email' => [
                'sometimes',
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($this->user?->id ?? $this->route('user')),
            ],

            // Optional password update
            'password' => ['sometimes', 'required', 'string', 'min:8', 'confirmed'],

            // Role change
            'role' => ['sometimes', 'required', 'string', 'exists:roles,name'],
        ];
    }
}
