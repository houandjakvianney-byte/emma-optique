@extends('layouts.app')

@section('title', 'Optique Emmanuel — L’art de mieux voir')
@section('description', 'Découvrez les collections de lunettes et les services d’Optique Emmanuel à Lomé, route de Ségbé.')

@section('content')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

@php
    $cover = $categories->first(fn ($category) => $category->image);
@endphp

{{-- HERO --}}
<section class="oe-hero" id="accueil">
    <div class="oe-hero-inner">
        <div class="oe-hero-copy">

            <div class="oe-hero-title-wrap">
               <div class="oe-hero-pattern" aria-hidden="true">
    <svg viewBox="0 0 700 520" preserveAspectRatio="xMidYMid meet">
        <path class="oe-wave oe-wave-1"
            d="M-80 180 C80 20 180 390 340 220 S560 40 780 260" />

        <path class="oe-wave oe-wave-2"
            d="M-100 340 C80 500 200 100 370 280 S590 470 800 170" />

        <path class="oe-wave oe-wave-3"
            d="M80 -80 C250 100 160 280 390 360 S570 430 720 600" />
    </svg>
</div>

                <h1 class="oe-hero-title">
                    La vision .
                    <span>Et le style .</span>
                    <em>Au même endroit .</em>
                </h1>
            </div>

            <p class="oe-hero-description">
                Bien plus que des lunettes, une nouvelle façon de voir
                le monde. Découvrez l'univers Optique Emmanuel.
            </p>

            <div class="oe-hero-actions">
                <a href="#collections" class="oe-button oe-button-primary">
                    Explorer nos collections
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
                <a href="#contact" class="oe-button oe-button-text">
                    Nous découvrir
                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                </a>
            </div>

            <div class="oe-hero-signature">
                <span class="oe-signature-icon">
                    <img src="{{ asset('images/brand/favicon.png') }}" alt="Optique Emmanuel">
                </span>
                <span>
                    <strong>Optique Emmanuel</strong>
                    <small>La vision et le style au même endroit .</small>
                </span>
            </div>
        </div>

        <div class="oe-hero-visual">
            <div class="oe-hero-image">
                @if($cover)
                    <img
                        src="{{ Storage::disk('public')->url($cover->image) }}"
                        alt="{{ $cover->name }}"
                        fetchpriority="high"
                    >
                @else
                    <div class="oe-hero-image-fallback">
                        <img src="{{ asset('images/brand/favicon.png') }}" alt="Optique Emmanuel">
                    </div>
                @endif
                <div class="oe-focus-overlay" aria-hidden="true"></div>
            </div>

            <div class="oe-hero-image-label">
                <span>01 / 03</span>
                <span>LE REGARD AUTREMENT</span>
            </div>

            <div class="oe-hero-floating">
                <span>
                    <strong>Voir autrement.</strong>
                    <small>Se révéler pleinement.</small>
                </span>
            </div>

            <div class="oe-hero-side-text">OPTIQUE EMMANUEL — LOMÉ</div>
        </div>
    </div>

    <div class="oe-hero-bottom">
        <span>EXPLORER L'UNIVERS</span>
        <a href="#collections" aria-label="Découvrir les collections">
            <i class="fa-solid fa-arrow-down"></i>
        </a>
        <span class="oe-hero-bottom-right">LA ROUTE VERS UNE MEILLEURE VISION</span>
    </div>
</section>

{{-- BANDEAU SIGNATURE --}}
<section class="oe-marquee" aria-label="Optique Emmanuel">
    <div class="oe-marquee-track">
        @for($i = 0; $i < 4; $i++)
            <span>VOIR LE MONDE AUTREMENT</span>
            <i class="fa-solid fa-asterisk"></i>
            <span>EXPRIMER SON STYLE</span>
            <i class="fa-solid fa-asterisk"></i>
            <span>OPTIQUE EMMANUEL</span>
            <i class="fa-solid fa-asterisk"></i>
        @endfor
    </div>
</section>

{{-- COLLECTIONS --}}
<section class="oe-collections oe-section" id="collections">
    <div class="oe-section-top">
        <div class="oe-section-heading">
            <span class="oe-eyebrow">
                <span class="oe-eyebrow-line"></span>
                TROUVEZ VOTRE SIGNATURE
            </span>
            <h2>Chaque regard <em>mérite son style.</em></h2>
        </div>

        <p class="oe-section-intro">
            Des collections pensées pour révéler votre personnalité
            et accompagner chaque moment de votre vie.
        </p>
    </div>

    <div class="oe-category-grid">
        @forelse($categories->take(4) as $index => $category)
            <a href="{{ route('catalog.category', $category) }}" class="oe-category-card">
                <div class="oe-category-image">
                    @if($category->image)
                        <img
                            src="{{ Storage::disk('public')->url($category->image) }}"
                            alt="{{ $category->name }}"
                            loading="lazy"
                        >
                    @else
                        <div class="oe-category-fallback">
                            <img
                                src="{{ asset('images/brand/favicon.png') }}"
                                alt="Optique Emmanuel"
                            >
                        </div>
                    @endif

                    <span class="oe-category-number">
                        {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                    </span>
                    <span class="oe-category-arrow">
                        <i class="fa-solid fa-arrow-up-right-from-square"></i>
                    </span>
                </div>

                <div class="oe-category-info">
                    <h3>{{ $category->name }}</h3>
                    <span>
                        Explorer <i class="fa-solid fa-arrow-right"></i>
                    </span>
                </div>
            </a>
        @empty
            <p class="oe-empty">Nos collections arrivent bientôt.</p>
        @endforelse
    </div>

    @if($categories->count() > 4)
        <div class="oe-categories-more">
            <a href="{{ route('catalog.index') }}" class="oe-more-link">
                Découvrir toutes les catégories
                <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>
    @endif
</section>

{{-- EXPÉRIENCE --}}
<section class="oe-experience">
    <div class="oe-experience-image">
        @if($cover)
            <img
                src="{{ Storage::disk('public')->url($cover->image) }}"
                alt="Découvrez l'univers Optique Emmanuel"
                loading="lazy"
            >
        @else
            <div class="oe-category-fallback">
                <img
                    src="{{ asset('images/brand/favicon.png') }}"
                    alt="Optique Emmanuel"
                >
            </div>
        @endif

        <div class="oe-experience-image-caption">
            <span>OPTIQUE EMMANUEL</span>
            <i class="fa-solid fa-plus"></i>
        </div>
    </div>

    <div class="oe-experience-content">
        <span class="oe-eyebrow">
            <span class="oe-eyebrow-line"></span>
            NOTRE PHILOSOPHIE
        </span>

        <h2>Le détail qui <em>change tout.</em></h2>

        <p>
            Parce que chaque visage est unique, nous croyons que
            le choix d'une monture doit être une expérience personnelle.
            Trouvez celle qui vous ressemble.
        </p>

        <div class="oe-experience-points">
            <div>
                <span><i class="fa-solid fa-eye"></i></span>
                <p>
                    <strong>Le regard avant tout</strong>
                    <small>Votre confort visuel est essentiel.</small>
                </p>
            </div>

            <div>
                <span><i class="fa-solid fa-glasses"></i></span>
                <p>
                    <strong>Le style en signature</strong>
                    <small>Des montures pour exprimer votre personnalité.</small>
                </p>
            </div>

            <div>
                <span><i class="fa-solid fa-heart"></i></span>
                <p>
                    <strong>L'attention au quotidien</strong>
                    <small>Une équipe à votre écoute.</small>
                </p>
            </div>
        </div>

        <a href="#contact" class="oe-button oe-button-primary">
            Découvrir notre centre
            <i class="fa-solid fa-arrow-right"></i>
        </a>
    </div>
</section>

{{-- PRODUITS --}}
@if($featuredProducts->isNotEmpty())
<section class="oe-products oe-section" id="expertise">
    <div class="oe-section-top">
        <div class="oe-section-heading">
            <span class="oe-eyebrow">
                <span class="oe-eyebrow-line"></span>
                LA SÉLECTION DU CENTRE
            </span>
            <h2>Des montures. <em>Des personnalités.</em></h2>
        </div>

        <p class="oe-section-intro">
            Explorez une sélection de montures qui associent
            caractère, élégance et confort.
        </p>
    </div>

    <div
        class="oe-product-rail"
        id="oeProductCarousel"
        aria-label="Sélection de montures"
    >
        <div class="oe-product-track">
            @foreach($featuredProducts->take(6) as $index => $product)
                @php
                    $image = $product->generalImages
                        ->sortByDesc('is_primary')
                        ->first();
                @endphp

                <a href="{{ route('products.show', $product) }}"
                   class="oe-product-card">

                    <div class="oe-product-image">
                        @if($image)
                            <img
                                src="{{ Storage::disk('public')->url($image->image_path) }}"
                                alt="{{ $image->alt_text ?: $product->name }}"
                                loading="lazy"
                            >
                        @else
                            <div class="oe-category-fallback">
                                <img
                                    src="{{ asset('images/brand/favicon.png') }}"
                                    alt="Optique Emmanuel"
                                >
                            </div>
                        @endif

                        <span class="oe-product-index">
                            {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                        </span>

                        <span class="oe-product-visit">
                            Voir le modèle
                            <i class="fa-solid fa-arrow-up-right-from-square"></i>
                        </span>
                    </div>

                    <div class="oe-product-info">
                        <div>
                            <h3>{{ $product->name }}</h3>
                            @if($product->brand)
                                <span>{{ $product->brand }}</span>
                            @endif
                        </div>

                        <i class="fa-solid fa-arrow-up-right-from-square"></i>
                    </div>
                </a>
            @endforeach
        </div>
    </div>

    <div class="oe-carousel-caption">
        <span>NOTRE SÉLECTION</span>
        
    </div>
</section>
@endif

{{-- LIVRAISON --}}
<section class="oe-delivery" id="univers">
    <div class="oe-delivery-content">
        <span class="oe-eyebrow">
            <span class="oe-eyebrow-line"></span>
            PENSÉ POUR VOTRE QUOTIDIEN
        </span>

        <h2>Votre confort <em>ne s'arrête pas au centre.</em></h2>

        <p>
            Profitez du retrait directement au centre ou de notre
            service de livraison au Togo.
        </p>

        <a href="#contact" class="oe-button oe-button-light">
            Organiser mon retrait ou ma livraison
            <i class="fa-solid fa-arrow-right"></i>
        </a>
    </div>

    <div class="oe-delivery-visual">
        <div class="oe-delivery-icon">
            <i class="fa-solid fa-truck-fast"></i>
        </div>
        <span>À VOTRE SERVICE</span>
    </div>
</section>

{{-- CONTACT --}}
<section class="oe-contact oe-section" id="contact">
    <div class="oe-contact-top">
        <div>
            <span class="oe-eyebrow">
                <span class="oe-eyebrow-line"></span>
                PASSONS À LA RENCONTRE
            </span>
            <h2>Votre prochain <em>regard commence ici.</em></h2>
        </div>

        <p>
            Une question, une envie de découvrir nos collections ?
            Venez nous rencontrer à Lomé.
        </p>
    </div>

    <div class="oe-contact-layout">
        <div class="oe-contact-details">
            <a href="tel:+22890977463" class="oe-contact-card">
                <span class="oe-contact-icon">
                    <i class="fa-solid fa-phone"></i>
                </span>
                <span>
                    <small>APPELEZ-NOUS</small>
                    <strong>+228 90 97 74 63</strong>
                </span>
                <i class="fa-solid fa-arrow-up-right-from-square oe-contact-arrow"></i>
            </a>

            <a href="https://wa.me/22890977463"
               target="_blank"
               rel="noopener noreferrer"
               class="oe-contact-card">
                <span class="oe-contact-icon">
                    <i class="fa-brands fa-whatsapp"></i>
                </span>
                <span>
                    <small>ÉCHANGEONS</small>
                    <strong>WhatsApp</strong>
                </span>
                <i class="fa-solid fa-arrow-up-right-from-square oe-contact-arrow"></i>
            </a>

            <a href="mailto:emmanueldakou1@gmail.com" class="oe-contact-card">
                <span class="oe-contact-icon">
                    <i class="fa-solid fa-envelope"></i>
                </span>
                <span>
                    <small>ÉCRIVEZ-NOUS</small>
                    <strong>Notre adresse e-mail</strong>
                </span>
                <i class="fa-solid fa-arrow-up-right-from-square oe-contact-arrow"></i>
            </a>

            <div class="oe-contact-address">
                <i class="fa-solid fa-location-dot"></i>
                <span>
                    <small>RETROUVEZ-NOUS</small>
                    <strong>Route vers Ségbé, Lomé — Togo</strong>
                </span>
            </div>
        </div>

        <div class="oe-contact-map">
            <iframe
                title="Localisation d'Optique Emmanuel à Lomé"
                loading="lazy"
                allowfullscreen
                referrerpolicy="no-referrer-when-downgrade"
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.5313163005558!2d1.1238350749901833!3d6.19340299379425!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x10215bfe01290a29%3A0x76875e0506bb3871!2sOPTIQUE%20EMMANUEL!5e0!3m2!1sfr!2stg!4v1798499500109!5m2!1sfr!2stg">
            </iframe>

            <div class="oe-map-label">
                <i class="fa-solid fa-location-dot"></i>
                OPTIQUE EMMANUEL — LOMÉ
            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js" defer></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js" defer></script>

<script>
(() => {
    const init = () => {
        const reduceMotion = window.matchMedia(
            '(prefers-reduced-motion: reduce)'
        ).matches;

        const elements = document.querySelectorAll(
            '.oe-hero-copy > *, .oe-hero-visual, .oe-section-heading, .oe-section-intro, ' +
            '.oe-category-card, .oe-experience-content, .oe-experience-image, .oe-product-card, ' +
            '.oe-delivery-content, .oe-delivery-visual, .oe-contact-top, .oe-contact-card, .oe-contact-map'
        );

        if (!window.gsap || reduceMotion) {
            elements.forEach(element => element.classList.add('oe-visible'));
            return;
        }

        const gsap = window.gsap;
        const hasScrollTrigger = !!window.ScrollTrigger;

        if (hasScrollTrigger) {
            gsap.registerPlugin(window.ScrollTrigger);
        }

        // Entrée du héros.
        const intro = gsap.timeline({
            defaults: { ease: 'power3.out' }
        });

        intro
            .from('.oe-hero-title', {
                y: 48,
                opacity: 0,
                duration: 0.9
            })
            .from('.oe-hero-description', {
                y: 20,
                opacity: 0,
                duration: 0.65
            }, '-=.45')
            .from('.oe-hero-actions', {
                y: 18,
                opacity: 0,
                duration: 0.6
            }, '-=.38')
            .from('.oe-hero-visual', {
                x: 45,
                opacity: 0,
                duration: 1
            }, '-=.85')
            .from('.oe-hero-floating', {
                y: 18,
                opacity: 0,
                duration: 0.65
            }, '-=.35');

        // Révélation progressive de l'image du héros.
        gsap.set('.oe-hero-image img', {
            filter: 'blur(9px)',
            scale: 1.07
        });

        gsap.to('.oe-hero-image img', {
            filter: 'blur(0px)',
            scale: 1,
            duration: 1.8,
            ease: 'power2.out',
            delay: 0.25
        });

        // Mouvement organique du motif serpenté.
        const pattern = document.querySelector('.oe-hero-pattern');
        const noise = document.querySelector('#oeSnakeNoise');
        const displacement = document.querySelector('#oeSnakeDisplacement');

        if (pattern && noise && displacement) {
            gsap.to(noise, {
                attr: { baseFrequency: '0.028' },
                duration: 3.5,
                ease: 'sine.inOut',
                repeat: -1,
                yoyo: true
            });

            gsap.to(displacement, {
                attr: { scale: 38 },
                duration: 4.5,
                ease: 'sine.inOut',
                repeat: -1,
                yoyo: true
            });

            gsap.to(pattern, {
                rotation: 2,
                x: 8,
                duration: 8,
                ease: 'sine.inOut',
                repeat: -1,
                yoyo: true,
                transformOrigin: 'center center'
            });
        }

        if (hasScrollTrigger) {
            gsap.to('.oe-hero-image img', {
                yPercent: 8,
                ease: 'none',
                scrollTrigger: {
                    trigger: '.oe-hero',
                    start: 'top top',
                    end: 'bottom top',
                    scrub: 1
                }
            });

            gsap.utils.toArray(
                '.oe-section-heading, .oe-section-intro, .oe-category-card, .oe-experience-content, ' +
                '.oe-experience-image, .oe-product-card, .oe-delivery-content, .oe-delivery-visual, ' +
                '.oe-contact-top, .oe-contact-card, .oe-contact-map'
            ).forEach((element, index) => {
                gsap.from(element, {
                    y: 30,
                    opacity: 0,
                    duration: 0.75,
                    delay: element.classList.contains('oe-category-card')
                        ? (index % 3) * 0.07
                        : 0,
                    ease: 'power3.out',
                    scrollTrigger: {
                        trigger: element,
                        start: 'top 90%',
                        once: true
                    }
                });
            });
        }

        // Bandeau signature.
        const marquee = document.querySelector('.oe-marquee-track');

        if (marquee) {
            gsap.to(marquee, {
                xPercent: -25,
                duration: 28,
                ease: 'none',
                repeat: -1
            });
        }

        if (hasScrollTrigger) {
            window.ScrollTrigger.refresh();
        }
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init, { once: true });
    } else {
        init();
    }
})();

/* =========================================
   OE — INFINITE PRODUCT CAROUSEL
========================================= */

document.addEventListener('DOMContentLoaded', () => {
    const carousel = document.querySelector('#oeProductCarousel');
    const track = carousel?.querySelector('.oe-product-track');

    if (!carousel || !track || !window.gsap) return;

    const originalCards = Array.from(track.children);

    if (originalCards.length < 2) return;

    const reduceMotion = window.matchMedia(
        '(prefers-reduced-motion: reduce)'
    );

    if (reduceMotion.matches) return;

    let animation = null;
    let resizeTimer = null;
    let isPointerDown = false;

    // Dupliquer la sélection pour obtenir une boucle sans interruption.
    originalCards.forEach(card => {
        const clone = card.cloneNode(true);

        clone.setAttribute('aria-hidden', 'true');
        clone.setAttribute('tabindex', '-1');

        clone.querySelectorAll('a, button, [tabindex]').forEach(element => {
            element.setAttribute('tabindex', '-1');
        });

        track.appendChild(clone);
    });

    function startCarousel() {
        if (animation) {
            animation.kill();
        }

        window.gsap.set(track, { x: 0 });

        const distance = track.scrollWidth / 2;

        if (!distance) return;

        // Vitesse constante, en pixels par seconde.
        const duration = distance / 45;

        animation = window.gsap.to(track, {
            x: -distance,
            duration,
            ease: 'none',
            repeat: -1
        });
    }

    startCarousel();

    carousel.addEventListener('mouseenter', () => {
        animation?.pause();
    });

    carousel.addEventListener('mouseleave', () => {
        if (!isPointerDown) animation?.resume();
    });

    carousel.addEventListener('focusin', () => {
        animation?.pause();
    });

    carousel.addEventListener('focusout', event => {
        if (!carousel.contains(event.relatedTarget) && !isPointerDown) {
            animation?.resume();
        }
    });

    carousel.addEventListener('pointerdown', () => {
        isPointerDown = true;
        animation?.pause();
    });

    window.addEventListener('pointerup', () => {
        if (!isPointerDown) return;

        isPointerDown = false;

        if (!carousel.matches(':hover') &&
            !carousel.contains(document.activeElement)) {
            animation?.resume();
        }
    });

    window.addEventListener('resize', () => {
        clearTimeout(resizeTimer);

        resizeTimer = setTimeout(() => {
            startCarousel();
        }, 200);
    });

    reduceMotion.addEventListener('change', event => {
        if (event.matches) {
            animation?.kill();
            animation = null;
            window.gsap.set(track, { clearProps: 'transform' });
        } else {
            startCarousel();
        }
    });
});
</script>
@endpush
