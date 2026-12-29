
export function initExpertiseExperience() {
    const section = document.querySelector('.expertise-experience');

    if (!section) return;

    const steps = [...section.querySelectorAll('[data-expertise-step]')];
    const photos = [...section.querySelectorAll('[data-expertise-photo]')];
    const currentNumber = section.querySelector('[data-expertise-current]');
    const caption = section.querySelector('[data-expertise-caption]');

    const captions = [
        'LE CONSEIL AVANT TOUT',
        'LE STYLE À VOTRE IMAGE',
        'LA PRÉCISION OPTIQUE',
        'LE SOIN DANS LA DURÉE'
    ];

    let activeIndex = 0;

    function activateStep(index) {
        if (index === activeIndex || !steps[index]) return;

        activeIndex = index;

        steps.forEach((step, i) => {
            const active = i === index;

            step.classList.toggle('is-active', active);
            step.setAttribute('aria-pressed', String(active));
        });

        photos.forEach((photo, i) => {
            photo.classList.toggle('is-active', i === index);
        });

        if (currentNumber) {
            currentNumber.textContent = String(index + 1).padStart(2, '0');
        }

        if (caption) {
            caption.textContent = captions[index];
        }
    }

    steps.forEach((step, index) => {
        step.addEventListener('click', () => activateStep(index));
    });

    // Permet de parcourir les étapes au clavier.
    steps.forEach((step, index) => {
        step.addEventListener('keydown', (event) => {
            if (event.key !== 'ArrowDown' && event.key !== 'ArrowUp') return;

            event.preventDefault();

            const direction = event.key === 'ArrowDown' ? 1 : -1;
            const nextIndex = (index + direction + steps.length) % steps.length;

            steps[nextIndex].focus();
            activateStep(nextIndex);
        });
    });
}
