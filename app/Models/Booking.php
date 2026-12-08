<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use App\Models\Concerns\BelongsToAgency;
use Database\Factories\BookingFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['customer_id', 'property_id', 'agent_id', 'scheduled_at', 'channel', 'status', 'notes'])]
class Booking extends Model
{
    /** @use HasFactory<BookingFactory> */
    use Auditable, BelongsToAgency, HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<Customer, $this>
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * @return BelongsTo<Property, $this>
     */
    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function agent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'agent_id');
    }

    public function statusColor(): array
    {
        return match ($this->status) {
            'confirmed' => ['bg' => '#E7F3EC', 'text' => '#157347'],
            'pending' => ['bg' => '#FDF3E2', 'text' => '#92580A'],
            'cancelled' => ['bg' => '#FDECEA', 'text' => '#B42318'],
            'completed' => ['bg' => '#E2E8F0', 'text' => '#526071'],
            'noshow' => ['bg' => '#FDECEA', 'text' => '#B42318'],
            default => ['bg' => '#E2E8F0', 'text' => '#526071'],
        };
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'noshow' => 'No-show',
            default => ucfirst($this->status),
        };
    }
}
