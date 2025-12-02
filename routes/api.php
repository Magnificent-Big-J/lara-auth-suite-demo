<?php

use App\Http\Controllers\DashboardStatsController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\TicketCommentController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\TicketMetaController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')
    ->middleware(['auth:web']) // or 'auth:sanctum' if you switch to token-based later
    ->group(function () {

        // Tickets
        Route::get('tickets', [TicketController::class, 'index']);
        Route::post('tickets', [TicketController::class, 'store']);
        Route::get('tickets/{ticket}', [TicketController::class, 'show']);
        Route::put('tickets/{ticket}', [TicketController::class, 'update']);
        Route::patch('tickets/{ticket}', [TicketController::class, 'update']); // allow partial
        Route::patch('tickets/{ticket}/assign', [TicketController::class, 'assign']);
        Route::patch('tickets/{ticket}/status', [TicketController::class, 'updateStatus']);

        // Comments
        Route::get('tickets/{ticket}/comments', [TicketCommentController::class, 'index']);
        Route::post('tickets/{ticket}/comments', [TicketCommentController::class, 'store']);

        // Meta
        Route::get('ticket-statuses', [TicketMetaController::class, 'statuses']);
        Route::get('ticket-priorities', [TicketMetaController::class, 'priorities']);
        Route::get('ticket-categories', [TicketMetaController::class, 'categories']);

        Route::prefix('dashboard')->group(function () {
            Route::get('stats', [DashboardStatsController::class, 'index'])
                ->name('dashboard.stats');

            Route::get('stats/daily-tickets', [DashboardStatsController::class, 'dailyTickets'])
                ->name('dashboard.stats.daily-tickets');
        });
        // Users
        Route::get('users', [UserController::class, 'index'])
            ->middleware('permission:users.view');

        Route::post('users', [UserController::class, 'store'])
            ->middleware('permission:users.create');

        Route::put('users/{user}', [UserController::class, 'update'])
            ->middleware('permission:users.update');

        Route::delete('users/{user}', [UserController::class, 'destroy'])
            ->middleware('permission:users.delete');


        Route::get('roles', [RoleController::class, 'index'])
            ->middleware('permission:roles.view');
    });
