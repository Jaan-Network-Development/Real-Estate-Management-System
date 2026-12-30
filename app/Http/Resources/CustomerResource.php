<?php

namespace App\Http\Resources;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Customer
 */
class CustomerResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'initials' => $this->initials(),
            'source' => $this->source,
            'lead_status' => $this->lead_status,
            'preferred_contact' => $this->preferred_contact,
            'follow_up_on' => $this->follow_up_on?->toDateString(),
            'requirements' => $this->requirements,
            'bookings_count' => $this->whenCounted('bookings'),
            'bookings' => BookingResource::collection($this->whenLoaded('bookings')),
        ];
    }
}
