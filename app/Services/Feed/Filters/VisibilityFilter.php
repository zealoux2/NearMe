<?php

namespace App\Services\Feed\Filters;

use Illuminate\Database\Eloquent\Builder;

class VisibilityFilter
{
    public function apply(Builder $query): Builder
    {
        return $query
            ->where('is_active', true)
            ->whereNotNull('latitude')
            ->whereNotNull('longitude');
    }
}