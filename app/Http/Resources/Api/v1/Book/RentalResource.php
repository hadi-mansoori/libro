<?php

namespace App\Http\Resources\Api\V1\Book;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RentalResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'book' => new BookResource($this->book),
            'start_date' => $this->start_date?->toDateTimeString(),
            'end_date' => $this->end_date?->toDateTimeString(),
            'returned_at' => $this->returned_at?->toDateTimeString(),
            'returned' => $this->returned,
            'late' => $this->late,
            'remaining_days' => $this->remaining_days ?? null,
        ];
    }
}
