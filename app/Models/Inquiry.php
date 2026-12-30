<?php

namespace App\Models;

use App\Models\Concerns\BelongsToAgency;
use Database\Factories\InquiryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['name', 'contact', 'property_id', 'status', 'message', 'source', 'assigned_to', 'follow_up_on'])]
class Inquiry extends Model
{
    /** @use HasFactory<InquiryFactory> */
    use BelongsToAgency, HasFactory;

    /** Where a lead came from, for lead-source reporting. */
    public const SOURCES = [
        'website' => 'Website',
        'facebook' => 'Facebook',
        'whatsapp' => 'WhatsApp',
        'instagram' => 'Instagram',
        'tiktok' => 'TikTok',
        'phone' => 'Phone call',
        'referral' => 'Referral',
        'walk_in' => 'Walk-in',
        'other' => 'Other',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['follow_up_on' => 'date'];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function followUpIsDue(): bool
    {
        return $this->status !== 'attended' && $this->follow_up_on !== null && ! $this->follow_up_on->isAfter(today());
    }

    /**
     * @return BelongsTo<Property, $this>
     */
    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }
}
