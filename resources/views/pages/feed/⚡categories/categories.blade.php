<div x-data="{ active: 'community', select(slug) { this.active = slug; } }">

    <div class="flex gap-3 overflow-x-auto">
        @foreach ($this->categories as $category)
            <button wire:key="category-{{ $category->id }}"
            @click="active='{{ $category->slug }}'; window.dispatchEvent(new CustomEvent('feed-loading')); $wire.select('{{ $category->slug }}');" 
            :class="active == '{{ $category->slug }}'
            ? 'border-green-600 bg-green-50 text-green-500'
            : 'bg-white' " :style="active == '{{ $category->slug }}'
            ? ''
            : 'border-color: {{ $category->bgcolor }}; color: {{ $category->textColor }};'"
                class="w-[4.8rem] h-20 shrink-0 rounded-2xl border transition duration-150 flex flex-col items-center justify-center font-semibold">

                <i class="{{ $category->icon }}"></i>

                <span class="mt-2 text-xs">
                    {{ $category->name }}
                </span>

                <span class="text-xs text-gray-400">
                    --
                </span>

            </button>
        @endforeach
    </div>

</div>