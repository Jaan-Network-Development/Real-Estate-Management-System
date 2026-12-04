<?php

namespace App\Models;

use App\Models\Concerns\BelongsToAgency;
use Database\Factories\InquiryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['name', 'contact', 'property_id', 'status', 'message'])]
class Inquiry extends Model
{
    /** @use HasFactory<InquiryFactory> */
    use BelongsToAgency, HasFactory;

    /**
     * @return BelongsTo<Property, $this>
     */
    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }
}
