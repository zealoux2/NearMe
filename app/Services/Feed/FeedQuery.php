<?php

namespace App\Services\Feed;

use App\Models\Post;
use Illuminate\Database\Eloquent\Builder;

class FeedQuery
{
    public function build(): Builder
    {
        $userId = auth()->id();

        return Post::query()
            ->select('posts.*')
            ->with([
                'user',
                'category',
                'media',
            ])
            ->withCount('likes','comments')
            ->withExists([
                'likes as is_liked' => function ($query) use ($userId) {
                    $query->where('user_id', $userId);
                },
            ]);
    }
}