<?php

namespace App\Services;

use App\Contracts\ITicketService;
use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\UnauthorizedException;

class TicketService implements ITicketService
{
    public function listTickets(User $user, array $filters = []): LengthAwarePaginator
    {
        $query = Ticket::query()
            ->with(['requester', 'assignee', 'category'])
            ->orderByDesc('created_at');

        // Role-based visibility
        if ($user->hasRole('admin') || $user->hasRole('manager')) {
            // see all
        } elseif ($user->hasRole('agent')) {
            $query->where('assignee_id', $user->id);
        } else {
            // customer (or any other) – only tickets they created
            $query->where('requester_id', $user->id);
        }

        // Filters
        if (!empty($filters['status']) && in_array($filters['status'], TicketStatus::values(), true)) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['priority']) && in_array($filters['priority'], TicketPriority::values(), true)) {
            $query->where('priority', $filters['priority']);
        }

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function (Builder $q) use ($search) {
                $q->where('subject', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if (!empty($filters['mine']) && $user->hasRole('agent')) {
            $query->where('assignee_id', $user->id);
        }

        if (!empty($filters['requested_by_me'])) {
            $query->where('requester_id', $user->id);
        }

        return $query->paginate(15);
    }

    public function createTicket(User $requester, array $data): Ticket
    {
        return DB::transaction(function () use ($requester, $data) {
            $ticket = new Ticket();

            $ticket->subject      = $data['subject'];
            $ticket->description  = $data['description'];
            $ticket->status       = $data['status'] ?? TicketStatus::Open;
            $ticket->priority     = $data['priority'] ?? TicketPriority::Medium;
            $ticket->category_id  = $data['category_id'] ?? null;
            $ticket->requester_id = $requester->id;
            $ticket->assignee_id  = $data['assignee_id'] ?? null;

            $ticket->save();

            return $ticket->fresh(['requester', 'assignee', 'category']);
        });
    }

    public function updateTicket(Ticket $ticket, array $data, User $actor): Ticket
    {
        // Only admin/manager OR requester (for now, simple rule)
        if (! $this->canUpdate($ticket, $actor)) {
            throw new UnauthorizedException('You are not allowed to update this ticket.');
        }

        return DB::transaction(function () use ($ticket, $data) {
            $ticket->fill([
                'subject'     => $data['subject']     ?? $ticket->subject,
                'description' => $data['description'] ?? $ticket->description,
                'priority'    => $data['priority']    ?? $ticket->priority,
                'category_id' => $data['category_id'] ?? $ticket->category_id,
            ]);

            $ticket->save();

            return $ticket->fresh(['requester', 'assignee', 'category']);
        });
    }

    public function assignTicket(Ticket $ticket, User $assignee, User $actor): Ticket
    {
        if (! ($actor->hasRole('admin') || $actor->hasRole('manager'))) {
            throw new UnauthorizedException('You are not allowed to assign tickets.');
        }

        return DB::transaction(function () use ($ticket, $assignee) {
            $ticket->assignee_id = $assignee->id;
            $ticket->save();

            return $ticket->fresh(['requester', 'assignee', 'category']);
        });
    }

    public function changeStatus(Ticket $ticket, TicketStatus $status, User $actor): Ticket
    {
        // Allowed: admin/manager, or assignee for their own tickets
        if (! $this->canChangeStatus($ticket, $actor)) {
            throw new UnauthorizedException('You are not allowed to change the status of this ticket.');
        }

        return DB::transaction(function () use ($ticket, $status) {
            $ticket->status = $status;

            if ($status->isClosed()) {
                $ticket->closed_at = now();
            }

            $ticket->save();

            return $ticket->fresh(['requester', 'assignee', 'category']);
        });
    }

    // ─────────────── Helpers ───────────────

    protected function canUpdate(Ticket $ticket, User $actor): bool
    {
        if ($actor->hasRole('admin') || $actor->hasRole('manager')) {
            return true;
        }

        // allow requester to update their own ticket (basic rule)
        return $ticket->requester_id === $actor->id;
    }

    protected function canChangeStatus(Ticket $ticket, User $actor): bool
    {
        if ($actor->hasRole('admin') || $actor->hasRole('manager')) {
            return true;
        }

        if ($actor->hasRole('agent') && $ticket->assignee_id === $actor->id) {
            return true;
        }

        return false;
    }
}
