<?php

namespace App\Services\Feed\Filters;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

class DistanceFilter
{
    public function apply(
        Builder $query,
        User $user
    ): Builder {

        $distanceFormula = "
            (
                6371 * acos(
                    cos(radians(?))
                    * cos(radians(latitude))
                    * cos(radians(longitude) - radians(?))
                    + sin(radians(?))
                    * sin(radians(latitude))
                )
            )
        ";

        return $query
            ->selectRaw(
                "{$distanceFormula} AS distance",
                [
                    $user->latitude,
                    $user->longitude,
                    $user->latitude,
                ]
            )
            ->having(
                'distance',
                '<=',
                $user->feed_radius ?? 5
            );
    }
}