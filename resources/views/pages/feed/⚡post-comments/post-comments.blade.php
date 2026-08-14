<div class="space-y-4">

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

    {{-- Comments --}}
    <div wire:loading.remove class="space-y-0">

        @forelse($comments as $comment)

            <div class="flex items-start gap-1 mt-5">

                {{-- Avatar --}}
                <img
                    src="{{ $comment->user->profile_picture
                        ? Storage::url($comment->user->profile_picture)
                        : asset(
                            $comment->user->gender === 'Female'
                                ? 'images/profile/default_female.png'
                                : 'images/profile/default_male.png'
                        ) }}"
                    class="w-11 h-11 rounded-full object-cover shrink-0 mt-1"
                    alt="{{ auth()->user()->name }}"
                >

                {{-- Comment --}}
                <div class="flex-1 min-w-0">

                    <div class="inline-block bg-gray-100 rounded-xl px-4 py-2.5">

                        <p class="text-sm font-semibold text-gray-800 flex gap-1">
                            {{ $comment->user->name }}

                            @if($comment->user_id === auth()->id())
                                <span class="text-[9px] bg-green-50 text-green-500 px-2 py-0.5 rounded-full flex items-center gap-1">
                                    <i class="fas fa-user text-[10px]"></i>
                                    You
                                </span>
                            @else
                                <span class="text-[9px] bg-blue-50 text-blue-500 px-2 py-0.5 rounded-full flex items-center gap-1">
                                    <i class="fas fa-user text-[10px]"></i>
                                    Authour
                                </span>
                            @endif
                        </p>

                        <p class="text-[15px] text-gray-700 word-wrap">
                            {{ $comment->comment }}
                        </p>

                    </div>

                    <div class="flex items-center gap-4 mt-1 px-2">

                        <span class="text-[11px] text-gray-400">
                            {{ $comment->created_at->diffForHumans() }}
                        </span>

                        <button
                            type="button"
                            class="text-[11px] font-medium text-gray-500 hover:text-green-600"
                        >
                            Like
                        </button>

                        <button
                            type="button"
                            wire:click="startReply({{ $comment->id }})"
                            class="text-[11px] font-medium text-gray-500 hover:text-green-600"
                        >
                            Reply
                        </button>
                    </div>

                    @if($replyingTo === $comment->id)
                        <div class="mt-2 flex items-center gap-2">

                            <input
                                type="text"
                                wire:model="replyContent"
                                wire:keydown.enter="addReply({{ $comment->id }})"
                                placeholder="Replying to {{$comment->user->name}}"
                                class="flex-1 rounded-full bg-gray-100 border border-transparent px-4 py-2 text-[16px] focus:bg-white focus:border-green-500 focus:outline-none"
                            >

                            <button
                                type="button"
                                wire:click="addReply({{ $comment->id }})"
                                class="w-9 h-9 rounded-full bg-green-600 text-white flex items-center justify-center"
                            >
                                <i class="fas fa-paper-plane text-xs"></i>
                            </button>

                            <!-- <button
                                type="button"
                                wire:click="cancelReply"
                                class="text-xs text-gray-400 hover:text-gray-600"
                            >
                                Cancel
                            </button> -->

                        </div>
                    @endif

                </div>

            </div>

            @if($comment->replies->isNotEmpty())
                <div class="ml-14 mb-5" x-data="{ open:false }">
                    <button class="text-sm mt-1" @click="open = !open">
                        View {{ $comment->replies->count() }} replies <i class="fa-solid fa-angle-down"></i>
                    </button>
                    <div x-show="open" class="mt-3 space-y-3">

                        @foreach($comment->replies as $reply)

                            <div class="flex items-start gap-3">

                                {{-- Reply avatar --}}
                                <img
                                    src="{{ $reply->user->profile_picture
                                        ? Storage::url($reply->user->profile_picture)
                                        : asset(
                                            $reply->user->gender === 'Female'
                                                ? 'images/profile/default_female.png'
                                                : 'images/profile/default_male.png'
                                        ) }}"
                                    class="w-8 h-8 rounded-full object-cover shrink-0 mt-1"
                                    alt="{{ auth()->user()->name }}"
                                >
                                
                                {{-- Reply content --}}
                                <div class="min-w-0">

                                    <div class="inline-block bg-gray-100 rounded-2xl px-3.5 py-2">

                                        <p class="text-xs font-semibold text-gray-800">
                                            {{ $reply->user->name }}

                                            @if($reply->user_id === auth()->id())
                                                <span class="text-[9px] bg-green-50 text-green-500 px-2 py-0.5 rounded-full">
                                                    You
                                                </span>
                                            @endif
                                        </p>

                                        <p class="text-sm text-gray-700 break-words">
                                            {{ $reply->comment }}
                                        </p>

                                    </div>

                                    <div class="flex items-center gap-4 mt-1 px-2">

                                        <span class="text-[11px] text-gray-400">
                                            {{ $reply->created_at->diffForHumans() }}
                                        </span>

                                        <button
                                            type="button"
                                            class="text-[11px] font-medium text-gray-500 hover:text-green-600"
                                        >
                                            Like
                                        </button>

                                    </div>

                                </div>

                            </div>

                        @endforeach

                    </div>
                </div>
            @endif
        @empty

            <div class="py-6 text-center text-sm text-gray-400">
                No comments yet.
            </div>

        @endforelse

    </div>


    {{-- Add comment Form --}}
    <div class="fixed bottom-0 left-0 px-3 py-4 w-full bg-white border-t border-gray-100">
        <form
            wire:submit="addComment"
            class="flex items-center gap-1"
        >

            <img
                src="{{ auth()->user()->profile_picture
                    ? Storage::url(auth()->user()->profile_picture)
                    : asset(
                        auth()->user()->gender === 'Female'
                            ? 'images/profile/default_female.png'
                            : 'images/profile/default_male.png'
                    ) }}"
                class="w-9 h-9 rounded-full object-cover shrink-0"
                alt="{{ auth()->user()->name }}"
            >

            <div class="flex-1 relative">

                <input
                    type="text"
                    wire:model="comment"
                    placeholder="Comment as {{ auth()->user()->name }}"
                    maxlength="2000"
                    class="w-full rounded-full bg-gray-100
                        border border-transparent
                        px-4 py-2.5 pr-12 text-base
                      text-gray-700
                        placeholder-gray-400
                        focus:bg-white
                        focus:border-green-500
                        focus:outline-none
                        transition"
                >

                <button
                    type="submit"
                    wire:loading.attr="disabled"
                    wire:target="addComment"
                    class="absolute right-1 top-1/2
                        -translate-y-1/2
                        w-9 h-9 rounded-full
                        bg-green-600 text-white
                        flex items-center justify-center
                        hover:bg-green-700
                        transition
                        disabled:opacity-50"
                >

                    <i
                        wire:loading.remove
                        wire:target="addComment"
                        class="fas fa-paper-plane text-xs"
                    ></i>

                    <i
                        wire:loading
                        wire:target="addComment"
                        class="fas fa-spinner fa-spin text-xs"
                    ></i>

                </button>

            </div>

        </form>
    </div>

    @error('comment')
        <p class="text-xs text-red-500 px-12">
            {{ $message }}
        </p>
    @enderror

</div>