<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use App\Models\Concerns\BelongsToAgency;
use Database\Factories\PropertyFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

#[Hidden(['owner_name', 'owner_phone', 'owner_address'])]
#[Fillable([
    'reference_code', 'title', 'type', 'location_id', 'size_value', 'size_unit',
    'price', 'status', 'bedrooms', 'bathrooms', 'agent_id', 'listed_date',
    'sold_at', 'description', 'cover_image',
    'listing_type', 'owner_name', 'owner_phone', 'owner_address', 'map_url',
    'rental_price', 'negotiable', 'address',
])]
class Property extends Model
{
    /** @use HasFactory<PropertyFactory> */
    use Auditable, BelongsToAgency, HasFactory;

    /** The listing workflow, in the order a property normally moves through it. */
    public const STATUSES = [
        'draft' => 'Draft',
        'available' => 'Available',
        'reserved' => 'Reserved',
        'negotiation' => 'Under Negotiation',
        'sold' => 'Sold',
        'rented' => 'Rented',
        'withdrawn' => 'Withdrawn',
    ];

    /** Statuses that mean the deal is done; the date it happened is kept in `sold_at`. */
    public const CLOSED = ['sold', 'rented'];

    protected static function booted(): void
    {
        static::created(fn (Property $property) => $property->recordStatusChange(null, $property->status));
        static::updated(function (Property $property): void {
            if ($property->wasChanged('status')) {
                $property->recordStatusChange($property->getOriginal('status'), $property->status);
            }
        });

        static::deleted(fn (Property $property) => Storage::disk('local')->deleteDirectory($property->photoDirectory()));
    }

    public function photoDirectory(): string
    {
        return "property-photos/{$this->agency_id}/{$this->id}";
    }

    public function coverUrl(): ?string
    {
        $cover = $this->images->first(fn (PropertyImage $image) => $image->path !== null);

        return $cover ? route('admin.properties.photos.show', [$this, $cover]) : null;
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'size_value' => 'decimal:2',
            'price' => 'decimal:2',
            'rental_price' => 'decimal:2',
            'negotiable' => 'boolean',
            'listed_date' => 'date',
            'sold_at' => 'date',
        ];
    }

    public function recordStatusChange(?string $from, string $to): void
    {
        PropertyStatusChange::create([
            'agency_id' => $this->agency_id,
            'property_id' => $this->id,
            'user_id' => auth()->id(),
            'from_status' => $from,
            'to_status' => $to,
            'created_at' => now(),
        ]);
    }

    /**
     * @return HasMany<PropertyStatusChange, $this>
     */
    public function statusHistory(): HasMany
    {
        return $this->hasMany(PropertyStatusChange::class)->latest('created_at')->latest('id');
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst((string) $this->status);
    }

    /**
     * @return BelongsTo<Location, $this>
     */
    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function agent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'agent_id');
    }

    /**
     * @return HasMany<PropertyImage, $this>
     */
    public function images(): HasMany
    {
        return $this->hasMany(PropertyImage::class)->orderBy('sort_order');
    }

    /**
     * @return BelongsToMany<Category, $this>
     */
    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class);
    }

    /**
     * @return BelongsToMany<Amenity, $this>
     */
    public function amenities(): BelongsToMany
    {
        return $this->belongsToMany(Amenity::class);
    }

    /**
     * @return HasMany<Booking, $this>
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * @return HasMany<Inquiry, $this>
     */
    public function inquiries(): HasMany
    {
        return $this->hasMany(Inquiry::class);
    }

    /**
     * @return HasMany<FacebookPost, $this>
     */
    public function facebookPosts(): HasMany
    {
        return $this->hasMany(FacebookPost::class);
    }

    /**
     * Owner contact details are limited to admins, the assigned agent and agents granted access.
     */
    public function ownerVisibleTo(User $user): bool
    {
        return $user->isAdmin() || $this->agent_id === $user->id || $user->hasPermission('owners.view');
    }

    public function formattedPrice(): string
    {
        return 'LKR '.$this->abbreviate((float) $this->price);
    }

    public function fullPrice(): string
    {
        return 'LKR '.number_format((float) $this->price, 0);
    }

    public function sizeLabel(): string
    {
        $value = rtrim(rtrim(number_format((float) $this->size_value, 2), '0'), '.');

        return $this->size_unit === 'perches'
            ? "{$value} perches"
            : number_format((float) $this->size_value).' sq.ft';
    }

    public function metaLabel(): ?string
    {
        if (in_array($this->type, ['house', 'apartment'], true) && $this->bedrooms !== null) {
            return "{$this->bedrooms} bed · {$this->bathrooms} bath · {$this->sizeLabel()}";
        }

        return null;
    }

    public function statusColor(): array
    {
        return match ($this->status) {
            'available' => ['bg' => '#ECFCCB', 'text' => '#4D7C0F'],
            'reserved' => ['bg' => '#FDF3E2', 'text' => '#92580A'],
            'sold' => ['bg' => '#E2E8F0', 'text' => '#526071'],
            'negotiation' => ['bg' => '#E0F2FE', 'text' => '#0369A1'],
            'rented' => ['bg' => '#E0E7FF', 'text' => '#3730A3'],
            'withdrawn' => ['bg' => '#FDECEA', 'text' => '#B42318'],
            default => ['bg' => '#E2E8F0', 'text' => '#526071'],
        };
    }

    private function abbreviate(float $value): string
    {
        if ($value >= 1_000_000) {
            return number_format($value / 1_000_000, 1).'M';
        }

        if ($value >= 1_000) {
            return number_format($value / 1_000, 1).'K';
        }

        return number_format($value);
    }
}
