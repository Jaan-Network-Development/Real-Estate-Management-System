<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Database\Factories\AgencyFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'plan_id', 'status', 'subscription_ends_at'])]
class Agency extends Model
{
    /** @use HasFactory<AgencyFactory> */
    use Auditable, HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'subscription_ends_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<Plan, $this>
     */
    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    /**
     * @return HasMany<User, $this>
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * @return HasMany<Property, $this>
     */
    public function properties(): HasMany
    {
        return $this->hasMany(Property::class);
    }

    public function isSuspended(): bool
    {
        return $this->status === 'suspended';
    }

    public function hasActiveSubscription(): bool
    {
        return $this->subscription_ends_at === null || $this->subscription_ends_at->isFuture();
    }

    /**
     * How many more records the plan allows, or null when unlimited.
     * Call inside a transaction: the agency row is locked so parallel requests cannot overshoot.
     */
    public function remainingQuota(string $resource): ?int
    {
        self::query()->whereKey($this->getKey())->lockForUpdate()->first();

        $limit = $this->plan?->{"max_{$resource}"};

        return $limit === null ? null : max(0, $limit - $this->{$resource}()->count());
    }
}
