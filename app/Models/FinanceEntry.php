<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use App\Models\Concerns\BelongsToAgency;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use LogicException;

/**
 * Posted entries never change: mistakes are corrected by a reversing entry.
 */
#[Fillable(['type', 'description', 'amount', 'entry_date', 'property_id', 'agent_id', 'created_by', 'reverses_id'])]
class FinanceEntry extends Model
{
    use Auditable, BelongsToAgency;

    public const TYPES = ['commission' => 'Commission earned', 'income' => 'Other income', 'expense' => 'Expense'];

    protected static function booted(): void
    {
        static::updating(fn () => throw new LogicException('Finance entries cannot be changed.'));
        static::deleting(fn () => throw new LogicException('Finance entries cannot be deleted.'));
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['amount' => 'decimal:2', 'entry_date' => 'date'];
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

    /**
     * @return HasOne<FinanceEntry, $this>
     */
    public function reversal(): HasOne
    {
        return $this->hasOne(self::class, 'reverses_id');
    }
}
