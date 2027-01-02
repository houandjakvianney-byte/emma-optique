<?php

namespace App\Filament\Widgets;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use Filament\Widgets\Widget;

class CommandCenter extends Widget
{
    protected string $view = 'filament.widgets.command-center';

    protected static ?int $sort = 1;

    protected int|string|array $columnSpan = 'full';

    protected function getViewData(): array
    {
        $totalVariants = ProductVariant::query()
            ->where('is_active', true)
            ->count();

        $healthyStock = ProductVariant::query()
            ->where('is_active', true)
            ->where('stock_quantity', '>', 5)
            ->count();

        $lowStock = ProductVariant::query()
            ->where('is_active', true)
            ->whereBetween('stock_quantity', [1, 5])
            ->count();

        $outOfStock = ProductVariant::query()
            ->where('is_active', true)
            ->where('stock_quantity', '<=', 0)
            ->count();

        $healthyPercent = $totalVariants > 0
            ? round(($healthyStock / $totalVariants) * 100, 1)
            : 0;

        $lowPercent = $totalVariants > 0
            ? round(($lowStock / $totalVariants) * 100, 1)
            : 0;

        return [
            'products' => Product::query()->count(),

            'categories' => Category::query()
                ->where('is_active', true)
                ->count(),

            'stockUnits' => ProductVariant::query()
                ->where('is_active', true)
                ->sum('stock_quantity'),

            'totalVariants' => $totalVariants,
            'healthyStock' => $healthyStock,
            'lowStock' => $lowStock,
            'outOfStock' => $outOfStock,
            'healthyPercent' => $healthyPercent,
            'lowPercent' => $lowPercent,
            'healthyAndLowPercent' => $healthyPercent + $lowPercent,
        ];
    }
}
