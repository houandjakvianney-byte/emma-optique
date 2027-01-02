import Alpine from 'alpinejs';

import { initLoader } from './components/loader.js';
import { initNavigation } from './components/navigation.js';
import { initExpertiseExperience } from './components/expertise-experience.js';
import { initCarousels } from './components/carousel.js';
import { initReveal } from './modules/reveal.js';

window.Alpine = Alpine;

Alpine.start();

const initializeApp = () => {
    initLoader();
    initNavigation();
    initExpertiseExperience();
    initCarousels();
    initReveal();
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializeApp, { once: true });
} else {
    initializeApp();
}