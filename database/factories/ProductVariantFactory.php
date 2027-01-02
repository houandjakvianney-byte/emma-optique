<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProductVariant>
 */
class ProductVariantFactory extends Factory
{
    public function definition(): array
    {
        return [
            'product_id' => Product::factory(),

            // Le SKU sera généré automatiquement par ProductVariant.
            'color_name' => fake()->randomElement([
                'Standard',
                'Noir',
                'Doré',
                'Argenté',
                'Marron',
                'Bleu',
                'Transparent',
            ]),

            'color_hex' => fake()->optional()->hexColor(),
            'attributes' => null,

            // Prix interne indicatif, jamais destiné à l'affichage public.
            'price' => fake()->optional(0.7)->numberBetween(10000, 150000),

            'stock_quantity' => fake()->numberBetween(0, 50),
            'is_active' => true,
        ];
    }

    public function outOfStock(): static
    {
        return $this->state(fn () => [
            'stock_quantity' => 0,
        ]);
    }

    public function lowStock(): static
    {
        return $this->state(fn () => [
            'stock_quantity' => fake()->numberBetween(1, 5),
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn () => [
            'is_active' => false,
        ]);
    }
}