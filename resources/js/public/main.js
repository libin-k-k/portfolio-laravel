import Alpine from 'alpinejs';
import 'lenis/dist/lenis.css';
import { bootChat } from './chat';
import { initIcons } from './icons';
import { initMotion } from './motion';
import { initSliders } from './sliders';
import { createScroll } from './smooth-scroll';
import { registerUi } from './ui';

registerUi(Alpine);
window.Alpine = Alpine;
Alpine.start();
initIcons();
initSliders();
bootChat();
initMotion(createScroll());
