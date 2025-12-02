<?php

namespace App\Contracts;

interface TicketStatsServiceInterface
{
    /**
     * High-level numbers for dashboard cards.
     */
    public function getOverview(): array;

    /**
     * Data for a simple chart: tickets created per day for the last N days.
     */
    public function getDailyTrends(int $days = 7): array;
}
