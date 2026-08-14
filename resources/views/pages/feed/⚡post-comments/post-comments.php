<?php

use App\Models\Post;
use Illuminate\Support\Collection;
use Livewire\Component;
use Livewire\Attributes\On;

new class extends Component
{
    public Post $post;

    public string $comment = '';

    public Collection $comments;

    public ?int $replyingTo = null;

    public string $replyContent = '';


    public function mount(Post $post): void
    {
        $this->post = $post;

        $this->refreshComments();
    }


    #[On('refresh-comments')]
    public function refreshComments(): void
    {
        $this->comments = $this->post->comments()
            ->where('is_active', true)
            ->whereNull('parent_id')
            ->with([
                'user',
                'replies' => fn ($query) => $query
                    ->where('is_active', true)
                    ->with('user')
                    ->latest(),
            ])
            ->get();
    }


    public function addComment(): void
    {
        if (!auth()->check()) {
            return;
        }

        $this->validate([
            'comment' => [
                'required',
                'string',
                'max:2000',
            ],
        ]);

        $comment = $this->post->comments()->create([
            'user_id' => auth()->id(),
            'comment' => trim($this->comment),
            'is_active' => true,
        ]);

        $comment->load('user');

        $this->comments->prepend($comment);

        $this->dispatch(
            'comment-added',
            postId: $this->post->id
        );

        $this->reset('comment');
    }


    public function addReply(int $commentId): void
    {
        if (!auth()->check()) {
            return;
        }

        $this->validate([
            'replyContent' => [
                'required',
                'string',
                'max:2000',
            ],
        ]);

        $parent = $this->comments->firstWhere('id', $commentId);

        if (!$parent) {
            return;
        }

        $reply = $this->post->comments()->create([
            'user_id' => auth()->id(),
            'parent_id' => $parent->id,
            'comment' => trim($this->replyContent),
            'is_active' => true,
        ]);

        $reply->load('user');

        $parent->replies->prepend($reply);

        $this->replyingTo = null;

        $this->dispatch(
            'comment-added',
            postId: $this->post->id
        );

        $this->reset('replyContent');
    }


    public function startReply(int $commentId): void
    {
        $this->replyingTo = $commentId;
    }


    public function cancelReply(): void
    {
        $this->replyingTo = null;
        $this->replyContent = '';
    }
};