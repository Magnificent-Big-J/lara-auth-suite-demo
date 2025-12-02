<?php

namespace App\Http\Controllers;

use App\Enums\TicketStatus;
use App\Http\Requests\AssignTicketRequest;
use App\Http\Requests\UpdateTicketRequest;
use App\Http\Requests\UpdateTicketStatusRequest;
use App\Models\Ticket;
use Illuminate\Http\Request;
use App\Contracts\ITicketService;
use App\Http\Requests\StoreTicketRequest;
use App\Http\Resources\TicketResource;

class TicketController extends Controller
{
    public function __construct(
        protected ITicketService $tickets
    ) {}

    public function index(Request $request)
    {
        $tickets = $this->tickets->listTickets($request->user(), $request->all());

        return TicketResource::collection($tickets);
    }

    public function store(StoreTicketRequest $request)
    {
        $ticket = $this->tickets->createTicket(
            requester: $request->user(),
            data:      $request->validated()
        );

        return new TicketResource($ticket);
    }

    public function show(Ticket $ticket)
    {
        $ticket->load(['requester', 'assignee', 'category']);

        return new TicketResource($ticket);
    }

    public function update(UpdateTicketRequest $request, Ticket $ticket)
    {
        $ticket = $this->tickets->updateTicket(
            ticket: $ticket,
            data:   $request->validated(),
            actor:  $request->user()
        );

        return new TicketResource($ticket);
    }

    public function assign(AssignTicketRequest $request, Ticket $ticket)
    {
        $assignee = $request->user()->newQuery()
            ->whereKey($request->integer('assignee_id'))
            ->firstOrFail();

        $ticket = $this->tickets->assignTicket(
            ticket:   $ticket,
            assignee: $assignee,
            actor:    $request->user()
        );

        return new TicketResource($ticket);
    }

    public function updateStatus(UpdateTicketStatusRequest $request, Ticket $ticket)
    {
        $status = TicketStatus::from($request->string('status')->toString());

        $ticket = $this->tickets->changeStatus(
            ticket: $ticket,
            status: $status,
            actor:  $request->user()
        );

        return new TicketResource($ticket);
    }
}
