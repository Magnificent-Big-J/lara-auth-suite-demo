<?php

namespace App\Services;

use App\Contracts\TicketStatsServiceInterface;
use App\Models\Ticket;
use App\Models\TicketCategory;
use App\Enums\TicketStatus;
use Carbon\Carbon;

class TicketStatsService implements TicketStatsServiceInterface
{
    public function getOverview(): array
    {
        $total = Ticket::count();

        $open       = Ticket::where('status', TicketStatus::Open->value)->count();
        $inProgress = Ticket::where('status', TicketStatus::InProgress->value)->count();
        $onHold     = Ticket::where('status', TicketStatus::OnHold->value)->count();
        $closed     = Ticket::where('status', TicketStatus::Closed->value)->count();

        // Priority breakdown
        $priorityBreakdown = Ticket::selectRaw('priority, COUNT(*) as count')
            ->groupBy('priority')
            ->get()
            ->map(fn ($row) => [
                'priority' => $row->priority,
                'count'    => (int) $row->count,
            ])
            ->values()
            ->all();

        // Category breakdown
        $categoryBreakdown = TicketCategory::query()
            ->selectRaw('ticket_categories.id, ticket_categories.name, COUNT(tickets.id) as tickets_count')
            ->leftJoin('tickets', 'tickets.category_id', '=', 'ticket_categories.id')
            ->groupBy('ticket_categories.id', 'ticket_categories.name')
            ->orderBy('ticket_categories.name')
            ->get()
            ->map(fn ($row) => [
                'category_id'   => (int) $row->id,
                'category_name' => $row->name,
                'tickets_count' => (int) $row->tickets_count,
            ])
            ->values()
            ->all();

        return [
            'total_tickets'      => $total,
            'status_counts'      => [
                'open'        => $open,
                'in_progress' => $inProgress,
                'on_hold'     => $onHold,
                'closed'      => $closed,
            ],
            'priority_breakdown' => $priorityBreakdown,
            'category_breakdown' => $categoryBreakdown,
        ];
    }

    public function getDailyTrends(int $days = 7): array
    {
        $days = max(1, min($days, 60)); // safety clamp: 1–60 days

        $end   = Carbon::now()->endOfDay();
        $start = (clone $end)->subDays($days - 1)->startOfDay();

        $rows = Ticket::query()
            ->selectRaw('DATE(created_at) as date, COUNT(*) as total')
            ->whereBetween('created_at', [$start, $end])
            ->groupByRaw('DATE(created_at)')
            ->orderBy('date')
            ->get()
            ->keyBy('date');

        $data = [];
        $cursor = (clone $start);

        while ($cursor->lte($end)) {
            $dateKey = $cursor->toDateString();

            $row   = $rows->get($dateKey);
            $total = $row ? (int)$row->total : 0;

            $data[] = [
                'date'  => $dateKey,
                'total' => $total,
            ];

            $cursor->addDay();
        }

        return $data;
    }
}
