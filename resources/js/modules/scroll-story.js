
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

export function initScrollStory() {
    const reducedMotion = window.matchMedia(
        '(prefers-reduced-motion: reduce)'
    ).matches;

    const hero = document.querySelector('[data-hero]');

    if (reducedMotion) {
        gsap.set('[data-reveal]', { opacity: 1, y: 0 });
        gsap.set([
            '[data-hero-reveal]',
            '[data-hero-title]',
            '[data-hero-description]',
            '[data-hero-actions]',
            '[data-hero-product]'
        ], { opacity: 1, y: 0, scale: 1 });
        return;
    }

    // HERO : révélation progressive du produit.
    if (hero) {
        const heroTimeline = gsap.timeline({
            delay: 0.25,
            defaults: { ease: 'power3.out' }
        });

        heroTimeline
            .fromTo('[data-hero-reveal]',
                { opacity: 0, y: 20 },
                { opacity: 1, y: 0, duration: 0.7 }
            )
            .fromTo('[data-hero-title]',
                { opacity: 0, y: 35 },
                { opacity: 1, y: 0, duration: 1 },
                '-=0.35'
            )
            .fromTo('[data-hero-description]',
                { opacity: 0, y: 18 },
                { opacity: 1, y: 0, duration: 0.7 },
                '-=0.5'
            )
            .fromTo('[data-hero-actions]',
                { opacity: 0, y: 15 },
                { opacity: 1, y: 0, duration: 0.6 },
                '-=0.4'
            )
            .to('[data-hero-product]', {
                opacity: 1,
                y: 0,
                scale: 1,
                duration: 1.2,
                ease: 'power3.out'
            }, '-=1.05');

        // Mouvement subtil de lumière pendant le défilement.
        gsap.to('.hero-light-one', {
            x: -80,
            y: 60,
            scrollTrigger: {
                trigger: hero,
                start: 'top top',
                end: 'bottom top',
                scrub: 1
            }
        });

        gsap.to('.product-image-wrap', {
            y: -35,
            scale: 1.04,
            scrollTrigger: {
                trigger: hero,
                start: 'top top',
                end: 'bottom top',
                scrub: 1.2
            }
        });
    }

    // Apparitions éditoriales.
    gsap.utils.toArray('[data-reveal]').forEach((element) => {
        gsap.fromTo(element,
            { opacity: 0, y: 38 },
            {
                opacity: 1,
                y: 0,
                duration: 0.85,
                ease: 'power3.out',
                scrollTrigger: {
                    trigger: element,
                    start: 'top 86%',
                    once: true
                }
            }
        );
    });

    // Les images prennent légèrement de l'ampleur au fil du scroll.
    gsap.utils.toArray('.intro-image img, .visit-image img').forEach(image => {
        gsap.fromTo(image,
            { scale: 1.08 },
            {
                scale: 1,
                ease: 'none',
                scrollTrigger: {
                    trigger: image,
                    start: 'top bottom',
                    end: 'bottom top',
                    scrub: 1
                }
            }
        );
    });

    // Micro-animation des cartes d'expertise.
    gsap.utils.toArray('[data-expertise-item]').forEach((item, index)=> {
        gsap.fromTo(item,
            { opacity: 0, y: 30 },
            {
                opacity: 1,
                y: 0,
                duration: 0.7,
                delay: (index % 2) * 0.08,
                ease: 'power3.out',
                scrollTrigger: {
                    trigger: item,
                    start: 'top 88%',
                    once: true
                }
            }
        );
    });

    // Nettoyage et recalcul après chargement des images.
    window.addEventListener('load', () => {
        ScrollTrigger.refresh();
    }, { once: true });
}
