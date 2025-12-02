<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TicketResource extends JsonResource
{
    /**
     * @param Request $request
     * @return array
     */
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'subject'     => $this->subject,
            'description' => $this->description,
            'status'      => $this->status?->value ?? $this->status,
            'priority'    => $this->priority?->value ?? $this->priority,

            'category'    => new TicketCategoryResource($this->whenLoaded('category')),
            'requester'   => new UserSummaryResource($this->whenLoaded('requester')),
            'assignee'    => new UserSummaryResource($this->whenLoaded('assignee')),

            'closed_at'   => $this->closed_at,
            'created_at'  => $this->created_at,
            'updated_at'  => $this->updated_at,
        ];
    }
}
