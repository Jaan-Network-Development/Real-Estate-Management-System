<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use App\Models\Concerns\BelongsToAgency;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'created_by', 'title', 'notes', 'due_on', 'subject_type', 'subject_id', 'completed_at'])]
class Task extends Model
{
    use Auditable, BelongsToAgency;

    /** What a task can point at, by the short name stored in `subject_type`. */
    public const SUBJECTS = [
        'inquiry' => Inquiry::class,
        'customer' => Customer::class,
        'property' => Property::class,
        'booking' => Booking::class,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['due_on' => 'date', 'completed_at' => 'datetime'];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * @param  Builder<Task>  $query
     */
    public function scopeOpen(Builder $query): void
    {
        $query->whereNull('completed_at');
    }

    public function isOverdue(): bool
    {
        return $this->completed_at === null && $this->due_on->isBefore(today());
    }

    public function subject(): ?Model
    {
        $class = self::SUBJECTS[$this->subject_type] ?? null;

        return $class && $this->subject_id ? $class::find($this->subject_id) : null;
    }

    /**
     * Where to send the user to deal with the task, when it is about a record.
     */
    public function subjectUrl(): ?string
    {
        if (! $this->subject_id) {
            return null;
        }

        return match ($this->subject_type) {
            'inquiry' => route('admin.inquiries.index'),
            'customer' => route('admin.customers.edit', $this->subject_id),
            'property' => route('admin.properties.show', $this->subject_id),
            'booking' => route('admin.bookings.edit', $this->subject_id),
            default => null,
        };
    }
}
