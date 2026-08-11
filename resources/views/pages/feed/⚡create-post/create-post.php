<?php

use App\Services\Post\PostService;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithFileUploads;
use App\Services\LocationService;

new class extends Component
{
    use WithFileUploads;

    public int $categoryId;

    public string $categorySlug;

    public string $categoryName;

    public ?string $content = null;

    public bool $commentsEnabled = true;

    public bool $awaitingLocation = false;

    public bool $waitingForLocation = false;

    public bool $pendingSave = false;

    public array $media = [];

    // public function updatedMedia(): void
    // {
    //     \Log::debug('MEDIA UPDATED', [
    //         'count' => count($this->media),
    //         'media' => collect($this->media)->map(function ($file) {
    //             return [
    //                 'name' => $file?->getClientOriginalName(),
    //                 'mime' => $file?->getMimeType(),
    //                 'size' => $file?->getSize(),
    //             ];
    //         })->toArray(),
    //     ]);
    // }

    public function removeMedia(int $index): void
    {
        unset($this->media[$index]);

        $this->media = array_values($this->media);
    }

    #[On('prepare-create-post')]
    public function prepare(
        int $categoryId,
        string $categorySlug,
        string $categoryName,
    ): void {
        $this->categoryId = $categoryId;
        $this->categorySlug = $categorySlug;
        $this->categoryName = $categoryName;
    }

    public function save(
        PostService $posts,
        LocationService $location
    ): void {

        $this->validate([
            'content' => ['nullable', 'string', 'max:3000'],
            'media.*' => ['nullable', 'file', 'max:51200'],
        ]);

        if (blank($this->content) && empty($this->media)) {

            $this->dispatch(
                'toast',
                type: 'error',
                message: 'Write something or attach a photo/video.',
                duration: 5000,
                position: 'top-right',
                icon: 'fa-exclamation-circle',
            );

            return;
        }

        if ($location->shouldRefresh(auth()->user())) {

            $this->waitingForLocation = true;
            $this->pendingSave = true;

            $this->dispatch('status-toast', [
                'type' => 'loading',
                'title' => 'Checking location',
                'message' => 'Updating your current location...',
                'progress' => 85,
            ]);

            $this->dispatch('upload-location');

            $this->dispatch('request-current-location');

            return;
        }


        $this->performSave($posts);
    }

    #[On('location-updated')]
    public function updateLocation(
        float $latitude,
        float $longitude,
        LocationService $location,
        PostService $posts
    ): void {

        $location->updateUserLocation(
            auth()->user(),
            $latitude,
            $longitude
        );

        $this->dispatch('status-toast', [
            'type' => 'loading',
            'title' => 'Location updated',
            'message' => 'Publishing your post...',
            'progress' => 92,
        ]);

        $this->waitingForLocation = false;

        if ($this->pendingSave) {

            $this->pendingSave = false;

            $this->performSave($posts);
        }
    }

    #[On('location-failed')]
    public function locationFailed(): void
    {
        $this->waitingForLocation = false;
        $this->pendingSave = false;

        $this->dispatch(
            'toast',
            type: 'error',
            message: 'Location permission is required to create a nearby post.',
            duration: 6000,
            position: 'top-right',
            icon: 'fa-location-dot',
        );
    }

    protected function performSave(PostService $posts): void
    {
        $this->dispatch('status-toast', [
            'type' => 'loading',
            'title' => 'Publishing post',
            'message' => 'Saving your post...',
            'progress' => 95,
        ]);

        // \Log::debug('POST SERVICE INPUT', [
        //     'content' => $this->content,
        //     'content_length' => strlen($this->content ?? ''),
        //     'media_count' => count($this->media),
        // ]);

        $post = $posts->create(
            auth()->user(),
            $this->categoryId,
            $this->content,
            $this->commentsEnabled,
            $this->media,
        );

        $post->load([
            'user',
            'category',
            'media',
        ]);

        $this->dispatch(
            'post-created',
            postId: $post->id
        );

        $this->dispatch('status-toast', [
            'type' => 'success',
            'title' => 'Post published',
            'message' => 'Your post is now live.',
            'progress' => 100,
        ]);

        $this->reset([
            'content',
            'media',
        ]);

        $this->dispatch('close-create-post-modal');
    }
};
?>