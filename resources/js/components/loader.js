import gsap from 'gsap';

export function initLoader() {
    const loader = document.querySelector('[data-loader]');

    if (!loader) {
        document.body.classList.remove('is-loading');
        return;
    }

    document.body.classList.add('is-loading');

    const symbol = loader.querySelector('.loader-symbol');
    const wordmark = loader.querySelector('.loader-wordmark');
    const progress = loader.querySelector('[data-loader-progress]');
    const caption = loader.querySelector('.loader-inner > p');

    // Respect de la préférence de réduction des animations.
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        loader.remove();
        document.body.classList.remove('is-loading');
        return;
    }

    let isHiding = false;

    // Animation de sortie.
    const hideLoader = () => {
        if (isHiding || !loader.isConnected) return;

        isHiding = true;
        loader.classList.add('is-leaving');

        const timeline = gsap.timeline({
            defaults: {
                ease: 'power3.inOut'
            },
            onComplete: () => {
                loader.remove();
                document.body.classList.remove('is-loading');
            }
        });

        timeline
            .to(progress, {
                scaleX: 1,
                duration: 0.3
            }, 0)
            .to([symbol, wordmark, caption], {
                y: -10,
                opacity: 0,
                duration: 0.3,
                stagger: 0.04
            }, 0.12)
            .to(loader, {
                yPercent: -100,
                duration: 0.75
            }, 0.42);
    };

    // Apparition du symbole.
    gsap.fromTo(
        symbol,
        {
            scale: 0.78,
            opacity: 0,
            rotate: -6
        },
        {
            scale: 1,
            opacity: 1,
            rotate: 0,
            duration: 0.85,
            ease: 'back.out(1.5)'
        }
    );

    // Apparition du nom et du texte.
    gsap.fromTo(
        [wordmark, caption],
        {
            y: 12,
            opacity: 0
        },
        {
            y: 0,
            opacity: 1,
            duration: 0.6,
            stagger: 0.12,
            delay: 0.2,
            ease: 'power2.out'
        }
    );

    // Progression visuelle.
    gsap.to(progress, {
        scaleX: 0.78,
        duration: 1.2,
        ease: 'power2.inOut'
    });

    const finish = () => {
        window.setTimeout(hideLoader, 250);
    };

    if (document.readyState === 'complete') {
        finish();
    } else {
        window.addEventListener('load', finish, { once: true });
    }

    // Sécurité : ne jamais bloquer l'accès au site.
    window.setTimeout(() => {
        hideLoader();
    }, 3500);
}