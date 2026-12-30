<?php

namespace App\Http\Resources;

use App\Models\Inquiry;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Inquiry
 */
class InquiryResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'contact' => $this->contact,
            'message' => $this->message,
            'status' => $this->status,
            'source' => $this->source,
            'follow_up_on' => $this->follow_up_on?->toDateString(),
            'created_at' => $this->created_at?->toIso8601String(),
            'property' => $this->whenLoaded('property', fn () => $this->property ? [
                'id' => $this->property->id,
                'title' => $this->property->title,
                'reference_code' => $this->property->reference_code,
            ] : null),
        ];
    }
}
