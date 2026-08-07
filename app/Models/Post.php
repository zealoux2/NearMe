<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[UseFactory]
#[Fillable([
    'content',
    'user_id',
    'category_id',
    'latitude',
    'longitude',
    'display_name',
    'visibility',
    'comments_enabled',
    'is_active',
])]
class Post extends Model
{
    /**
     * The user who created the post.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * The category the post belongs to.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
 
    /**
     * Images attached to the post.
     */
    public function media(): HasMany
    {
        return $this->hasMany(PostMedia::class)
            ->orderBy('sort_order');
    }

    /**
     * Comments on the post.
     */
    public function comments(): HasMany
    {
        return $this->hasMany(PostComment::class);
    }

    /**
     * Likes on the post.
     */
    public function likes(): HasMany
    {
        return $this->hasMany(PostLike::class);
    }

    /**
     * Bookmarks for the post.
     */
    public function bookmarks(): HasMany
    {
        return $this->hasMany(PostBookmark::class);
    }

    /**
     * Reports for the post.
     */
    public function reports(): HasMany
    {
        return $this->hasMany(PostReport::class);
    }
}