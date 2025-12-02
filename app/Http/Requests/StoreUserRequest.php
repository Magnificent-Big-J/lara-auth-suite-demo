<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('users.create') ?? false;
    }

    public function rules(): array
    {
        return [
            'name'  => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],

            // Admin sets initial password
            'password' => ['required', 'string', 'min:8', 'confirmed'],

            // Single role for now (admin/manager/agent/customer)
            'role' => ['required', 'string', 'exists:roles,name'],
        ];
    }
}
