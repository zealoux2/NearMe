<div
    x-data="{
        open: false,
        type: 'loading',
        title: '',
        message: '',
        progress: 0,

        init() {

            window.addEventListener('status-toast', (event) => {

                const data = event.detail[0] ?? event.detail;

                this.type = data.type ?? 'loading';
                this.title = data.title ?? '';
                this.message = data.message ?? '';
                this.progress = data.progress ?? 0;

                this.open = true;

                if (this.type !== 'loading') {
                    setTimeout(() => {
                        this.open = false;
                    }, 2000);
                }

            });

        }
    }"
    x-show="open"
    x-cloak
    x-transition
    class="fixed left-1/2 -translate-x-1/2 bottom-6 z-[99999] w-[92%] max-w-sm"
>

    <div class="overflow-hidden rounded-2xl border bg-white shadow-2xl">

        <div class="flex items-center gap-4 p-4">

            <div
                class="flex h-11 w-11 items-center justify-center rounded-full"
                :class="{
                    'bg-blue-100 text-blue-600': type === 'loading',
                    'bg-green-100 text-green-600': type === 'success',
                    'bg-red-100 text-red-600': type === 'error'
                }"
            >

                <i
                    :class="{
                        'fas fa-circle-notch fa-spin': type === 'loading',
                        'fas fa-check': type === 'success',
                        'fas fa-times': type === 'error'
                    }"
                ></i>

            </div>

            <div class="flex-1">

                <div
                    class="font-semibold"
                    x-text="title"
                ></div>

                <div
                    class="text-sm text-gray-500"
                    x-text="message"
                ></div>

            </div>

        </div>

        <div class="h-1 bg-gray-200">

            <div
                class="h-full bg-green-600 transition-all duration-500"
                :style="`width:${progress}%`"
            ></div>

        </div>

    </div>

</div>