<?php

namespace App\Providers;

use App\Contracts\IRoleService;
use App\Contracts\ITicketService;
use App\Contracts\IUserService;
use App\Contracts\TicketStatsServiceInterface;
use App\Services\RoleService;
use App\Services\TicketService;
use App\Services\TicketStatsService;
use App\Services\UserService;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(ITicketService::class, TicketService::class);
        $this->app->singleton(TicketStatsServiceInterface::class, TicketStatsService::class);
        $this->app->bind(IUserService::class, UserService::class);
        $this->app->bind(IRoleService::class, RoleService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        JsonResource::withoutWrapping();
    }
}
