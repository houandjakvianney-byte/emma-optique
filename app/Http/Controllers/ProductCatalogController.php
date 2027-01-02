<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\View\View;

class ProductCatalogController extends Controller
{
    /**
     * Produits publiés uniquement.
     */
    private function publishedProducts()
    {
        return Product::query()
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    /**
     * Page d'accueil.
     */
    public function home(): View
    {
        $categories = Category::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $featuredProducts = $this->publishedProducts()
            ->with(['category', 'generalImages'])
            ->where('is_featured', true)
            ->latest('published_at')
            ->take(8)
            ->get();

        $latestProducts = $this->publishedProducts()
            ->with(['category', 'generalImages'])
            ->latest('published_at')
            ->take(8)
            ->get();

        return view('pages.home', compact(
            'categories',
            'featuredProducts',
            'latestProducts'
        ));
    }

    /**
     * Toutes les catégories du catalogue.
     */
    public function index(): View
    {
        $categories = Category::query()
            ->where('is_active', true)
            ->withCount([
                'products as published_products_count' => function ($query) {
                    $query->where('status', 'published')
                        ->whereNotNull('published_at')
                        ->where('published_at', '<=', now());
                },
            ])
            ->orderBy('sort_order')
            ->get();

        return view('catalog.index', compact('categories'));
    }

    /**
     * Produits d'une catégorie.
     */
    public function category(Category $category): View
    {
        abort_unless($category->is_active, 404);

        $products = $this->publishedProducts()
            ->with(['category', 'generalImages'])
            ->where('category_id', $category->id)
            ->latest('published_at')
            ->paginate(12);

        return view('catalog.category', compact(
            'category',
            'products'
        ));
    }

    /**
     * Fiche détaillée d'un produit.
     */
    public function show(Product $product): View
    {
        abort_unless(
            $product->status === 'published'
            && $product->published_at !== null
            && $product->published_at->lte(now())
            && $product->category?->is_active,
            404
        );

        $product->load([
    'category',
    'generalImages',
    'variants' => function ($query) {
        $query->select([
            'id',
            'product_id',
            'sku',
            'color_name',
            'color_hex',
            'attributes',
            'stock_quantity',
            'is_active',
        ]);
    },
    'variants.images',
]);

        $relatedProducts = $this->publishedProducts()
            ->with(['category', 'generalImages'])
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->latest('published_at')
            ->take(4)
            ->get();

        return view('catalog.show', compact(
            'product',
            'relatedProducts'
        ));
    }
}
