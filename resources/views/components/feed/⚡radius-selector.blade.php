<?php

use Livewire\Component;

new class extends Component
{
    public $radius;

    public function mount(): void
    {
        $this->radius = auth()->user()->feed_radius;
    }

    public function save($radius): void
    {
        $this->dispatch('feed-loading');

        auth()->user()->update([
            'feed_radius' => $radius,
        ]);

        $this->radius = $radius;

        $this->dispatch('feed-radius-changed');
    }
};

?>

<div class="relative">
    <i class="fa-solid fa-location-dot absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-green-600"></i>

    <select
        wire:model.live="radius"
        wire:change="save($event.target.value)"
        class="appearance-none rounded-full border border-gray-200 bg-white py-2 pl-10 pr-10 text-sm font-medium shadow-sm transition hover:border-green-500 focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-200"
    >
        @foreach ([0.2, 1, 3, 5, 10] as $km)
            <option value="{{ $km }}">{{ $km }} km radius</option>
        @endforeach
    </select>

    <svg xmlns="http://www.w3.org/2000/svg"
        class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-500"
        fill="none"
        viewBox="0 0 24 24"
        stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M19 9l-7 7-7-7"/>
    </svg>
</div>