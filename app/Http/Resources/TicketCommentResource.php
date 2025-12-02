<?php

namespace App\Http\Resources;

use App\Models\TicketComment;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TicketCommentResource extends JsonResource
{
    /**
     * @param Request $request
     * @return array
     */
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'body'        => $this->body,
            'is_internal' => (bool) $this->is_internal,

            'author'      => new UserSummaryResource($this->whenLoaded('author')),

            'created_at'  => $this->created_at,
            'updated_at'  => $this->updated_at,
        ];
    }
}
