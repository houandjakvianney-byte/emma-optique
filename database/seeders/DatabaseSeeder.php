<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Lunettes de vue',
                'slug' => 'lunettes-de-vue',
                'description' => 'Des montures adaptées à votre correction visuelle et à votre style.',
                'sort_order' => 1,
            ],
            [
                'name' => 'Lunettes de soleil',
                'slug' => 'lunettes-de-soleil',
                'description' => 'Des lunettes pour protéger vos yeux du soleil avec élégance.',
                'sort_order' => 2,
            ],
            [
                'name' => 'Lentilles de contact',
                'slug' => 'lentilles-de-contact',
                'description' => 'Des solutions de correction visuelle discrètes et pratiques.',
                'sort_order' => 3,
            ],
            [
                'name' => 'Accessoires optiques',
                'slug' => 'accessoires-optiques',
                'description' => 'Les accessoires indispensables pour vos lunettes.',
                'sort_order' => 4,
            ],
        ];

                foreach ($categories as $categoryData) {
            $category = Category::withTrashed()->firstOrNew([
                'slug' => $categoryData['slug'],
            ]);

            if (! $category->exists) {
                $category->fill([
                    'name' => $categoryData['name'],
                    'description' => $categoryData['description'],
                    'is_active' => true,
                    'sort_order' => $categoryData['sort_order'],
                ]);

                $category->save();
            } elseif ($category->trashed()) {
                $category->restore();
            }
        }

        $products = [
            [
                'category' => 'lunettes-de-vue',
                'name' => 'Monture Élégance Classique',
                'reference' => 'OE-LV-001',
                'brand' => 'Sans marque',
                'description' => 'Une monture élégante et polyvalente, idéale pour un usage quotidien.',
                'frame_shape' => 'Rectangulaire',
                'material' => 'Acétate',
                'gender' => 'Unisexe',
                'featured' => true,
                'variants' => [
                    ['color' => 'Noir', 'hex' => '#171717', 'stock' => 12, 'price' => 25000],
                    ['color' => 'Marron', 'hex' => '#795548', 'stock' => 5, 'price' => 25000],
                ],
            ],
            [
                'category' => 'lunettes-de-vue',
                'name' => 'Monture Vision Moderne',
                'reference' => 'OE-LV-002',
                'brand' => 'Sans marque',
                'description' => 'Une monture moderne au design raffiné et confortable.',
                'frame_shape' => 'Ronde',
                'material' => 'Métal',
                'gender' => 'Unisexe',
                'featured' => true,
                'variants' => [
                    ['color' => 'Doré', 'hex' => '#D4AF37', 'stock' => 8, 'price' => 35000],
                    ['color' => 'Argenté', 'hex' => '#C0C0C0', 'stock' => 3, 'price' => 35000],
                ],
            ],
            [
                'category' => 'lunettes-de-vue',
                'name' => 'Monture Légèreté',
                'reference' => 'OE-LV-003',
                'brand' => 'Sans marque',
                'description' => 'Une monture légère pensée pour un confort au quotidien.',
                'frame_shape' => 'Ovale',
                'material' => 'Titane',
                'gender' => 'Femme',
                'featured' => false,
                'variants' => [
                    ['color' => 'Noir', 'hex' => '#171717', 'stock' => 0, 'price' => 45000],
                    ['color' => 'Doré', 'hex' => '#D4AF37', 'stock' => 2, 'price' => 45000],
                ],
            ],
            [
                'category' => 'lunettes-de-vue',
                'name' => 'Monture Junior',
                'reference' => 'OE-LV-004',
                'brand' => 'Sans marque',
                'description' => 'Une monture adaptée aux enfants, pratique et confortable.',
                'frame_shape' => 'Rectangulaire',
                'material' => 'Plastique',
                'gender' => 'Enfant',
                'featured' => false,
                'variants' => [
                    ['color' => 'Bleu', 'hex' => '#2563EB', 'stock' => 10, 'price' => 18000],
                    ['color' => 'Noir', 'hex' => '#171717', 'stock' => 6, 'price' => 18000],
                ],
            ],
            [
                'category' => 'lunettes-de-soleil',
                'name' => 'Solaire Aviateur',
                'reference' => 'OE-SO-001',
                'brand' => 'Sans marque',
                'description' => 'Des lunettes de soleil au style aviateur intemporel.',
                'frame_shape' => 'Aviateur',
                'material' => 'Métal',
                'gender' => 'Unisexe',
                'featured' => true,
                'variants' => [
                    ['color' => 'Doré', 'hex' => '#D4AF37', 'stock' => 15, 'price' => 30000],
                    ['color' => 'Noir', 'hex' => '#171717', 'stock' => 4, 'price' => 30000],
                ],
            ],
            [
                'category' => 'lunettes-de-soleil',
                'name' => 'Solaire Prestige',
                'reference' => 'OE-SO-002',
                'brand' => 'Sans marque',
                'description' => 'Une paire de lunettes de soleil au design affirmé.',
                'frame_shape' => 'Carrée',
                'material' => 'Acétate',
                'gender' => 'Homme',
                'featured' => true,
                'variants' => [
                    ['color' => 'Noir', 'hex' => '#171717', 'stock' => 7, 'price' => 40000],
                    ['color' => 'Marron', 'hex' => '#795548', 'stock' => 9, 'price' => 40000],
                ],
            ],
            [
                'category' => 'lentilles-de-contact',
                'name' => 'Lentilles de contact standard',
                'reference' => 'OE-LC-001',
                'brand' => 'Sans marque',
                'description' => 'Lentilles de contact. Les paramètres et disponibilités sont à confirmer auprès du centre.',
                'frame_shape' => null,
                'material' => null,
                'gender' => 'Unisexe',
                'featured' => false,
                'variants' => [
                    ['color' => 'Standard', 'hex' => null, 'stock' => 5, 'price' => 20000],
                ],
            ],
            [
                'category' => 'accessoires-optiques',
                'name' => 'Étui de protection',
                'reference' => 'OE-AC-001',
                'brand' => 'Sans marque',
                'description' => 'Un étui pratique pour protéger et transporter vos lunettes.',
                'frame_shape' => null,
                'material' => 'Mixte',
                'gender' => 'Unisexe',
                'featured' => false,
                'variants' => [
                    ['color' => 'Noir', 'hex' => '#171717', 'stock' => 20, 'price' => 5000],
                    ['color' => 'Marron', 'hex' => '#795548', 'stock' => 12, 'price' => 5000],
                ],
            ],
        ];

        foreach ($products as $productData) {
            $category = Category::where(
                'slug',
                $productData['category']
            )->firstOrFail();

            $product = Product::withTrashed()->firstOrNew([
    'reference' => $productData['reference'],
]);

if (! $product->exists) {
    $product->fill([
        'category_id' => $category->id,
        'name' => $productData['name'],
        'slug' => $productData['reference'],
        'brand' => $productData['brand'],
        'description' => $productData['description'],
        'frame_shape' => $productData['frame_shape'],
        'material' => $productData['material'],
        'gender' => $productData['gender'],
        'status' => 'published',
        'is_featured' => $productData['featured'],
        'published_at' => now(),
    ]);

    $product->save();
} elseif ($product->trashed()) {
    $product->restore();
}

            foreach ($productData['variants'] as $variantData) {
                $product->variants()->firstOrCreate(
                    ['color_name' => $variantData['color']],
                    [
                        'color_hex' => $variantData['hex'],
                        'price' => $variantData['price'],
                        'stock_quantity' => $variantData['stock'],
                        'is_active' => true,
                    ]
                );
            }
        }
    }
}