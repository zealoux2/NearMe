<?php

use App\Models\Category;
use App\Models\Post;
use App\Services\Feed\FeedService;
use Illuminate\Pagination\Cursor;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\Attributes\Renderless;

new class extends Component
{
    public int $categoryId;

    public string $categorySlug = 'community';

    public string $categoryName = 'Community';

    public int $perPage = 10;

    public array $posts = [];

    public ?string $nextCursor = null;

    public bool $hasMore = true;

    public bool $loading = false;

    public ?int $commentsPostId = null;


    public function mount(): void
    {
        $community = Category::where('slug', 'community')->firstOrFail();

        $this->categoryId = $community->id;
        $this->categorySlug = $community->slug;
        $this->categoryName = $community->name;

        $this->posts = [];

        $this->loadPosts();
    }

    public function hydrate(): void
    {
        foreach ($this->posts as $post) {
            $post->loadCount([
                'likes',
                'comments',
            ]);

            $post->is_liked = $post->likes()
                ->where('user_id', auth()->id())
                ->exists();
        }
    }


    #[On('category-selected')]
    public function changeCategory(
        int $categoryId,
        string $categorySlug,
        string $categoryName
    ): void {

        $this->categoryId = $categoryId;
        $this->categorySlug = $categorySlug;
        $this->categoryName = $categoryName;

        $this->resetFeed();

        $this->loadPosts();

        $this->dispatch('feed-loaded');
    }


    #[On('feed-radius-changed')]
    public function refreshFeed(): void
    {
        $this->resetFeed();

        $this->loadPosts();

        $this->dispatch('feed-loaded');
    }


    public function loadMore(): void
    {
        if (!$this->hasMore || $this->loading) {
            return;
        }

        $this->loadPosts();
    }


    public function loadPosts(): void
    {
        $this->loading = true;

        $cursor = $this->nextCursor
            ? Cursor::fromEncoded($this->nextCursor)
            : null;

        $results = app(FeedService::class)->getFeed(
            auth()->user(),
            $this->categoryId,
            $this->perPage,
            $cursor
        );

        foreach ($results->items() as $post) {
            $this->posts[] = $post;
        }

        $this->nextCursor = optional(
            $results->nextCursor()
        )->encode();

        $this->hasMore = $results->hasMorePages();

        $this->loading = false;

        $this->dispatch('feed-loaded');
    }


    protected function resetFeed(): void
    {
        $this->posts = [];

        $this->nextCursor = null;

        $this->hasMore = true;
    }


    public function openCreatePost(): void
    {
        $this->dispatch(
            'prepare-create-post',
            categoryId: $this->categoryId,
            categorySlug: $this->categorySlug,
            categoryName: $this->categoryName,
        );
    }


    #[On('post-created')]
    public function prependPost(int $postId): void
    {
        $post = Post::query()
            ->with([
                'user',
                'category',
                'media',
            ])
            ->withCount('likes', 'comments')
            ->withExists([
                'likes as is_liked' => fn ($query) =>
                    $query->where('user_id', auth()->id()),
            ])
            ->find($postId);

        if (!$post) {
            return;
        }

        array_unshift($this->posts, $post);
    }

    public function openComments(int $postId): void
    {
        $this->commentsPostId = $postId;
    }

    public function closeComments(): void
    {
        $this->commentsPostId = null;
    }

    public function getCommentsPostProperty(): ?Post
    {
        if (!$this->commentsPostId) {
            return null;
        }

        return collect($this->posts)->firstWhere('id', $this->commentsPostId);
    }

    #[Renderless]
    public function setLike(int $postId, bool $liked): void
    {
        if (! auth()->check()) {
            return;
        }

        $post = Post::find($postId);

        if (! $post) {
            return;
        }

        $userId = auth()->id();

        if ($liked) {
            $post->likes()->firstOrCreate([
                'user_id' => $userId,
            ]);
        } else {
            $post->likes()
                ->where('user_id', $userId)
                ->delete();
        }

        $post->loadCount([
            'likes',
            'comments',
        ]);

        foreach ($this->posts as $index => $feedPost) {
            if ($feedPost->id === $postId) {
                $this->posts[$index]->likes_count = $post->likes_count;
                $this->posts[$index]->comments_count = $post->comments_count;

                $this->posts[$index]->is_liked = $liked;

                break;
            }
        }
    }

    #[On('comment-added')]
    public function refreshCommentCount(int $postId): void
    {
        foreach ($this->posts as $post) {

            $post->loadCount([
                'likes',
                'comments',
            ]);

            $post->is_liked = $post->likes()
                ->where('user_id', auth()->id())
                ->exists();
        }
    }

};
