<?php

namespace App\Http\Requests;

use App\Enums\TicketPriority;
use Illuminate\Foundation\Http\FormRequest;

class UpdateTicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        // We’ll delegate detailed checks to the service for now
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'subject'      => ['sometimes', 'required', 'string', 'max:255'],
            'description'  => ['sometimes', 'required', 'string'],

            'priority'     => ['sometimes', 'required', 'string', 'in:' . implode(',', TicketPriority::values())],
            'category_id'  => ['sometimes', 'nullable', 'integer', 'exists:ticket_categories,id'],
        ];
    }
}
