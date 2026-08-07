<?php

use App\Models\Category;
use App\Models\Post;
use App\Services\Feed\FeedService;
use Illuminate\Pagination\Cursor;
use Livewire\Attributes\On;
use Livewire\Component;
use Illuminate\Support\Collection;

new class extends Component
{
    public int $categoryId;

    public string $categorySlug = 'community';

    public string $categoryName = 'Community';

    public int $perPage = 10;

    public Collection $posts;

    public ?string $nextCursor = null;

    public bool $hasMore = true;

    public bool $loading = false;

    public function mount(): void
    {
        
        $community = Category::where('slug', 'community')->firstOrFail();

        $this->categoryId = $community->id;
        $this->categorySlug = $community->slug;
        $this->categoryName = $community->name;

        $this->posts = collect();

        $this->loadPosts();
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

        $results = app(FeedService::class)
            ->getFeed(
                auth()->user(),
                $this->categoryId,
                $this->perPage,
                $cursor
            );

        foreach ($results->items() as $post) {
            $this->posts->push($post);
        }

        $this->nextCursor = optional($results->nextCursor())->encode();

        $this->hasMore = $results->hasMorePages();

        $this->loading = false;

        $this->dispatch('feed-loaded');
    }

    protected function resetFeed(): void
    {
        $this->posts = collect();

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
        $post = Post::with([
            'user',
            'category',
            'media',
        ])->find($postId);

        if (! $post) {
            return;
        }

        $this->posts->prepend($post);
    }

};