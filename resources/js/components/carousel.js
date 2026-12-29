
export function initCarousels() {
    document.querySelectorAll('[data-carousel]').forEach((carousel) => {
        const track = carousel.querySelector('[data-carousel-track]');
        if (!track) return;

        const section = carousel.closest('.inspiration-scene');
        const previous = section?.querySelector('[data-carousel-prev]');
        const next = section?.querySelector('[data-carousel-next]');
        const counter = section?.querySelector('[data-carousel-count]');
        const progress = section?.querySelector('[data-carousel-progress]');

        const cards = () => [...track.children];

        function updateProgress() {
            const items = cards();
            if (!items.length) return;

            const firstCard = items[0];
            const cardWidth = firstCard.getBoundingClientRect().width;
            const gap = parseFloat(getComputedStyle(track).gap) || 0;
            const step = cardWidth + gap;

            const currentIndex = Math.min(
                items.length - 1,
                Math.max(0, Math.round(track.scrollLeft / step))
            );

            if (counter) {
                counter.textContent = String(currentIndex + 1).padStart(2, '0');
            }

            if (progress) {
                const percentage = ((currentIndex + 1) / items.length) * 100;
                progress.style.width = `${percentage}%`;
            }
        }

        function move(direction) {
            const firstCard = cards()[0];
            if (!firstCard) return;

            const gap = parseFloat(getComputedStyle(track).gap) || 0;
            const distance = firstCard.getBoundingClientRect().width + gap;

            track.scrollBy({
                left: direction * distance,
                behavior: 'smooth',
            });
        }

        previous?.addEventListener('click', () => move(-1));
        next?.addEventListener('click', () => move(1));

        track.addEventListener('scroll', updateProgress, { passive: true });
        window.addEventListener('resize', updateProgress);

        updateProgress();
    });
}
