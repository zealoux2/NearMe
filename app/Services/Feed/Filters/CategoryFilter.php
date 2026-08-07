<?php

namespace App\Services\Feed\Filters;

use Illuminate\Database\Eloquent\Builder;

class CategoryFilter
{
    public function apply(
        Builder $query,
        int $categoryId
    ): Builder {

        return $query->where('category_id', $categoryId);

    }
}