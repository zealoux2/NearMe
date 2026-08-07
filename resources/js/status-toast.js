document.addEventListener('alpine:init', () => {

    Alpine.store('status', {

        open: false,

        type: 'loading',

        title: '',

        message: '',

        progress: 0,

        show(title, message = '') {

            this.open = true;
            this.type = 'loading';
            this.title = title;
            this.message = message;
            this.progress = 5;

        },

        update(title, message = '', progress = null) {

            this.title = title;
            this.message = message;

            if (progress !== null) {
                this.progress = progress;
            }

        },

        success(title, message = '') {

            this.type = 'success';
            this.title = title;
            this.message = message;
            this.progress = 100;

            setTimeout(() => {
                this.open = false;
            }, 1800);

        },

        error(title, message = '') {

            this.type = 'error';
            this.title = title;
            this.message = message;
            this.progress = 100;

            setTimeout(() => {
                this.open = false;
            }, 2500);

        },

        close() {

            this.open = false;

        }

    });

});