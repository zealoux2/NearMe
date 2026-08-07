<div
    x-data="toast()"
    x-on:toast.window="show($event.detail)"
    class="fixed top-5 right-3 z-[99999] space-y-3 w-80 max-w-[calc(100vw-2rem)] pointer-events-none"
>

    <template x-for="toast in toasts" :key="toast.id">
        <div
            x-show="toast.visible"
            x-transition:enter="transform ease-out duration-300"
            x-transition:enter-start="translate-x-full opacity-0 scale-95"
            x-transition:enter-end="translate-x-0 opacity-100 scale-100"
            x-transition:leave="transform ease-in duration-200"
            x-transition:leave-start="translate-x-0 opacity-100"
            x-transition:leave-end="translate-x-full opacity-0"

            class="pointer-events-auto overflow-hidden rounded-2xl border bg-white shadow-2xl backdrop-blur-lg"
            :class="{
                'border-green-200': toast.type === 'success',
                'border-red-200': toast.type === 'error',
                'border-yellow-200': toast.type === 'warning',
                'border-blue-200': toast.type === 'info'
            }"
        >

            <div class="flex items-center gap-4 px-3 py-2">

                <!-- Icon -->
                <div
                    class="flex h-6 w-6 items-center justify-center rounded-full text-white flex-shrink-0"
                    :class="{
                        'bg-green-500': toast.type === 'success',
                        'bg-red-500': toast.type === 'error',
                        'bg-yellow-500': toast.type === 'warning',
                        'bg-blue-500': toast.type === 'info'
                    }"
                >
                    <i :class="'fa-solid ' + toast.icon"></i>
                </div>

                <!-- Message -->
                <div class="">
                    <p
                        class="text-sm font-semibold"
                        :class="{
                            'text-green-700': toast.type === 'success',
                            'text-red-700': toast.type === 'error',
                            'text-yellow-700': toast.type === 'warning',
                            'text-blue-700': toast.type === 'info'
                        }"
                        x-text="toast.type.charAt(0).toUpperCase() + toast.type.slice(1)"
                    ></p>

                    <p
                        class="mt-1 text-sm text-gray-600"
                        x-text="toast.message"
                    ></p>
                </div>

                <!-- Close -->
                <button
                    @click="remove(toast.id)"
                    class="text-gray-400 hover:text-gray-700"
                >
                    <i class="fa-solid fa-xmark"></i>
                </button>

            </div>

            <!-- Progress Bar -->
            <div class="h-1 bg-gray-100">
                <div
                    class="h-full"
                    :class="{
                        'bg-green-500': toast.type === 'success',
                        'bg-red-500': toast.type === 'error',
                        'bg-yellow-500': toast.type === 'warning',
                        'bg-blue-500': toast.type === 'info'
                    }"
                    :style="'animation: shrink ' + toast.duration + 'ms linear forwards;'"
                ></div>
            </div>

        </div>
    </template>

</div>

<style>
    @keyframes shrink {
        from { width:100%; }
        to { width:0%; }
    }
</style>

<script>
    document.addEventListener('alpine:init', () => {

        Alpine.data('toast', () => ({

            toasts: [],

            show(data) {

                let toast = {
                    id: Date.now() + Math.random(),
                    visible: true,

                    type: data.type ?? 'info',
                    message: data.message ?? '',
                    duration: data.duration ?? 3000,
                    icon: data.icon ?? 'fa-circle-info',
                };

                this.toasts.push(toast);

                setTimeout(() => {
                    this.remove(toast.id);
                }, toast.duration);

            },

            remove(id) {

                let toast = this.toasts.find(t => t.id === id);

                if (!toast) return;

                toast.visible = false;

                setTimeout(() => {
                    this.toasts = this.toasts.filter(t => t.id !== id);
                }, 250);

            }

        }));

    });
</script>