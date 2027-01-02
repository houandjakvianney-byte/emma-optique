<?php

namespace Tests\Feature\Catalog;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductCatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_category_factory_creates_a_valid_category(): void
    {
        $category = Category::factory()->create();

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => $category->name,
            'slug' => $category->slug,
            'is_active' => true,
        ]);
    }

    public function test_product_factory_creates_a_product_with_a_category(): void
    {
        $product = Product::factory()->create();

        $this->assertNotNull($product->category_id);
        $this->assertNotNull($product->reference);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'category_id' => $product->category_id,
            'reference' => $product->reference,
        ]);
    }

    public function test_standard_variant_generates_its_sku_automatically(): void
    {
        $product = Product::factory()->create([
            'reference' => 'OE-TEST-001',
        ]);

        $variant = ProductVariant::factory()
            ->for($product)
            ->create([
                'color_name' => 'Standard',
            ]);

        $this->assertSame('OE-TEST-001-STD', $variant->sku);

        $this->assertDatabaseHas('product_variants', [
            'product_id' => $product->id,
            'sku' => 'OE-TEST-001-STD',
        ]);
    }

    public function test_multiple_color_variants_generate_distinct_skus(): void
    {
        $product = Product::factory()->create([
            'reference' => 'OE-TEST-002',
        ]);

        $blackVariant = ProductVariant::factory()
            ->for($product)
            ->create([
                'color_name' => 'Noir',
            ]);

        $goldVariant = ProductVariant::factory()
            ->for($product)
            ->create([
                'color_name' => 'Doré',
            ]);

        $this->assertSame('OE-TEST-002-NOIR', $blackVariant->sku);
        $this->assertSame('OE-TEST-002-DORE', $goldVariant->sku);

        $this->assertNotSame(
            $blackVariant->sku,
            $goldVariant->sku
        );
    }

    public function test_variant_stock_states_work_correctly(): void
    {
        $product = Product::factory()->create();

        $outOfStockVariant = ProductVariant::factory()
            ->for($product)
            ->outOfStock()
            ->create();

        $lowStockVariant = ProductVariant::factory()
            ->for($product)
            ->lowStock()
            ->create();

        $this->assertSame(0, $outOfStockVariant->stock_quantity);

        $this->assertGreaterThanOrEqual(
            1,
            $lowStockVariant->stock_quantity
        );

        $this->assertLessThanOrEqual(
            5,
            $lowStockVariant->stock_quantity
        );
    }

    public function test_product_can_be_soft_deleted_and_restored(): void
    {
        $product = Product::factory()->create();

        $product->delete();

        $this->assertSoftDeleted('products', [
            'id' => $product->id,
        ]);

        $product->restore();

        $this->assertNotSoftDeleted('products', [
            'id' => $product->id,
        ]);
    }
}
