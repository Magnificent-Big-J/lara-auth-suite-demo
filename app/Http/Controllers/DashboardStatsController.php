<?php

namespace App\Http\Controllers;

use App\Contracts\TicketStatsServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardStatsController extends Controller
{
    public function __construct(
        protected TicketStatsServiceInterface $ticketStats,
    ) {
        // Optionally enforce permission at controller level:
        // $this->middleware('permission:dashboard.view');
    }

    /**
     * GET /api/dashboard/stats
     * Card-style numbers & breakdowns.
     */
    public function index()
    {
        $stats = $this->ticketStats->getOverview();

        return response()->json([
            'status' => 'ok',
            'data'   => $stats,
        ]);
    }

    /**
     * GET /api/dashboard/stats/daily-tickets?days=7
     * Data for charts.
     */
    public function dailyTickets(Request $request): JsonResponse
    {
        $days = (int) $request->query('days', 7);

        $data = $this->ticketStats->getDailyTrends($days);

        return response()->json([
            'status' => 'ok',
            'data'   => $data,
        ]);
    }
}
