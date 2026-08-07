<?php

namespace App\Services\Feed;

use App\Models\Post;
use Illuminate\Database\Eloquent\Builder;

class FeedQuery
{
    public function build(): Builder
    {
        return Post::query()
            ->select('posts.*')
            ->with([
                'user',
                'category',
                'media',
            ]);
    }
}