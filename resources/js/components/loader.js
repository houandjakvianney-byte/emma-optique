
import gsap from 'gsap';

export function initLoader() {
    const loader = document.querySelector('[data-loader]');

    if (!loader) {
        document.body.classList.remove('is-loading');
        return;
    }

    document.body.classList.add('is-loading');

    const progress = loader.querySelector('[data-loader-progress]');
    const symbol = loader.querySelector('.loader-symbol');
    const wordmark = loader.querySelector('.loader-wordmark');
    const caption = loader.querySelector('.loader-inner > p');

    const hideLoader = () => {
        const timeline = gsap.timeline({
            defaults: { ease: 'power3.inOut' },
            onComplete: () => {
                loader.remove();
                document.body.classList.remove('is-loading');
            }
        });

        timeline
            .to(progress, { width: '100%', duration: 0.35 }, 0)
            .to([symbol, wordmark, caption], {
                y: -12,
                opacity: 0,
                duration: 0.3,
                stagger: 0.04
            }, 0.15)
            .to(loader, {
                yPercent: -100,
                duration: 0.85
            }, 0.48);
    };

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        loader.remove();
        document.body.classList.remove('is-loading');
        return;
    }

    gsap.fromTo(symbol, {
        scale: 0.75,
        opacity: 0,
        rotate: -8
    }, {
        scale: 1,
        opacity: 1,
        rotate: 0,
        duration: 0.8,
        ease: 'back.out(1.7)'
    });

    gsap.fromTo([wordmark, caption], {
        y: 12,
        opacity: 0
    }, {
        y: 0,
        opacity: 1,
        duration: 0.6,
        stagger: 0.12,
        delay: 0.25
    });

    gsap.to(progress, {
        width: '78%',
        duration: 1.1,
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

    // Évite de bloquer indéfiniment l'accès au site si une ressource externe tarde.
    window.setTimeout(() => {
        if (document.body.classList.contains('is-loading')) {
            hideLoader();
        }
    }, 3500);
}
