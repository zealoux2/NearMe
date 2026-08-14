<div
    x-data="{ loading: false, ...feedPage() }"
    x-on:feed-loading.window="loading = true"
    x-on:feed-loaded.window="loading = false"
    class="space-y-5"
>

    @php
        use Illuminate\Support\Facades\Storage;
    @endphp


    {{-- ============================================================
        SKELETON
    ============================================================ --}}
    <div x-show="loading" x-transition.opacity>
        @for ($i = 0; $i < 5; $i++)
            <div class="rounded-3xl bg-white p-5 animate-pulse">

                <div class="flex items-center gap-3">

                    <div class="w-12 h-12 rounded-full bg-gray-200"></div>

                    <div class="flex-1">

                        <div class="h-4 w-32 rounded bg-gray-200"></div>

                        <div class="mt-2 h-3 w-24 rounded bg-gray-100"></div>

                    </div>

                </div>

                <div class="mt-5 h-4 rounded bg-gray-200"></div>

                <div class="mt-3 h-4 rounded bg-gray-200"></div>

                <div class="mt-3 h-4 w-3/4 rounded bg-gray-100"></div>

                <div class="mt-5 h-56 rounded-2xl bg-gray-200"></div>

            </div>
        @endfor
    </div>



    {{-- ====================FEED================================== --}}
    <div x-show="!loading" x-transition.opacity>

        @forelse($posts as $post)
            <article wire:key="post-{{ $post->id }}">
            <div
                class="feed-card rounded-xl border-b my-1 border-gray-200 shadow-sm py-5 px-3 md:p-7 transition-all duration-300"
            >

                {{-- =================HEADER============================ --}}
                <div class="flex items-start justify-between">
                    <div class="flex items-center gap-3">

                        <div class="w-11 h-11 rounded-full avatar-gradient flex items-center justify-center text-white font-semibold text-lg shadow-md">
                            <span>{{ strtoupper(substr($post->user->name, 0, 1)) }}</span>
                        </div>

                        <div>

                            <p class="font-semibold capitalize text-gray-800 text-[16px] leading-tight flex items-center gap-2">

                                {{ $post->user->name }}

                                @if($post->user->id === auth()->id())
                                    <span class="text-[9px] bg-green-50 text-green-500 px-2 py-0.5 rounded-full flex items-center gap-1">
                                        <i class="fas fa-user text-[10px]"></i>
                                        You
                                    </span>
                                @endif

                            </p>


                            <div class="flex items-center gap-1.5 text-xs text-gray-500">
                                <span>
                                    {{ $post->created_at->diffForHumans() }}
                                </span>

                                <span class="w-1 h-1 rounded-full bg-gray-300"></span>

                                <span>
                                    {{ number_format($post->distance, 1) }} km away
                                </span>
                            </div>

                        </div>

                    </div>

                    {{-- More options --}}
                    <button
                        type="button"
                        class="text-gray-400 hover:text-gray-600 transition-all p-1 rounded-full hover:bg-gray-100/60"
                    >
                        <i class="fas fa-ellipsis-h text-lg"></i>
                    </button>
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
                        class="mt-4 overflow-hidden grid gap-1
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
                                    class="w-full rounded-xl"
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


                {{-- ====================LIKE COMPONENT========================== --}}
                <div
                    x-data="postLike({
                        postId: {{ $post->id }},
                        liked: @js((bool) $post->is_liked),
                        count: {{ (int) ($post->likes_count ?? 0) }},
                        commentCount: {{ (int) ($post->comments_count ?? 0) }}
                    })"
                >

                    {{-- =================STATS=========================== --}}
                    <div class="mt-5 flex items-center justify-between text-sm text-gray-600">
                        <div class="flex items-center gap-5">
                            {{-- Likes --}}
                            <div class="flex items-center gap-1.5">
                                <i class="fas fa-heart text-red-400 text-sm"></i>

                                <span
                                    class="font-medium text-gray-700"
                                    x-text="count"
                                ></span>
                            </div>


                            {{-- Comments --}}
                            <div class="flex items-center gap-1.5">
                                <i class="far fa-comment text-gray-500 text-sm"></i>

                                <span class="font-medium text-gray-700">
                                    {{ (int) ($post->comments_count ?? 0) }}
                                </span>
                            </div>
                        </div>


                        {{-- Bookmarks --}}
                        <div class="flex items-center gap-1.5">
                            <i class="far fa-bookmark text-gray-400 text-sm"></i>

                            <span class="text-gray-500 text-xs">
                                23
                            </span>
                        </div>
                    </div>

                    

                    {{-- ====================ACTION BUTTONS======================== --}}
                    <div class="mt-4 pt-3 border-t border-gray-200/70 flex items-center justify-around gap-1">

                        {{-- LIKE --}}
                        <button
                            type="button"
                            @click="toggleLike()"
                            class="icon-btn flex items-center gap-2 px-4 py-1.5 rounded-full hover:bg-gray-100/70 transition-all group"
                            :class="sending ? 'opacity-80' : ''"
                        >

                            <i
                                class="text-lg transition-all duration-150"
                                :class="
                                    liked
                                        ? 'fas fa-heart text-red-500 scale-110'
                                        : 'far fa-heart text-gray-600 group-hover:text-red-400'
                                "
                            ></i>


                            <span
                                class="text-sm font-medium transition-colors"
                                :class="
                                    liked
                                        ? 'text-red-500'
                                        : 'text-gray-600 group-hover:text-gray-800'
                                "
                                x-text="liked ? 'Liked' : 'Like'"
                            ></span>

                        </button>

                        {{-- COMMENT --}}
                        <button
                            type="button"
                            @click="openComments({{ $post->id }})"
                            class="icon-btn flex items-center gap-2 px-4 py-1.5 rounded-full hover:bg-gray-100/70 transition-all group"
                        >
                            <i class="far fa-comment text-lg group-hover:text-blue-400 transition-colors"></i>

                            <span class="text-sm font-medium text-gray-600 group-hover:text-gray-800">
                                Comment
                            </span>
                        </button>
                        

                        {{-- BOOKMARK --}}
                        <button
                            type="button"
                            class="icon-btn flex items-center gap-2 px-4 py-1.5 rounded-full hover:bg-gray-100/70 transition-all group"
                        >
                            <i class="far fa-bookmark text-lg group-hover:text-amber-400 transition-colors"></i>

                            <span class="text-sm font-medium text-gray-600 group-hover:text-gray-800">
                                Save
                            </span>
                        </button>

                    </div>
                        

                </div>

            </div>

        @empty

            <div class="text-center py-20">
                No Posts Found
            </div>

        @endforelse

        <div  x-show="activeCommentsPost !== null" x-cloak
            class="fixed inset-0 z-9999 bg-white"
        >
            <div wire:loading.flex class="flex-col gap-4 py-4">
                <!-- Comment skeleton -->
                @for($i = 0; $i < 3; $i++)
                    <div class="flex gap-3 animate-pulse">

                        <!-- Avatar -->
                        <div class="w-9 h-9 rounded-full bg-gray-200 shrink-0"></div>

                        <div class="flex-1">

                            <!-- Name -->
                            <div class="h-3.5 w-28 bg-gray-200 rounded"></div>

                            <!-- Comment -->
                            <div class="mt-2 h-3 w-full bg-gray-100 rounded"></div>
                            <div class="mt-2 h-3 w-3/4 bg-gray-100 rounded"></div>

                        </div>

                    </div>
                @endfor
            </div>

            <div wire:loading.remove class="h-dvh flex flex-col">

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
                            @if($this->commentsPost)

                                <div class="max-w-2xl mx-auto">

                                    {{-- Selected post --}}
                                    <div>

                                        {{-- Post content --}}
                                        <div class="p-4 md:p-6 border-b border-gray-100">

                                            <div class="flex items-center gap-3">

                                                <div class="w-11 h-11 rounded-full avatar-gradient
                                                            flex items-center justify-center
                                                            text-white font-semibold text-lg">
                                                    {{ strtoupper(substr($this->commentsPost->user->name, 0, 1)) }}
                                                </div>

                                                <div>
                                                    <p class="font-semibold text-gray-800">
                                                        {{ $this->commentsPost->user->name }}
                                                    </p>

                                                    <p class="text-xs text-gray-500">
                                                        {{ $this->commentsPost->created_at->diffForHumans() }}
                                                    </p>
                                                </div>

                                            </div>


                                            @if($this->commentsPost->content)
                                                <div class="mt-2.5 p-4 bg-gray-50/70 rounded-2xl border border-white/40 shadow-inner">
                                                    <p class="text-gray-700 text-[16px] leading-relaxed">
                                                        {{ $this->commentsPost->content }}
                                                    </p>
                                                </div>
                                            @endif


                                            @if($this->commentsPost->media->isNotEmpty())

                                                <div
                                                    class="mt-4 overflow-x-hidden overflow-y-auto grid gap-1
                                                    {{ $this->commentsPost->media->count() > 1
                                                        ? 'grid-cols-2'
                                                        : 'grid-cols-1' }}"
                                                >

                                                    @foreach($this->commentsPost->media as $media)

                                                        @if($media->isImage())

                                                            <img
                                                                src="{{ Storage::url($media->path) }}"
                                                                class="post-image w-full object-cover rounded-xl"
                                                                style="
                                                                    height: {{ $this->commentsPost->media->count() > 1 ? '280px' : '480px' }};
                                                                    max-height: {{ $this->commentsPost->media->count() > 1 ? '280px' : '480px' }};
                                                                "
                                                            >

                                                        @else

                                                            <video
                                                                controls
                                                                class="w-full rounded-2xl"
                                                                style="
                                                                    height: {{ $this->commentsPost->media->count() > 1 ? '280px' : '480px' }};
                                                                    max-height: {{ $this->commentsPost->media->count() > 1 ? '280px' : '480px' }};
                                                                    object-fit: cover;
                                                                "
                                                                poster="{{ $media->thumbnail
                                                                    ? Storage::url($media->thumbnail)
                                                                    : '' }}"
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
                                        <div
                                            id="comments-section"
                                            class="p-4 md:p-6"
                                        >

                                            <livewire:pages::feed.Post-Comments
                                                :post="$this->commentsPost"
                                                :key="'comments-modal-'.$this->commentsPostId"
                                            />

                                        </div>

                                    </div>

                                </div>

                            @endif

                        </div>

                    </template>

                </div>

            </div>
        </div>



        {{-- ===================INFINITE SCROLL============================= --}}
        @if($hasMore)
            <div
                x-data="{
                    observer: null,

                    init() {

                        this.observer = new IntersectionObserver((entries) => {

                            entries.forEach(entry => {

                                if (
                                    entry.isIntersecting &&
                                    !$wire.loading
                                ) {

                                    $wire.loadMore();

                                }

                            });

                        }, {
                            rootMargin: '500px'
                        });

                        this.observer.observe(this.$el);

                    }
                }"
                class="h-2"
            ></div>
        @endif



        {{-- ===================LOAD MORE================================ --}}
        <div
            wire:loading
            wire:target="loadMore"
            class="py-6 flex justify-center"
        >

            <div class="flex gap-3 animate-pulse">

                <!-- Avatar -->
                <div class="w-9 h-9 rounded-full bg-gray-200 shrink-0"></div>

                <div class="flex-1">

                    <!-- Name -->
                    <div class="h-3.5 w-28 bg-gray-200 rounded"></div>

                    <!-- Comment -->
                    <div class="mt-2 h-3 w-full bg-gray-100 rounded"></div>
                    <div class="mt-2 h-3 w-3/4 bg-gray-100 rounded"></div>

                </div>

            </div>

        </div>



        {{-- End --}}
        @if(!$hasMore && count($posts))
            <div class="flex items-center justify-center gap-3 rounded-3xl bg-linear-to-br from-emerald-50/50 to-teal-50/50 py-8 text-center backdrop-blur-sm">
                <i class="fas fa-check-circle text-emerald-400"></i>
                <span class="text-sm text-gray-500">You've reached the end</span>
            </div>
        @endif



        {{-- Create post --}}
        <livewire:pages::feed.create-post />


        {{-- ======================FLOATING CREATE POST BUTTON======================== --}}
        <div
            x-data="{
                opacity: 1,
                scale: 1,
                lastScroll: window.scrollY,

                init() {

                    window.addEventListener('scroll', () => {

                        const current = window.scrollY;

                        if (current > this.lastScroll && current > 100) {

                            this.opacity = 0.15;
                            this.scale = 0.85;

                        } else {

                            this.opacity = 1;
                            this.scale = 1;

                        }

                        this.lastScroll = current;

                    });

                }
            }"
            class="fixed bottom-24 right-5 z-50 transition-all duration-500 ease-out"
            :style="`opacity: ${opacity}; transform: scale(${scale})`"
        >

            <button
                @click="$store.modal.open('create-post')"
                wire:click="openCreatePost"
                class="group relative flex h-16 w-16 items-center justify-center overflow-hidden rounded-full
                    bg-gradient-to-br from-green-500 via-green-600 to-green-700
                    text-white shadow-2xl shadow-green-500/30
                    ring-1 ring-white/20 backdrop-blur-xl
                    transition-all duration-300
                    hover:scale-110 hover:shadow-green-500/50
                    active:scale-95 focus:outline-none focus:ring-4 focus:ring-green-300"
            >

                <span class="absolute -inset-3 rounded-full bg-green-400/30 blur-2xl animate-pulse"></span>

                <span class="absolute h-full w-full rounded-full bg-white/20 scale-0 opacity-0 group-active:scale-[2.2] group-active:opacity-100 transition-all duration-500"></span>

                <span class="absolute inset-0 rounded-full bg-gradient-to-b from-white/25 via-transparent to-transparent"></span>

                <i class="fa-solid fa-plus relative z-10 text-2xl transition-transform duration-300 group-hover:rotate-45"></i>

            </button>

        </div>

    </div>



    {{-- ============================
        ALPINE POST LIKE COMPONENT
    ============================= --}}
    @script
        <script>
            Alpine.data('postLike', (config) => ({
                postId: config.postId,

                liked: config.liked,

                count: config.count,

                commentCount: config.commentCount,

                sending: false,

                queuedState: null,

                init() {
                    window.addEventListener('comment-added', (event) => {
                        if (event.detail.postId === this.postId) {
                            this.commentCount++;
                        }
                    });
                },

                async toggleLike() {
                    this.liked = !this.liked;

                    this.count += this.liked ? 1 : -1;

                    if (this.count < 0) {
                        this.count = 0;
                    }

                    this.queuedState = this.liked;

                    if (this.sending) {
                        return;
                    }

                    await this.syncLike();
                },

                async syncLike() {
                    this.sending = true;

                    try {
                        while (this.queuedState !== null) {

                            const stateToSend = this.queuedState;

                            this.queuedState = null;

                            await this.$wire.setLike(
                                this.postId,
                                stateToSend
                            );
                        }

                    } catch (error) {

                        console.error(
                            'Like request failed:',
                            error
                        );

                        const wasLiked = this.liked;

                        this.liked = !wasLiked;

                        this.count += this.liked ? 1 : -1;

                        if (this.count < 0) {
                            this.count = 0;
                        }

                        this.queuedState = null;

                    } finally {

                        this.sending = false;
                    }
                }
            }));
        </script>
    @endscript


    {{-- ============================
        JS FOR COMMENT
    ============================= --}}
    <script>
        function feedPage() {
            return {
                activeCommentsPost: null,

                openComments(postId) {
                    this.activeCommentsPost = postId;

                    this.$wire.openComments(postId);
                },

                closeComments() {
                    this.activeCommentsPost = null;
                    this.$wire.closeComments();
                }
            };
        }
    </script>
</div>
