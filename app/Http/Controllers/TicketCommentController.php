<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTicketCommentRequest;
use App\Http\Resources\TicketCommentResource;
use App\Models\Ticket;
use App\Models\TicketComment;
use Illuminate\Http\Request;

class TicketCommentController extends Controller
{
    public function index(Request $request, Ticket $ticket)
    {
        // Later we can filter out internal comments for customers
        $comments = $ticket->comments()
            ->with('author')
            ->latest()
            ->paginate(20);

        return TicketCommentResource::collection($comments);
    }

    public function store(StoreTicketCommentRequest $request, Ticket $ticket)
    {
        $comment = new TicketComment([
            'body'        => $request->string('body'),
            'is_internal' => $request->boolean('is_internal', false),
        ]);

        $comment->user_id   = $request->user()->id;
        $comment->ticket_id = $ticket->id;
        $comment->save();

        $comment->load('author');

        return new TicketCommentResource($comment);
    }
}
