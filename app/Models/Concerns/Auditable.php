<?php

namespace App\Models\Concerns;

use App\Support\Audit;

trait Auditable
{
    public static function bootAuditable(): void
    {
        foreach (['created', 'updated', 'deleted'] as $event) {
            static::{$event}(function (self $model) use ($event): void {
                // Field names only: values may hold personal or secret data.
                $fields = $event === 'updated'
                    ? array_values(array_diff(array_keys($model->getChanges()), ['updated_at', 'remember_token']))
                    : [];

                if ($event === 'updated' && $fields === []) {
                    return;
                }

                Audit::log(strtolower(class_basename($model)).'.'.$event, $model, $fields ? ['fields' => $fields] : []);
            });
        }
    }
}
