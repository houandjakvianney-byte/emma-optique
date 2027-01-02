
@extends('layouts.app')

@section('title', $category->name . ' — Optique Emmanuel')
@section('description', $category->description ?: 'Découvrez notre collection ' . $category->name . ' chez Optique Emmanuel à Lomé.')

@section('content')

@php
    $categoryImage = $category->image
        ? \Illuminate\Support\Facades\Storage::disk('public')->url($category->image)
        : null;
@endphp

<main class="oe-collection-page">

    {{-- EN-TÊTE DE COLLECTION --}}
    <section class="oe-collection-hero">

        <div class="oe-collection-breadcrumb">
            <a href="{{ route('home') }}">Accueil</a>
            <i class="fa-solid fa-chevron-right"></i>
            <a href="{{ route('catalog.index') }}">Catalogue</a>
            <i class="fa-solid fa-chevron-right"></i>
            <span>{{ $category->name }}</span>
        </div>

        <div class="oe-collection-hero-inner">

            <div class="oe-collection-heading">

                <span class="oe-catalog-eyebrow">
                    <span class="oe-catalog-eyebrow-line"></span>
                    Notre collection
                </span>

                <h1>{{ $category->name }}<span>.</span></h1>

                @if($category->description)
                    <p>{{ $category->description }}</p>
                @else
                    <p>
                        Découvrez notre sélection de modèles soigneusement
                        choisis pour associer style, confort et personnalité.
                    </p>
                @endif

                <div class="oe-collection-total">
                    <span class="oe-collection-total-number">
                        {{ str_pad($products->total(), 2, '0', STR_PAD_LEFT) }}
                    </span>
                    <span>
                        {{ $products->total() > 1 ? 'modèles disponibles' : 'modèle disponible' }}
                    </span>
                </div>

            </div>

            <div class="oe-collection-visual">

                @if($categoryImage)
                    <img
                        src="{{ $categoryImage }}"
                        alt="{{ $category->name }}"
                        fetchpriority="high"
                    >
                @else
                    <div class="oe-collection-fallback">
                        <img src="{{ asset('images/brand/favicon.png') }}" alt="">
                    </div>
                @endif

                <span class="oe-collection-visual-caption">
                    OPTIQUE EMMANUEL · LOMÉ
                </span>

            </div>

        </div>
    </section>


    {{-- LISTE DES PRODUITS --}}
    <section class="oe-collection-products">

        <div class="oe-collection-products-heading">

            <div>
                <span class="oe-catalog-eyebrow">
                    <span class="oe-catalog-eyebrow-line"></span>
                    Sélection de la collection
                </span>

                <h2>Les modèles <span>à découvrir.</span></h2>
            </div>

            <div class="oe-collection-results">
                @if($products->total() > 0)
                    {{ $products->firstItem() }}–{{ $products->lastItem() }}
                    sur {{ $products->total() }} modèles
                @else
                    Aucun modèle disponible
                @endif
            </div>

        </div>


        @if($products->isNotEmpty())

            <div class="oe-collection-grid">

                @foreach($products as $index => $product)

                    @php
                        $productImage = $product->generalImages
                            ->sortBy('sort_order')
                            ->first();
                    @endphp

                    <a
                        href="{{ route('products.show', $product) }}"
                        class="oe-collection-product"
                        style="--product-index: {{ $index }};"
                    >

                        <div class="oe-collection-product-visual">

                            @if($productImage)
                                <img
                                    src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($productImage->image_path) }}"
                                    alt="{{ $productImage->alt_text ?: $product->name }}"
                                    loading="lazy"
                                >
                            @else
                                <div class="oe-collection-product-fallback">
                                    <img
                                        src="{{ asset('images/brand/favicon.png') }}"
                                        alt=""
                                    >
                                </div>
                            @endif

                            <span class="oe-collection-product-number">
                                {{ str_pad(($products->firstItem() ?? 1) + $index, 2, '0', STR_PAD_LEFT) }}
                            </span>

                            <span class="oe-collection-product-action">
                                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                            </span>

                        </div>

                        <div class="oe-collection-product-info">

                            @if($product->brand)
                                <span class="oe-collection-product-brand">
                                    {{ $product->brand }}
                                </span>
                            @endif

                            <h3>{{ $product->name }}</h3>

                            <div class="oe-collection-product-bottom">

                                @if($product->reference)
                                    <span>Réf. {{ $product->reference }}</span>
                                @else
                                    <span>Collection Optique Emmanuel</span>
                                @endif

                                <span class="oe-collection-product-link">
                                    Découvrir
                                    <i class="fa-solid fa-arrow-right"></i>
                                </span>

                            </div>

                        </div>

                    </a>

                @endforeach

            </div>

            {{-- PAGINATION --}}
            @if($products->hasPages())
                <div class="oe-collection-pagination">
                    {{ $products->links() }}
                </div>
            @endif

        @else

            <div class="oe-collection-empty">

                <img
                    src="{{ asset('images/brand/favicon.png') }}"
                    alt=""
                >

                <h3>Cette collection se prépare.</h3>

                <p>
                    Aucun modèle n'est actuellement disponible dans cette
                    catégorie. Nous vous invitons à découvrir nos autres collections.
                </p>

                <a href="{{ route('catalog.index') }}">
                    Voir toutes les collections
                    <i class="fa-solid fa-arrow-right"></i>
                </a>

            </div>

        @endif

    </section>


    {{-- RETOUR AU CATALOGUE --}}
    <section class="oe-collection-footer">

        <a href="{{ route('catalog.index') }}">
            <i class="fa-solid fa-arrow-left"></i>
            Retour à toutes les collections
        </a>

        <span>OPTIQUE EMMANUEL · L'ART DE MIEUX VOIR</span>

    </section>

</main>

@endsection
