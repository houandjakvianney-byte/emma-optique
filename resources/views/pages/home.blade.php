
@extends('layouts.app')

@section('title', 'OPTIQUE EMMANUEL — La vision et le style au même endroit')
@section('description', 'Découvrez OPTIQUE EMMANUEL à Lomé : lunettes de vue, solaires, lentilles et conseils optiques personnalisés.')

@section('content')

{{-- SCÈNE 01 : HERO --}}
<section class="hero-scene" id="accueil" data-hero>
    <div class="hero-grain"></div>
    <div class="hero-light hero-light-one"></div>
    <div class="hero-light hero-light-two"></div>

    <div class="hero-topline">
        <span>OPTIQUE EMMANUEL</span>
        <span>LOMÉ · TOGO</span>
    </div>

    <div class="hero-content">
        <div class="hero-copy">
            <p class="eyebrow hero-eyebrow" data-hero-reveal>LE REGARD EST UNE SIGNATURE</p>

            <h1 data-hero-title>
                Voyez le monde
                <span>autrement.</span>
            </h1>

            <p class="hero-description" data-hero-description>
                L'élégance d'une monture. La précision d'une vision.
                L'attention portée à chaque regard.
            </p>

            <div class="hero-actions" data-hero-actions>
                <a href="#collections" class="button-light">
                    Découvrir nos collections
                    <i class="fa-solid fa-arrow-down" aria-hidden="true"></i>
                </a>
                <a href="#univers" class="hero-text-link">Explorer notre univers</a>
            </div>
        </div>

        <div class="hero-product" data-hero-product>
            <div class="product-halo"></div>
            <div class="product-orbit product-orbit-one"></div>
            <div class="product-orbit product-orbit-two"></div>

            <div class="product-image-wrap">
                <img
                    src="https://images.unsplash.com/photo-1511499767150-a48a237f0083?auto=format&fit=crop&w=1600&q=90"
                    alt="Lunettes de soleil élégantes"
                    fetchpriority="high"
                >
            </div>

            <span class="product-index">01 — LA MONTURE</span>
            <span class="product-caption">Une autre façon de voir.</span>
        </div>
    </div>

    <div class="hero-bottomline">
        <span>VISION · STYLE · EXPERTISE</span>
        <span class="scroll-indicator">
            <i class="fa-solid fa-arrow-down" aria-hidden="true"></i> DÉFILER
        </span>
    </div>
</section>


{{-- SCÈNE 02 : PHILOSOPHIE --}}
<section class="intro-scene" id="univers" data-scene>
    <div class="section-kicker" data-reveal>
        <span>01 / NOTRE UNIVERS</span>
        <span>PLUS QU'UNE PAIRE DE LUNETTES</span>
    </div>

    <div class="intro-layout">
        <div class="intro-heading" data-reveal>
            <p class="eyebrow">LE DÉTAIL FAIT LA DIFFÉRENCE</p>
            <h2>Votre vision. <span>Notre attention.</span></h2>
        </div>

        <div class="intro-copy" data-reveal>
            <p>
                Chez OPTIQUE EMMANUEL, nous croyons que bien voir
                et se sentir bien vont naturellement ensemble.
            </p>
            <p>
                Nous vous accompagnons dans le choix de vos lunettes
                avec une attention particulière portée à votre confort,
                à votre style et à vos besoins visuels.
            </p>
            <a href="#expertise" class="text-link">
                Découvrir notre approche
                <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
            </a>
        </div>
    </div>

    <div class="intro-image" data-reveal>
        <img
            src="https://images.unsplash.com/photo-1574258495973-f010dfbb5371?auto=format&fit=crop&w=2000&q=85"
            alt="Monture optique photographiée en détail"
            loading="lazy"
        >
        <div class="intro-image-caption">
            <span>LE BON CHOIX CHANGE TOUT.</span>
            <span>OPTIQUE EMMANUEL — LOMÉ</span>
        </div>
    </div>
</section>


{{-- SCÈNE 03 : EXPERTISE --}}

{{-- SCÈNE 03 : L'ART DE PRENDRE SOIN DU REGARD --}}
<section class="expertise-experience" id="expertise" data-scene>

    <div class="expertise-topline">
        <span>02 / NOTRE EXPERTISE</span>
        <span>OPTIQUE EMMANUEL · LOMÉ</span>
    </div>

    <div class="expertise-intro">
        <p class="eyebrow">BIEN PLUS QU'UNE QUESTION DE STYLE</p>
        <h2>
            L'art de prendre soin
            <span>du regard.</span>
        </h2>
        <p class="expertise-intro-text">
            Chaque regard est unique. Notre approche aussi.
            Découvrez une attention pensée autour de votre vision,
            de votre confort et de votre personnalité.
        </p>
    </div>

    <div class="expertise-experience-layout">

        {{-- Grande scène photographique --}}
        <div class="expertise-visual" data-expertise-visual>

            <div class="expertise-visual-glow"></div>

            <div class="expertise-photo is-active" data-expertise-photo="0">
                <img
                    src="https://images.unsplash.com/photo-1511499767150-a48a237f0083?auto=format&fit=crop&w=1600&q=90"
                    alt="Lunettes élégantes en gros plan"
                    loading="lazy"
                >
            </div>

            <div class="expertise-photo" data-expertise-photo="1">
                <img
                    src="https://images.unsplash.com/photo-1574258495973-f010dfbb5371?auto=format&fit=crop&w=1600&q=90"
                    alt="Détail d'une monture optique"
                    loading="lazy"
                >
            </div>

            <div class="expertise-photo" data-expertise-photo="2">
                <img
                    src="https://images.unsplash.com/photo-1508296695146-257a814070b4?auto=format&fit=crop&w=1600&q=90"
                    alt="Lunettes au design contemporain"
                    loading="lazy"
                >
            </div>

            <div class="expertise-photo" data-expertise-photo="3">
                <img
                    src="https://images.unsplash.com/photo-1572635196237-14b3f281503f?auto=format&fit=crop&w=1600&q=90"
                    alt="Lunettes de soleil et détails de monture"
                    loading="lazy"
                >
            </div>

            <div class="expertise-visual-overlay"></div>

            <div class="expertise-visual-meta">
                <span data-expertise-caption>LE CONSEIL AVANT TOUT</span>
                <span>OE — 2026</span>
            </div>

            <div class="expertise-visual-index">
                <span data-expertise-current>01</span>
                <span class="expertise-index-line"></span>
                <span>04</span>
            </div>

            <span class="expertise-visual-watermark">VISION</span>
        </div>

        {{-- Les quatre étapes --}}
        <div class="expertise-steps">

            <div class="expertise-steps-heading">
                <span>NOTRE APPROCHE</span>
                <span>01 — 04</span>
            </div>

            <button type="button"
                class="expertise-step is-active"
                data-expertise-step="0"
                aria-pressed="true">
                <span class="expertise-step-number">01</span>
                <span class="expertise-step-content">
                    <strong>Comprendre votre regard</strong>
                    <small>Écoute, conseil et attention à vos besoins.</small>
                </span>
                <span class="expertise-step-arrow">
                    <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
                </span>
            </button>

            <button type="button"
                class="expertise-step"
                data-expertise-step="1"
                aria-pressed="false">
                <span class="expertise-step-number">02</span>
                <span class="expertise-step-content">
                    <strong>Trouver votre signature</strong>
                    <small>Des montures qui révèlent votre personnalité.</small>
                </span>
                <span class="expertise-step-arrow">
                    <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
                </span>
            </button>

            <button type="button"
                class="expertise-step"
                data-expertise-step="2"
                aria-pressed="false">
                <span class="expertise-step-number">03</span>
                <span class="expertise-step-content">
                    <strong>Préciser votre vision</strong>
                    <small>Des solutions optiques adaptées à votre quotidien.</small>
                </span>
                <span class="expertise-step-arrow">
                    <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
                </span>
            </button>

            <button type="button"
                class="expertise-step"
                data-expertise-step="3"
                aria-pressed="false">
                <span class="expertise-step-number">04</span>
                <span class="expertise-step-content">
                    <strong>Vous accompagner</strong>
                    <small>Une attention portée à votre confort dans la durée.</small>
                </span>
                <span class="expertise-step-arrow">
                    <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
                </span>
            </button>

            <div class="expertise-steps-footer">
                <span>LA PRÉCISION DANS CHAQUE DÉTAIL.</span>
                <span>OPTIQUE EMMANUEL</span>
            </div>

        </div>
    </div>

    <div class="expertise-bottomline">
        <span>VISION · STYLE · EXPERTISE</span>
        <a href="#collections">
            DÉCOUVRIR NOS COLLECTIONS
            <i class="fa-solid fa-arrow-down" aria-hidden="true"></i>
        </a>
    </div>

</section>


{{-- SCÈNE 04 : COLLECTIONS --}}
<section class="collections-scene" id="collections" data-scene>
    <div class="section-kicker" data-reveal>
        <span>03 / LES COLLECTIONS</span>
        <span>UN STYLE QUI VOUS RESSEMBLE</span>
    </div>

    <div class="collections-heading" data-reveal>
        <div>
            <p class="eyebrow">TROUVEZ VOTRE SIGNATURE</p>
            <h2>Le regard a du style.</h2>
        </div>
        <p>Des lignes affirmées, des formes intemporelles et des détails qui font la différence.</p>
    </div>

    <div class="collection-gallery">
        <article class="collection-card collection-card-large" data-reveal>
            <div class="collection-image">
                <img src="https://images.unsplash.com/photo-1511499767150-a48a237f0083?auto=format&fit=crop&w=1200&q=85" alt="Lunettes solaires élégantes" loading="lazy">
            </div>
            <div class="collection-card-caption">
                <div><span>01</span><h3>Lunettes solaires</h3></div>
                <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
            </div>
        </article>

        <article class="collection-card" data-reveal>
            <div class="collection-image">
                <img src="https://images.unsplash.com/photo-1574258495973-f010dfbb5371?auto=format&fit=crop&w=1000&q=85" alt="Montures optiques" loading="lazy">
            </div>
            <div class="collection-card-caption">
                <div><span>02</span><h3>Lunettes de vue</h3></div>
                <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
            </div>
        </article>

        <article class="collection-card" data-reveal>
            <div class="collection-image">
                <img src="https://images.unsplash.com/photo-1508296695146-257a814070b4?auto=format&fit=crop&w=1000&q=85" alt="Lunettes contemporaines" loading="lazy">
            </div>
            <div class="collection-card-caption">
                <div><span>03</span><h3>Style & accessoires</h3></div>
                <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
            </div>
        </article>
    </div>

    <div class="collections-cta" data-reveal>
        <p>Vous recherchez une monture particulière ?</p>
        <a href="{{ \Illuminate\Support\Facades\Route::has('catalog.index') ? route('catalog.index') : url('/#contact') }}" class="button-dark">
            Explorer le catalogue
            <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
        </a>
    </div>
</section>


{{-- SCÈNE 05 : CARROUSEL INSPIRATION --}}
<section class="inspiration-scene" id="inspiration" data-scene>
    <div class="inspiration-header" data-reveal>
        <div>
            <p class="eyebrow">L'ART DE VOIR</p>
            <h2>L'inspiration <span>du moment.</span></h2>
        </div>

        <div class="carousel-controls">
            <button type="button" data-carousel-prev aria-label="Photo précédente">
                <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
            </button>
            <button type="button" data-carousel-next aria-label="Photo suivante">
                <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
            </button>
        </div>
    </div>

    <div class="photo-carousel" data-carousel>
        <div class="photo-carousel-track" data-carousel-track>

            <article class="inspiration-card">
                <img src="https://images.unsplash.com/photo-1511499767150-a48a237f0083?auto=format&fit=crop&w=1000&q=85" alt="Lunettes de soleil et élégance" loading="lazy">
                <div class="inspiration-card-overlay">
                    <span>01 / SOLAIRES</span>
                    <h3>L'élégance au soleil.</h3>
                </div>
            </article>

            <article class="inspiration-card">
                <img src="https://images.unsplash.com/photo-1574258495973-f010dfbb5371?auto=format&fit=crop&w=1000&q=85" alt="Lunettes optiques" loading="lazy">
                <div class="inspiration-card-overlay">
                    <span>02 / OPTIQUE</span>
                    <h3>Le style au quotidien.</h3>
                </div>
            </article>

            <article class="inspiration-card">
                <img src="https://images.unsplash.com/photo-1508296695146-257a814070b4?auto=format&fit=crop&w=1000&q=85" alt="Monture de caractère" loading="lazy">
                <div class="inspiration-card-overlay">
                    <span>03 / CARACTÈRE</span>
                    <h3>Affirmez votre regard.</h3>
                </div>
            </article>

            <article class="inspiration-card">
                <img src="https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=1000&q=85" alt="Portrait et lunettes" loading="lazy">
                <div class="inspiration-card-overlay">
                    <span>04 / INSPIRATION</span>
                    <h3>Chaque regard est unique.</h3>
                </div>
            </article>

            <article class="inspiration-card">
                <img src="https://images.unsplash.com/photo-1483985988355-763728e1935b?auto=format&fit=crop&w=1000&q=85" alt="Style et mode" loading="lazy">
                <div class="inspiration-card-overlay">
                    <span>05 / STYLE</span>
                    <h3>Votre style, votre signature.</h3>
                </div>
            </article>

        </div>
    </div>

    <div class="carousel-progress">
        <span data-carousel-count>01</span>
        <div class="carousel-progress-line"><span data-carousel-progress></span></div>
        <span>05</span>
    </div>
</section>


{{-- SCÈNE 06 : RENCONTRE --}}
<section class="visit-scene" data-scene>
    <div class="visit-image">
        <img
            src="https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=1400&q=85"
            alt="Portrait d'une personne portant des lunettes"
            loading="lazy"
        >
    </div>

    <div class="visit-content" data-reveal>
        <p class="eyebrow">UNE RENCONTRE, UN CONSEIL, UN REGARD</p>
        <h2>Et si nous trouvions ensemble la monture qui vous ressemble ?</h2>
        <p>
            Passez nous voir à Lomé. Nous prendrons le temps de vous écouter
            et de vous accompagner dans votre choix.
        </p>
        <a href="{{ \Illuminate\Support\Facades\Route::has('appointments.create') ? route('appointments.create') : url('/#contact') }}" class="button-light">
            Prendre rendez-vous
            <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
        </a>
    </div>
</section>


{{-- SCÈNE 07 : CONTACT --}}
<section class="contact-scene" id="contact" data-scene>
    <div class="section-kicker" data-reveal>
        <span>05 / NOUS TROUVER</span>
        <span>À BIENTÔT CHEZ NOUS</span>
    </div>

    <div class="contact-layout">
        <div class="contact-copy" data-reveal>
            <p class="eyebrow">OPTIQUE EMMANUEL · LOMÉ</p>
            <h2>Votre prochain regard commence ici.</h2>

            <div class="contact-details">
                <a href="tel:+22890977463">
                    <span class="contact-detail-icon"><i class="fa-solid fa-phone" aria-hidden="true"></i></span>
                    <span><small>Téléphone</small>+228 90 97 74 63</span>
                </a>

                <a href="mailto:emmanueldakou1@gmail.com">
                    <span class="contact-detail-icon"><i class="fa-solid fa-envelope" aria-hidden="true"></i></span>
                    <span><small>E-mail</small>emmanueldakou1@gmail.com</span>
                </a>

                <a href="https://wa.me/22890977463" target="_blank" rel="noopener noreferrer">
                    <span class="contact-detail-icon"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i></span>
                    <span><small>WhatsApp</small>Discuter avec nous</span>
                </a>
            </div>
        </div>

        <div class="contact-map" data-reveal>
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.5313163005558!2d1.1238350749901833!3d6.19340299379425!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x10215bfe01290a29%3A0x76875e0506bb3871!2sOPTIQUE%20EMMANUEL!5e0!3m2!1sfr!2stg!4v1798499500109!5m2!1sfr!2stg"
                title="Localisation d'OPTIQUE EMMANUEL à Lomé"
                loading="lazy"
                referrerpolicy="strict-origin-when-cross-origin"
                allowfullscreen>
            </iframe>

            <div class="map-caption">
                <span>ROUTE VERS SÉGBÉ · LOMÉ</span>
                <a href="https://www.google.com/maps/search/?api=1&query=OPTIQUE+EMMANUEL+Lome+Togo" target="_blank" rel="noopener noreferrer">
                    Ouvrir l'itinéraire
                    <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </div>
</section>

@endsection
