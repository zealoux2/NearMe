<div
    x-data="{
        content: '',
        previews: [],

        uploading: false,
        uploadCount: 0,
        uploadProgress: 0,

        postRequested: false,
        saveStarted: false,

        previewFiles(event) {

            this.previews.forEach(preview => {
                if (preview.url) {
                    URL.revokeObjectURL(preview.url);
                }
            });

            this.previews = [];

            Array.from(event.target.files).forEach(file => {

                this.previews.push({
                    url: URL.createObjectURL(file),
                    type: file.type,
                    name: file.name,
                    size: file.size
                });

            });
        },

        removePreview(index) {

            if (this.previews[index]?.url) {
                URL.revokeObjectURL(this.previews[index].url);
            }

            this.previews.splice(index, 1);

            $wire.removeMedia(index);

        },

        hasPostContent() {

            return (
                this.content.trim() !== '' ||
                this.previews.length > 0
            );
        },

        async submitPost() {

            if (this.postRequested || this.saveStarted) {
                return;
            }

            if (!this.hasPostContent()) {
                return;
            }

            /*
             * Prevent double clicking.
             */
            this.postRequested = true;

            /*
             * Sync the text immediately.
             */
            $wire.set('content', this.content);

            /*
             * Close the modal immediately.
             */
            $store.modal.close();

            /*
             * If media is still uploading, wait for Livewire.
             */
            if (this.uploading || this.uploadCount > 0) {

                this.showUploadToast();

                return;
            }

            this.startSave();
        },

        showUploadToast() {

            this.uploadProgress = 0;

            $dispatch('status-toast', {
                type: 'loading',
                title: 'Uploading media',
                message: 'Uploading your photos and videos...',
                progress: 0
            });
        },

        updateUploadToast() {

            $dispatch('status-toast', {
                type: 'loading',
                title: 'Uploading media',
                message: `Uploading your photos and videos... ${this.uploadProgress}%`,
                progress: this.uploadProgress
            });
        },

        startSave() {

            if (this.saveStarted) {
                return;
            }

            this.saveStarted = true;

            /*
             * Give Livewire one moment to finish
             * syncing the final upload state.
             */
            setTimeout(() => {

                $wire.save();

            }, 150);
        },

        resetComposer() {

            this.content = '';

            this.previews.forEach(preview => {

                if (preview.url) {
                    URL.revokeObjectURL(preview.url);
                }

            });

            this.previews = [];

            this.uploading = false;
            this.uploadCount = 0;
            this.uploadProgress = 0;

            this.postRequested = false;
            this.saveStarted = false;
        }
    }"

    x-cloak

    x-on:livewire-upload-start.window="
        uploadCount++;

        uploading = true;

        if (postRequested) {
            showUploadToast();
        }
    "


    x-on:livewire-upload-progress.window="
        uploadProgress = $event.detail.progress;

        if (postRequested) {
            updateUploadToast();
        }
    "

    x-on:livewire-upload-finish.window="

        uploadCount--;

        if (uploadCount < 0) {
            uploadCount = 0;
        }

        /*
         * All selected files have finished uploading.
         */
        if (uploadCount === 0) {

            uploading = false;
            uploadProgress = 100;

            if (postRequested && !saveStarted) {

                $dispatch('status-toast', {
                    type: 'loading',
                    title: 'Uploading complete',
                    message: 'Preparing your post...',
                    progress: 80
                });

                setTimeout(() => {

                    startSave();

                }, 250);
            }
        }
    "

    

    x-on:livewire-upload-error.window="

        uploadCount = 0;
        uploading = false;
        postRequested = false;
        saveStarted = false;

        $dispatch('status-toast', {
            type: 'error',
            title: 'Upload failed',
            message: 'We could not upload your media. Please try again.',
            progress: 0
        });
    "


    x-on:livewire-upload-cancel.window="

        uploadCount = 0;
        uploading = false;
        postRequested = false;
        saveStarted = false;
    "

    x-on:close-create-post-modal.window="
        $store.modal.close();
        resetComposer();
    "
>


    <div
        x-show="$store.modal.isOpen('create-post')"

        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="translate-y-full opacity-0"
        x-transition:enter-end="translate-y-0 opacity-100"

        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="translate-y-0 opacity-100"
        x-transition:leave-end="translate-y-full opacity-0"

        class="fixed inset-x-0 bottom-0 z-[999] bg-white rounded-t shadow-2xl h-full overflow-y-auto"

        @click.away="$store.modal.close()"
    >

        <div class="relative w-full p-3">

            <!-- Drag Handle -->

            <div class="flex justify-center pt-3 pb-1">

                <div class="w-10 h-1 rounded-full bg-gray-300"></div>

            </div>


            <!-- Header -->

            <div class="flex items-center justify-between px-5 pt-1 pb-2 border-b border-gray-100">

                <h2 class="text-lg font-semibold text-gray-800 tracking-tight">
                    Create Post
                </h2>

                <button
                    type="button"
                    @click="$store.modal.close()"
                    class="w-8 h-8 rounded-full bg-gray-100 hover:bg-gray-200 text-gray-500 flex items-center justify-center transition-colors"
                >
                    <i class="fas fa-times"></i>
                </button>

            </div>


            <!-- User -->

            <div class="px-4 pt-4 pb-2">

                <div class="flex items-center gap-3">

                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-indigo-200 to-purple-200 flex items-center justify-center text-indigo-700 font-semibold text-sm avatar-ring flex-shrink-0">
                        ME
                    </div>

                    <div class="flex-1 min-w-0">

                        <div class="flex items-center gap-2 flex-wrap">

                            <span class="font-medium text-gray-800 text-sm">
                                {{ auth()->user()->name ?? 'Your name' }}
                            </span>

                            <span class="text-xs bg-gray-100 text-gray-600 px-2 py-0.5 rounded-full flex items-center gap-1">

                                <i class="fas fa-globe-americas text-[10px]"></i>

                                Community

                            </span>

                        </div>

                    </div>

                </div>

            </div>


            <!-- Textarea -->

            <textarea
                x-model="content"

                x-init="
                    $nextTick(() => {
                        $el.style.height = 'auto';
                        $el.style.height = $el.scrollHeight + 'px';
                    })
                "

                @input="
                    $el.style.height = 'auto';
                    $el.style.height = $el.scrollHeight + 'px';
                "

                placeholder="What's on your mind, friend?"

                class="post-textarea w-full p-3 mt-1 bg-transparent border-none text-base resize-none overflow-hidden"

                style="min-height:100px; line-height:1.6;"
            ></textarea>


            <!-- Media previews -->
            <template x-if="previews.length">
                <div class="px-4 pb-4">

                    <div
                        class="grid gap-3"
                        :class="previews.length > 1 ? 'grid-cols-2' : 'grid-cols-1'"
                    >
                        <template
                            x-for="(preview, index) in previews"
                            :key="index"
                        >

                            <div class="relative rounded-xl overflow-hidden border bg-gray-100">

                                <template x-if="preview.type.startsWith('image/')">

                                    <img
                                        :src="preview.url"
                                        class="w-full h-48 object-cover"
                                    >

                                </template>


                                <template x-if="preview.type.startsWith('video/')">

                                    <video
                                        :src="preview.url"
                                        controls
                                        preload="metadata"
                                        class="w-full h-48 object-cover"
                                    ></video>

                                </template>


                                <button
                                    type="button"

                                    @click="removePreview(index)"

                                    class="absolute top-2 right-2 w-8 h-8 rounded-full bg-black/60 text-white hover:bg-red-600 transition"
                                >

                                    <i class="fas fa-times"></i>

                                </button>

                            </div>

                        </template>

                    </div>

                </div>
            </template>


            <!-- Validation -->
            @error('content')
                <p class="mt-2 text-sm text-red-500 px-5">
                    {{ $message }}
                </p>
            @enderror


            <!-- Bottom controls -->
            <div class="fixed bottom-0 left-0 w-full bg-white border-t border-gray-100">
                <!-- File Input -->
                <input
                    type="file"
                    x-ref="media"
                    wire:model="media"
                    @change="previewFiles($event)"
                    multiple
                    accept="image/*,video/*"
                    class="hidden"
                >


                <!-- Attachments -->
                <div class="px-5 pb-2 flex flex-wrap items-center gap-1 border-y border-gray-100/80 py-2 my-1">

                    <span class="text-xs font-medium text-gray-400 mr-1 hidden sm:inline">
                        Add to post
                    </span>


                    <button
                        type="button"

                        @click="$refs.media.click()"

                        class="attach-btn flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-gray-50 text-gray-600 text-sm hover:bg-gray-100 transition-colors"
                    >

                        <i class="fas fa-image text-indigo-500 text-sm"></i>

                        Photo

                    </button>


                    <button
                        type="button"

                        @click="$refs.media.click()"

                        class="attach-btn flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-gray-50 text-gray-600 text-sm hover:bg-gray-100 transition-colors"
                    >

                        <i class="fas fa-video text-pink-500 text-sm"></i>

                        Video

                    </button>

                </div>


                <!-- Action buttons -->
                <div class="px-5 py-4 flex items-center gap-3">

                    <button
                        type="button"

                        @click="$store.modal.close()"

                        :disabled="postRequested"

                        class="flex-1 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded-xl text-sm transition-colors disabled:opacity-50"
                    >

                        Cancel

                    </button>


                    <button
                        type="button"

                        @click="submitPost()"

                        :disabled="
                            postRequested ||
                            (content.trim() === '' && previews.length === 0)
                        "

                        :class="
                            postRequested
                                ? 'bg-blue-500 text-white cursor-wait'
                                : (
                                    content.trim() === '' && previews.length === 0
                                        ? 'bg-gray-300 text-gray-500 cursor-not-allowed'
                                        : 'bg-green-600 hover:bg-emerald-600 text-white cursor-pointer'
                                )
                        "

                        class="flex-1 py-2.5 font-medium rounded-xl text-sm shadow-sm transition-all duration-200 flex items-center justify-center gap-2"
                    >

                        <template x-if="postRequested">

                            <span class="flex items-center gap-2">

                                <i class="fas fa-spinner fa-spin text-xs"></i>

                                Posting...

                            </span>

                        </template>


                        <template x-if="!postRequested">

                            <span class="flex items-center gap-2">

                                <i class="fas fa-pen-fancy text-xs"></i>

                                Post

                            </span>

                        </template>

                    </button>

                </div>


                <!-- Footer -->

                <div class="text-center text-[10px] text-gray-300 pb-4 pt-0">

                    <i class="fas fa-lock-open text-[9px] mr-1"></i>

                    visible to everyone

                </div>

            </div>

        </div>

    </div>


    <!-- Styles -->
    <style>

        .avatar-ring {
            box-shadow: 0 0 0 2px white, 0 0 0 4px #e5e7eb;
        }

        .post-textarea:focus {
            outline: none;
        }

        .attach-btn {
            transition: background 0.15s ease;
        }

        .attach-btn:active {
            background: #e5e7eb;
            transform: scale(0.94);
        }

        @media (max-width: 480px) {

            .rounded-t-3xl {
                border-radius: 24px 24px 0 0;
            }

        }

    </style>


    <!-- Geolocation -->
    <script>
        window.addEventListener('request-current-location', () => {

            if (!navigator.geolocation) {

                Livewire.dispatch('location-failed');

                return;
            }

            navigator.geolocation.getCurrentPosition(

                (position) => {

                    Livewire.dispatch('location-updated', {
                        latitude: position.coords.latitude,
                        longitude: position.coords.longitude
                    });

                },

                () => {

                    Livewire.dispatch('location-failed');

                },

                {
                    enableHighAccuracy: true,
                    timeout: 10000,
                    maximumAge: 0
                }
            );

        });
    </script>

</div>