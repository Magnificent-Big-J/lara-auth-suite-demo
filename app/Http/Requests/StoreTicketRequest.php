<?php

namespace App\Http\Requests;

use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use Illuminate\Foundation\Http\FormRequest;

class StoreTicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Any authenticated user can create a ticket in MVP
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'subject'      => ['required', 'string', 'max:255'],
            'description'  => ['required', 'string'],

            'status'       => ['nullable', 'string', 'in:' . implode(',', TicketStatus::values())],
            'priority'     => ['nullable', 'string', 'in:' . implode(',', TicketPriority::values())],

            'category_id'  => ['nullable', 'integer', 'exists:ticket_categories,id'],
            'assignee_id'  => ['nullable', 'integer', 'exists:users,id'],
        ];
    }
}
