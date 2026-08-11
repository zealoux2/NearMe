<?php

namespace App\Services\Feed;

use App\Models\User;
use Illuminate\Pagination\Cursor;
use Illuminate\Pagination\CursorPaginator;
use App\Services\Feed\Filters\CategoryFilter;
use App\Services\Feed\Filters\DistanceFilter;
use App\Services\Feed\Filters\VisibilityFilter;

class FeedService
{
    public function __construct(
        protected FeedQuery $feedQuery,
        protected CategoryFilter $categoryFilter,
        protected DistanceFilter $distanceFilter,
        protected VisibilityFilter $visibilityFilter,
    ) {}

    public function getFeed(
        User $user,
        int $categoryId,
        int $perPage = 1,
        ?Cursor $cursor = null,
    ): CursorPaginator {

        $query = $this->feedQuery->build($user->id);

        foreach ([
            fn () => $this->visibilityFilter->apply($query),
            fn () => $this->categoryFilter->apply($query, $categoryId),
            fn () => $this->distanceFilter->apply($query, $user),
        ] as $filter) {

            $filter();

        }

        return $query
            ->latest('posts.created_at')
            ->cursorPaginate(
                $perPage,
                ['*'],
                'cursor',
                $cursor
            );
    }
}