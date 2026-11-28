import 'lenis/dist/lenis.css';
import Alpine from 'alpinejs';
import Lenis from 'lenis';

window.Alpine = Alpine;

Alpine.start();

new Lenis({
    autoRaf: true,
    smoothWheel: !window.matchMedia('(prefers-reduced-motion: reduce)').matches,
});
