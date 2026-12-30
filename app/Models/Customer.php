<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use App\Models\Concerns\BelongsToAgency;
use Database\Factories\CustomerFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'email', 'phone', 'requirements', 'source', 'preferred_contact', 'lead_status', 'assigned_to', 'follow_up_on'])]
class Customer extends Model
{
    /** @use HasFactory<CustomerFactory> */
    use Auditable, BelongsToAgency, HasFactory;

    public const LEAD_STATUSES = [
        'new' => 'New',
        'contacted' => 'Contacted',
        'viewing' => 'Viewing arranged',
        'negotiating' => 'Negotiating',
        'won' => 'Won',
        'lost' => 'Lost',
    ];

    public const CONTACT_METHODS = ['phone' => 'Phone call', 'whatsapp' => 'WhatsApp', 'email' => 'Email', 'sms' => 'SMS'];

    public const FEATURES = [
        'garden' => 'Garden',
        'pool' => 'Pool',
        'separate_kitchen' => 'Separate kitchen',
        'servants_quarters' => "Servants' quarters",
        'clear_deed' => 'Clear deed',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['requirements' => 'array', 'follow_up_on' => 'date'];
    }

    /**
     * @return HasMany<Booking, $this>
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    /**
     * @return HasMany<CustomerNote, $this>
     */
    public function notes(): HasMany
    {
        return $this->hasMany(CustomerNote::class);
    }

    public function followUpIsDue(): bool
    {
        return ! in_array($this->lead_status, ['won', 'lost'], true) && $this->follow_up_on !== null && ! $this->follow_up_on->isAfter(today());
    }

    public function initials(): string
    {
        $words = preg_split('/\s+/', trim($this->name));
        $letters = array_map(fn (string $word) => mb_strtoupper(mb_substr($word, 0, 1)), array_filter($words));

        return implode('', array_slice($letters, 0, 2));
    }
}
