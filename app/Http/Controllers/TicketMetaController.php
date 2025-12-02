<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Http\Resources\TicketCategoryResource;
use App\Models\TicketCategory;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TicketMetaController extends Controller
{
    public function statuses(): JsonResponse
    {
        return response()->json([
            'data' => array_map(
                fn (TicketStatus $status) => [
                    'value' => $status->value,
                    'label' => ucfirst(str_replace('_', ' ', $status->value)),
                ],
                TicketStatus::cases()
            ),
        ]);
    }

    public function priorities(): JsonResponse
    {
        return response()->json([
            'data' => array_map(
                fn (TicketPriority $priority) => [
                    'value' => $priority->value,
                    'label' => ucfirst($priority->value),
                ],
                TicketPriority::cases()
            ),
        ]);
    }

    public function categories(): AnonymousResourceCollection
    {
        $categories = TicketCategory::query()
            ->orderBy('name')
            ->get();

        return TicketCategoryResource::collection($categories);
    }
}
