<?php

namespace App\Contracts;

use App\Enums\TicketStatus;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface ITicketService
{
    /**
     * List tickets visible to a given user, with optional filters.
     *
     * $filters: [
     *   'status' => 'open',
     *   'priority' => 'high',
     *   'search' => 'invoice',
     *   'mine' => true,              // assigned to me
     *   'requested_by_me' => true,   // I created them
     * ]
     */
    public function listTickets(User $user, array $filters = []): LengthAwarePaginator;

    /**
     * Create a new ticket for a requester.
     */
    public function createTicket(User $requester, array $data): Ticket;

    /**
     * Update an existing ticket (subject, description, priority, category).
     */
    public function updateTicket(Ticket $ticket, array $data, User $actor): Ticket;

    /**
     * Assign a ticket to an agent.
     */
    public function assignTicket(Ticket $ticket, User $assignee, User $actor): Ticket;

    /**
     * Change status of a ticket (open/in_progress/on_hold/closed).
     */
    public function changeStatus(Ticket $ticket, TicketStatus $status, User $actor): Ticket;
}
