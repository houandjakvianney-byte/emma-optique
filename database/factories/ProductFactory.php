<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->unique()->randomElement([
            'Monture classique',
            'Monture élégante',
            'Lunettes de soleil premium',
            'Monture rectangulaire',
            'Monture ronde',
            'Lunettes de lecture',
            'Monture légère',
        ]) . ' ' . fake()->unique()->numberBetween(1, 9999);

        return [
            'category_id' => Category::factory(),
            'name' => $name,
            'slug' => Str::slug($name),
            'reference' => 'OE-' . fake()->unique()->numerify('###-###'),
            'brand' => fake()->optional()->randomElement([
                'Ray-Ban',
                'Vogue',
                'Hugo Boss',
                'Guess',
                'Sans marque',
            ]),
            'description' => fake()->paragraph(),
            'frame_shape' => fake()->randomElement([
                'Ronde',
                'Carrée',
                'Rectangulaire',
                'Ovale',
                'Aviateur',
                'Papillon',
            ]),
            'material' => fake()->randomElement([
                'Acétate',
                'Métal',
                'Titane',
                'Plastique',
                'Mixte',
            ]),
            'gender' => fake()->randomElement([
                'Homme',
                'Femme',
                'Unisexe',
                'Enfant',
            ]),
            'status' => 'published',
            'is_featured' => fake()->boolean(20),
            'published_at' => now(),
        ];
    }

    public function draft(): static
    {
        return $this->state(fn () => [
            'status' => 'draft',
            'published_at' => null,
        ]);
    }

    public function archived(): static
    {
        return $this->state(fn () => [
            'status' => 'archived',
        ]);
    }

    public function featured(): static
    {
        return $this->state(fn () => [
            'is_featured' => true,
        ]);
    }
}
