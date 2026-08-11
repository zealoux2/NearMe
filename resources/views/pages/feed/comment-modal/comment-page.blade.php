<div
    x-show="activeCommentsPost !== null"
    x-cloak
    class="fixed inset-0 z-[9999] bg-white"
>
    <div class="h-dvh flex flex-col">

        <!-- Header -->
        <div class="h-16 shrink-0 border-b flex items-center px-4">
            <button
                type="button"
                @click="closeComments()"
                class="flex items-center gap-2 text-gray-600"
            >
                <i class="fas fa-arrow-left"></i>
                <span>Back</span>
            </button>

            <span class="absolute left-1/2 -translate-x-1/2 font-semibold">
                Comments
            </span>
        </div>

        
        <!-- Content -->
        <div class="flex-1 min-h-0 overflow-y-auto overscroll-contain pb-20">

            <template x-if="activeCommentsPost !== null">

                <div class="max-w-2xl mx-auto">

                    {{-- Selected post --}}
                    @foreach($posts as $post)

                        <template x-if="activeCommentsPost === {{ $post->id }}">

                            <div>
                                {{-- Post content --}}
                                <div class="p-4 md:p-6 border-b border-gray-100">

                                    <div class="flex items-center gap-3">

                                        <div class="w-11 h-11 rounded-full avatar-gradient
                                                    flex items-center justify-center
                                                    text-white font-semibold text-lg">
                                            {{ strtoupper(substr($post->user->name, 0, 1)) }}
                                        </div>

                                        <div>
                                            <p class="font-semibold text-gray-800">
                                                {{ $post->user->name }}
                                            </p>

                                            <p class="text-xs text-gray-500">
                                                {{ $post->created_at->diffForHumans() }}
                                            </p>
                                        </div>

                                    </div>


                                    {{-- ======================POST TEXT============================== --}}
                                    @if($post->content)
                                        <div class="mt-2.5 p-4 bg-gray-50/70 rounded-2xl border border-white/40 shadow-inner">
                                            <p class="text-gray-700 text-[16px] leading-relaxed">
                                                {{ $post->content }}
                                            </p>
                                        </div>
                                    @endif

                                    {{-- ====================MEDIA========================== --}}
                                    @if($post->media->isNotEmpty())
                                        <div
                                            class="mt-4 overflow-x-hidden overflow-y-auto grid gap-1
                                            {{ $post->media->count() > 1 ? 'grid-cols-2' : 'grid-cols-1' }}"
                                        >

                                            @foreach($post->media as $media)
                                                @if($media->isImage())
                                                    <img
                                                        src="{{ Storage::url($media->path) }}"
                                                        class="post-image w-full object-cover rounded-xl"
                                                        style="
                                                            height: {{ $post->media->count() > 1 ? '280px' : '480px' }};
                                                            max-height: {{ $post->media->count() > 1 ? '280px' : '480px' }};
                                                        "
                                                    >
                                                @else
                                                    <video
                                                        controls
                                                        class="w-full rounded-2xl"
                                                        style="
                                                            height: {{ $post->media->count() > 1 ? '280px' : '480px' }};
                                                            max-height: {{ $post->media->count() > 1 ? '280px' : '480px' }};
                                                            object-fit: cover;
                                                        "
                                                        poster="{{ $media->thumbnail ? Storage::url($media->thumbnail) : '' }}"
                                                    >

                                                        <source
                                                            src="{{ Storage::url($media->path) }}"
                                                            type="{{ $media->mime_type }}"
                                                        >

                                                    </video>
                                                @endif
                                            @endforeach

                                        </div>
                                    @endif

                                </div>


                                {{-- Comments --}}
                                <div id="comments-section" class="p-4 md:p-6">
                                    <livewire:pages::feed.Post-Comments
                                        :post="$post"
                                        :key="'comments-'.$post->id"
                                    />
                                </div>

                            </div>

                        </template>

                    @endforeach

                </div>

            </template>

        </div>

    </div>
</div>