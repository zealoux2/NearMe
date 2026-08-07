<?php

namespace App\Services\Post;

use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use App\Models\PostMedia;
use Illuminate\Support\Facades\Storage;

class PostService
{
    public function create(
        User $user,
        int $categoryId,
        ?string $content,
        bool $commentsEnabled = true,
        array $media = []
    ): Post {

        return DB::transaction(function () use (
            $user,
            $categoryId,
            $content,
            $commentsEnabled,
            $media
        ) {

            $post = Post::create([

                'user_id' => $user->id,

                'category_id' => $categoryId,

                'content' => trim($content),

                'latitude' => $user->latitude,

                'longitude' => $user->longitude,

                'display_name' => $user->display_name,

                'comments_enabled' => $commentsEnabled,

                'is_active' => true,

            ]);

            foreach ($media as $index => $file) {

                if (! $file) {
                    continue;
                }

                $type = str_starts_with($file->getMimeType(), 'image/')
                    ? 'image'
                    : 'video';

                $path = $file->store('posts', 'public');

                PostMedia::create([
                    'post_id' => $post->id,
                    'type' => $type,
                    'path' => $path,
                    'mime_type' => $file->getMimeType(),
                    'size' => $file->getSize(),
                    'sort_order' => $index,
                ]);
            }

            return $post;

        });

    }
}