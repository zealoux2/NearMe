
<style>
    /* custom overlay & modal entry – bottom sheet style */
    .modal-overlay {
        background: rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(3px);
        -webkit-backdrop-filter: blur(3px);
        transition: opacity 0.25s ease;
    }

    .modal-sheet {
        transition: transform 0.35s cubic-bezier(0.32, 0.72, 0, 1);
        transform: translateY(100%);
    }

    .modal-sheet.open {
        transform: translateY(0);
    }

    /* prevent body scroll when modal is active (handled by JS) */
    body.no-scroll {
        overflow: hidden;
    }

    /* nice touch for the avatar placeholder */
    .avatar-ring {
        box-shadow: 0 0 0 2px white, 0 0 0 4px #e5e7eb;
    }

    /* textarea subtle */
    .post-textarea {
        resize: none;
        min-height: 100px;
        line-height: 1.6;
    }

    .post-textarea:focus {
        outline: none;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2);
    }

    /* attachment icons */
    .attach-btn {
        transition: background 0.15s ease;
    }

    .attach-btn:active {
        background: #e5e7eb;
        transform: scale(0.94);
    }

    /* bottom sheet handle */
    .handle-bar {
        width: 40px;
        height: 4px;
        border-radius: 4px;
        background: #d1d5db;
        margin: 0 auto;
    }

    /* responsive fine-tune */
    @media (max-width: 480px) {
        .modal-sheet {
            border-radius: 24px 24px 0 0;
        }
    }
</style>

<!-- ========== MODAL (bottom sheet) ========== -->
<div x-data="{}" x-cloak class="fixed inset-0 z-50 flex items-end justify-center pointer-events-none">
    
    <div
        x-show="$store.modal.isOpen('create-post')"
        x-transition.opacity
        class="fixed inset-0 z-40 bg-black/50"
        @click="$store.modal.close()"
    ></div>

    <div x-show="$store.modal.isOpen('create-post')" x-transition
        class="relative w-full max-w-lg bg-white rounded-t-3xl shadow-2xl pointer-events-auto modal-sheet overflow-hidden transition-transform duration-300 ease-out">
        
        <div class="flex justify-center pt-3 pb-1">
            <div class="handle-bar"></div>
        </div>

        <!-- header -->
        <div class="flex items-center justify-between px-5 pt-1 pb-2 border-b border-gray-100">
            <h2 class="text-lg font-semibold text-gray-800 tracking-tight">Create post</h2>
            <button id="closeModalBtn"
                class="w-8 h-8 rounded-full bg-gray-100 hover:bg-gray-200 text-gray-500 flex items-center justify-center transition-colors">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <!-- user info + textarea -->
        <div class="px-5 pt-4 pb-2">
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-indigo-200 to-purple-200 flex items-center justify-center text-indigo-700 font-semibold text-sm avatar-ring flex-shrink-0">
                    ME
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="font-medium text-gray-800 text-sm">Your name</span>
                        <span
                            class="text-xs bg-gray-100 text-gray-600 px-2 py-0.5 rounded-full flex items-center gap-1">
                            <i class="fas fa-globe-americas text-[10px]"></i> Public
                        </span>
                    </div>
                    <!-- textarea -->
                    <textarea wire:model.live="content" class="post-textarea w-full mt-1 bg-transparent border-0 focus:ring-0 text-gray-700 placeholder-gray-400 text-sm p-0"
                        placeholder="What's on your mind, friend?" rows="5">
                    </textarea>

                    
                    @error('content')
                        <p class="mt-2 text-sm text-red-500">
                            {{ $message }}
                        </p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- attachment options (modern, organised) -->
        <div class="px-5 pb-2 flex flex-wrap items-center gap-1 border-y border-gray-100/80 py-2 my-1">
            <span class="text-xs font-medium text-gray-400 mr-1 hidden sm:inline">Add to post</span>
            <button
                class="attach-btn flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-gray-50 text-gray-600 text-sm hover:bg-gray-100 transition-colors">
                <i class="fas fa-image text-indigo-500 text-sm"></i> Photo
            </button>
            <button
                class="attach-btn flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-gray-50 text-gray-600 text-sm hover:bg-gray-100 transition-colors">
                <i class="fas fa-video text-pink-500 text-sm"></i> Video
            </button>
            <button
                class="attach-btn flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-gray-50 text-gray-600 text-sm hover:bg-gray-100 transition-colors">
                <i class="fas fa-smile text-yellow-500 text-sm"></i> Emoji
            </button>
            <button
                class="attach-btn flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-gray-50 text-gray-600 text-sm hover:bg-gray-100 transition-colors ml-auto">
                <i class="fas fa-ellipsis-h text-gray-400 text-xs"></i>
            </button>
        </div>

        <!-- post action buttons (organised) -->
        <div class="px-5 py-4 flex items-center gap-3">
            <button
                wire:click="save"
                wire:loading.attr="disabled"
                class="px-8 py-3 rounded-xl bg-green-600 text-white"
            >
                <span wire:loading.remove wire:target="save">
                    Publish
                </span>

                <span wire:loading wire:target="save">
                    Publishing...
                </span>
            </button>
            <button
                class="w-12 h-11 flex items-center justify-center rounded-xl border border-gray-200 text-gray-500 hover:bg-gray-50 transition-colors">
                <i class="far fa-calendar-alt"></i>
            </button>
            <button
                class="w-12 h-11 flex items-center justify-center rounded-xl border border-gray-200 text-gray-500 hover:bg-gray-50 transition-colors">
                <i class="fas fa-map-pin"></i>
            </button>
        </div>

        <!-- tiny extra hint (optional) -->
        <div class="text-center text-[10px] text-gray-300 pb-4 pt-0">
            <i class="fas fa-lock-open text-[9px] mr-1"></i> visible to everyone
        </div>
    </div>
</div>

