
@extends('layouts.app')

@section('title', 'Nos collections — Optique Emmanuel')
@section('description', 'Découvrez les collections de lunettes de vue, lunettes de soleil et montures chez Optique Emmanuel à Lomé.')

@section('content')

@php
    $totalCategories = $categories->count();
    $totalProducts = $categories->sum('published_products_count');
@endphp

<main class="oe-catalog-page">

    {{-- INTRODUCTION --}}
    
{{-- EXPERIENCE IMMERSIVE : DU FLOU À LA NETTETÉ --}}
<section class="oe-vision-story" id="oeVisionStory">

    <div class="oe-vision-sticky">

        {{-- IMAGE IMMERSIVE --}}
        <div class="oe-vision-background">
            <img
                class="oe-vision-image"
                src="https://images.unsplash.com/photo-1652477631519-fcd55def4e18?auto=format&fit=crop&fm=jpg&q=85&w=2400"
                alt="Portrait d'une femme portant des lunettes"
                fetchpriority="high"
            >

            <div class="oe-vision-overlay"></div>
            <div class="oe-vision-grain"></div>
        </div>

        {{-- IDENTITÉ --}}
        <div class="oe-vision-top">
            <span>OPTIQUE EMMANUEL</span>
            <span>UNE AUTRE FAÇON DE VOIR</span>
        </div>

        {{-- NARRATION --}}
        <div class="oe-vision-content">

            <div class="oe-vision-kicker">
                <span class="oe-vision-kicker-line"></span>
                <span id="oeVisionKicker">ET SI TOUT CHANGEAIT ?</span>
            </div>

            <div class="oe-vision-messages">

                <article class="oe-vision-message is-active" data-step="0">
                    <span class="oe-vision-number">01 — LE REGARD</span>

                    <h1>
                        Parfois, le monde
                        <em>manque de clarté.</em>
                    </h1>

                    <p>
                        Les détails s'effacent. Les contours deviennent flous.
                        Et chaque regard mérite mieux.
                    </p>
                </article>

                <article class="oe-vision-message" data-step="1">
                    <span class="oe-vision-number">02 — LE CHANGEMENT</span>

                    <h2>
                        Puis les détails
                        <em>reprennent leur place.</em>
                    </h2>

                    <p>
                        Le bon accompagnement, la bonne monture,
                        une vision adaptée à vos besoins.
                    </p>
                </article>

                <article class="oe-vision-message" data-step="2">
                    <span class="oe-vision-number">03 — LA CLARTÉ</span>

                    <h2>
                        Le monde retrouve
                        <em>toute sa netteté.</em>
                    </h2>

                    <p>
                        Avec Optique Emmanuel, redécouvrez le plaisir
                        de voir chaque détail.
                    </p>
                </article>

                <article class="oe-vision-message" data-step="3">
                    <span class="oe-vision-number">04 — OPTIQUE EMMANUEL</span>

                    <h2>
                        Votre vision.
                        <em>Notre attention.</em>
                    </h2>

                    <p>
                        Trouvons ensemble les montures qui vous
                        correspondent.
                    </p>

                    <a href="#oe-catalog-categories" class="oe-vision-cta">
                        Explorer nos collections
                        <i class="fa-solid fa-arrow-down-long"></i>
                    </a>
                </article>

            </div>

        </div>

        {{-- PROGRESSION --}}
        <div class="oe-vision-progress">
            <span class="oe-vision-progress-label">VOTRE REGARD ÉVOLUE</span>

            <div class="oe-vision-progress-track">
                <span class="oe-vision-progress-fill"></span>
            </div>

            <span class="oe-vision-progress-count" id="oeVisionCount">01 / 04</span>
        </div>

        <div class="oe-vision-scroll-hint" id="oeVisionHint">
            <span>CONTINUEZ À DÉFILER</span>
            <i class="fa-solid fa-arrow-down"></i>
        </div>

        <span class="oe-vision-image-credit">
            Photographie : Rizky Sabriansyah / Unsplash
        </span>

    </div>

</section>



    {{-- CATEGORIES --}}
    <section class="oe-catalog-categories" id="oe-catalog-categories">

        <div class="oe-catalog-section-heading">

            <div>
                <span class="oe-catalog-eyebrow">
                    <span class="oe-catalog-eyebrow-line"></span>
                    Parcourez nos collections
                </span>

                <h2>
                    Un univers.
                    <span>Plusieurs façons de voir.</span>
                </h2>
            </div>

            <div class="oe-catalog-section-description">
                <p>
                    Choisissez votre univers et découvrez les modèles
                    disponibles dans chacune de nos collections.
                </p>

                <span class="oe-catalog-category-count">
                    {{ str_pad($totalCategories, 2, '0', STR_PAD_LEFT) }}
                    <small>collections</small>
                </span>
            </div>

        </div>


        @if($categories->isNotEmpty())

            <div class="oe-category-grid">

                @foreach($categories as $index => $category)

                    <a
                        href="{{ route('catalog.category', $category) }}"
                        class="oe-category-card {{ $index % 3 === 1 ? 'oe-category-card-tall' : '' }}"
                        style="--category-index: {{ $index }};"
                    >

                        <div class="oe-category-image">

                            @if($category->image)
                                <img
                                    src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($category->image) }}"
                                    alt="{{ $category->name }}"
                                    loading="lazy"
                                >
                            @else
                                <div class="oe-category-image-fallback">
                                    <img
                                        src="{{ asset('images/brand/favicon.png') }}"
                                        alt=""
                                    >
                                </div>
                            @endif

                            <span class="oe-category-image-overlay"></span>

                            <span class="oe-category-index">
                                {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                            </span>

                            <span class="oe-category-arrow">
                                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                            </span>

                        </div>

                        <div class="oe-category-info">

                            <div class="oe-category-name">
                                <h3>{{ $category->name }}</h3>

                                @if($category->description)
                                    <p>{{ $category->description }}</p>
                                @endif
                            </div>

                            <div class="oe-category-meta">
                                <span>
                                    {{ $category->published_products_count }}
                                    {{ $category->published_products_count > 1 ? 'modèles' : 'modèle' }}
                                </span>

                                <span class="oe-category-link">
                                    Découvrir
                                    <i class="fa-solid fa-arrow-right"></i>
                                </span>
                            </div>

                        </div>

                    </a>

                @endforeach

            </div>

        @else

            <div class="oe-catalog-empty">
                <img
                    src="{{ asset('images/brand/favicon.png') }}"
                    alt=""
                >

                <h3>Nos collections arrivent bientôt.</h3>

                <p>
                    Nous préparons actuellement nos collections.
                    Revenez découvrir prochainement nos modèles.
                </p>
            </div>

        @endif

    </section>


    {{-- BANDEAU FINAL --}}
    <section class="oe-catalog-cta">

        <div class="oe-catalog-cta-content">
            <span class="oe-catalog-eyebrow">
                L'équipe Optique Emmanuel
            </span>

            <h2>
                Besoin d'un
                <span>conseil éclairé ?</span>
            </h2>

            <p>
                Notre équipe est disponible pour vous accompagner
                dans le choix de vos lunettes.
            </p>

            <a
                href="https://wa.me/22890977463"
                target="_blank"
                rel="noopener noreferrer"
                class="oe-catalog-cta-link"
            >
                Échanger avec un conseiller
                <i class="fa-solid fa-arrow-up-right-from-square"></i>
            </a>
        </div>

        <div class="oe-catalog-cta-mark">
            <img
                src="{{ asset('images/brand/favicon.png') }}"
                alt=""
            >
        </div>

    </section>

</main>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const story = document.getElementById('oeVisionStory');

    if (!story) return;

    const messages = [...story.querySelectorAll('.oe-vision-message')];
    const kicker = story.querySelector('#oeVisionKicker');
    const count = story.querySelector('#oeVisionCount');
    const hint = story.querySelector('#oeVisionHint');

    const labels = [
        'ET SI TOUT CHANGEAIT ?',
        'LE CHANGEMENT COMMENCE',
        'REDÉCOUVREZ CHAQUE DÉTAIL',
        'OPTIQUE EMMANUEL'
    ];

    let ticking = false;
    let currentStep = -1;

    const clamp = (value, min, max) =>
        Math.min(Math.max(value, min), max);

    function updateVisionStory() {
        const rect = story.getBoundingClientRect();
        const scrollableDistance = story.offsetHeight - window.innerHeight;

        const progress = clamp(
            -rect.top / scrollableDistance,
            0,
            1
        );

        story.style.setProperty('--vision-progress', progress.toFixed(4));

        const step = Math.min(
            3,
            Math.floor(progress * 4)
        );

        if (step !== currentStep) {
            currentStep = step;

            messages.forEach((message, index) => {
                message.classList.toggle('is-active', index === step);
            });

            kicker.textContent = labels[step];
            count.textContent = `0${step + 1} / 04`;
        }

        hint.classList.toggle('is-hidden', progress > .08);
        ticking = false;
    }

    function requestUpdate() {
        if (!ticking) {
            window.requestAnimationFrame(updateVisionStory);
            ticking = true;
        }
    }

    window.addEventListener('scroll', requestUpdate, { passive: true });
    window.addEventListener('resize', requestUpdate);

    updateVisionStory();
});
</script>
@endpush

@endsection
