<?php

use App\Models\Post;
use Illuminate\Support\Collection;
use Livewire\Component;

new class extends Component
{
    public Post $post;

    public string $comment = '';

    public Collection $comments;

    public function mount(Post $post): void
    {
        $this->post = $post;

        $this->comments = $post->comments()
        ->where('is_active', true)
        ->with('user')
        ->get();
    }

    public function addComment(): void
    {
        if (! auth()->check()) {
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
        
        $this->dispatch('comment-added', postId: $this->post->id);

        $this->reset('comment');
    }
};