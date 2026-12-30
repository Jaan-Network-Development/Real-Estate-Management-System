<?php

namespace App\Http\Resources;

use App\Models\Property;
use App\Models\PropertyImage;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Property
 */
class PropertyResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $photos = $this->images
            ->filter(fn (PropertyImage $image) => $image->path !== null)
            ->values()
            ->map(fn (PropertyImage $image) => [
                'id' => $image->id,
                'url' => route('api.v1.properties.photos.show', [$this->resource, $image], absolute: false),
            ]);

        return [
            'id' => $this->id,
            'reference_code' => $this->reference_code,
            'title' => $this->title,
            'type' => $this->type,
            'listing_type' => $this->listing_type,
            'status' => $this->status,
            'price' => (float) $this->price,
            'price_label' => $this->fullPrice(),
            'rental_price' => $this->rental_price !== null ? (float) $this->rental_price : null,
            'negotiable' => (bool) $this->negotiable,
            'address' => $this->address,
            'size_label' => $this->sizeLabel(),
            'bedrooms' => $this->bedrooms,
            'bathrooms' => $this->bathrooms,
            'listed_date' => $this->listed_date?->toDateString(),
            'description' => $this->description,
            'map_url' => $this->map_url,
            'location' => $this->whenLoaded('location', fn () => $this->location ? ['id' => $this->location->id, 'name' => $this->location->name] : null),
            'agent' => $this->whenLoaded('agent', fn () => $this->agent ? ['id' => $this->agent->id, 'name' => $this->agent->name, 'phone' => $this->agent->phone] : null),
            'cover_url' => $photos->first()['url'] ?? null,
            'photos' => $photos,
            'categories' => $this->whenLoaded('categories', fn () => $this->categories->pluck('name')),
            'amenities' => $this->whenLoaded('amenities', fn () => $this->amenities->pluck('name')),
            'owner' => $this->when(
                $request->user() && $this->ownerVisibleTo($request->user()),
                fn () => $this->only(['owner_name', 'owner_phone', 'owner_address']) ?: null,
            ),
        ];
    }
}
