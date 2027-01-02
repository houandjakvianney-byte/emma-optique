<?php

namespace App\Filament\Widgets;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use Carbon\Carbon;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Database\Eloquent\Builder;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $productsCount = Product::query()->count();

        $categoriesCount = Category::query()
            ->where('is_active', true)
            ->count();

        $variantsInStock = ProductVariant::query()
            ->where('is_active', true)
            ->where('stock_quantity', '>', 0)
            ->count();

        $lowStockVariants = ProductVariant::query()
            ->where('is_active', true)
            ->where('stock_quantity', '<=', 5)
            ->count();

        return [
            Stat::make('PRODUITS', $productsCount)
                ->description('Inventaire global')
                ->descriptionIcon('heroicon-o-shopping-bag')
                ->chart($this->getWeeklyActivity(Product::query()))
                ->color('primary'),

            Stat::make('CATÉGORIES', $categoriesCount)
                ->description('Catégories opérationnelles')
                ->descriptionIcon('heroicon-o-tag')
                ->chart($this->getWeeklyActivity(
                    Category::query()->where('is_active', true)
                ))
                ->color('info'),

            Stat::make('VARIANTES EN STOCK', $variantsInStock)
                ->description('Unités disponibles par variante')
                ->descriptionIcon('heroicon-o-cube')
                ->chart($this->getWeeklyActivity(
                    ProductVariant::query()
                        ->where('is_active', true)
                        ->where('stock_quantity', '>', 0)
                ))
                ->color('success'),

            Stat::make('STOCK À SURVEILLER', $lowStockVariants)
                ->description('5 unités ou moins')
                ->descriptionIcon('heroicon-o-exclamation-triangle')
                ->color($lowStockVariants > 0 ? 'warning' : 'success'),
        ];
    }

    private function getWeeklyActivity(Builder $query): array
    {
        $startDate = now()->subDays(6)->startOfDay();

        $activity = (clone $query)
            ->where('created_at', '>=', $startDate)
            ->selectRaw('DATE(created_at) as day, COUNT(*) as total')
            ->groupBy('day')
            ->pluck('total', 'day');

        $values = [];

        for ($i = 6; $i >= 0; $i--) {
            $day = now()->subDays($i)->toDateString();
            $values[] = (int) ($activity[$day] ?? 0);
        }

        return $values;
    }
}
