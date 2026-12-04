<?php

namespace App\Models\Scopes;

use App\Support\Tenancy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

class AgencyScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        if (! Tenancy::isRestricted()) {
            return;
        }

        $agencyId = Tenancy::id();

        // A signed-in user without an agency (super admin) sees no tenant rows.
        if ($agencyId === null) {
            $builder->whereRaw('1 = 0');

            return;
        }

        $builder->where($model->qualifyColumn('agency_id'), $agencyId);
    }
}
