<?php

namespace Database\Factories\Concerns;

use App\Models\Agency;
use App\Support\Tenancy;
use Closure;

trait BelongsToDefaultAgency
{
    /**
     * Related factory records share one agency unless a test says otherwise.
     */
    protected function defaultAgency(): Closure
    {
        return fn (): int => Tenancy::id() ?? Agency::query()->value('id') ?? Agency::factory()->create()->id;
    }
}
