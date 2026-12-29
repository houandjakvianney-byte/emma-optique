import { initExpertiseExperience } from './components/expertise-experience';
import { initCarousels } from './components/carousel';
import { initLoader } from './components/loader';
import { initNavigation } from './components/navigation';
import { initScrollStory } from './modules/scroll-story';

document.documentElement.classList.add('js-motion-ready');

document.addEventListener('DOMContentLoaded', () => {
    initLoader();
    initNavigation();
    initScrollStory();
    initCarousels();
    initExpertiseExperience();

});
