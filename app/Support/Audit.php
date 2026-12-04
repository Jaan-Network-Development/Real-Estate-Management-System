<?php

namespace App\Support;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class Audit
{
    /**
     * @param  array<string, mixed>  $context
     */
    public static function log(string $event, ?Model $subject = null, array $context = [], ?User $actor = null): void
    {
        // Console runs (migrations, seeders) are not user activity.
        if (app()->runningInConsole() && ! app()->runningUnitTests()) {
            return;
        }

        $actor ??= auth()->user();

        AuditLog::create([
            'agency_id' => $subject?->getAttribute('agency_id') ?? $actor?->agency_id,
            'user_id' => $actor?->id,
            'event' => $event,
            'subject_type' => $subject ? class_basename($subject) : null,
            'subject_id' => $subject?->getKey(),
            'context' => $context ?: null,
            'ip_address' => request()->ip(),
            'user_agent' => mb_substr((string) request()->userAgent(), 0, 255),
        ]);
    }
}
