import './bootstrap';
import Alpine from 'alpinejs';

window.Alpine = Alpine;

document.addEventListener('alpine:init', () => {
    Alpine.data('heroSlider', (slides = []) => ({
        slides,
        current: 0,
        timer: null,
        init() {
            if (this.slides.length > 1) {
                this.start();
            }
        },
        start() {
            this.stop();
            this.timer = setInterval(() => this.next(), 5000);
        },
        stop() {
            if (this.timer) {
                clearInterval(this.timer);
                this.timer = null;
            }
        },
        go(index) {
            if (!this.slides.length) return;
            this.current = index;
            this.start();
        },
        next() {
            if (!this.slides.length) return;
            this.current = (this.current + 1) % this.slides.length;
            this.start();
        },
        prev() {
            if (!this.slides.length) return;
            this.current = (this.current - 1 + this.slides.length) % this.slides.length;
            this.start();
        },
    }));
});

Alpine.start();
