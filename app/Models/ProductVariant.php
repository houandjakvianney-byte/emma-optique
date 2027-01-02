<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class ProductVariant extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'sku',
        'color_name',
        'color_hex',
        'attributes',
        'price',
        'stock_quantity',
        'is_active',
    ];

    protected static function booted(): void
    {
        static::creating(function (ProductVariant $variant): void {
            // Ne générer un SKU que s'il n'a pas déjà été fourni.
            if (! empty($variant->sku)) {
                return;
            }

            // Récupérer le produit associé.
            $product = $variant->product
                ?? Product::findOrFail($variant->product_id);

            // Construire le suffixe à partir de la couleur.
            $suffix = $variant->color_name === 'Standard'
                ? 'STD'
                : Str::upper(Str::slug($variant->color_name));

            if ($suffix === '') {
                $suffix = 'VAR';
            }

            // Construire le SKU de base.
            $reference = Str::upper(Str::slug($product->reference));

            $baseSku = $reference . '-' . $suffix;

            // Respecter la limite de 100 caractères de la colonne SKU.
            $baseSku = Str::limit($baseSku, 100, '');

            // Garantir l'unicité du SKU.
            $sku = $baseSku;
            $counter = 2;

            while (static::where('sku', $sku)->exists()) {
                $ending = '-' . $counter;

                $sku = Str::limit(
                    $baseSku,
                    100 - strlen($ending),
                    ''
                ) . $ending;

                $counter++;
            }

            $variant->sku = $sku;
        });
    }

    protected function casts(): array
    {
        return [
            'attributes' => 'array',
            'price' => 'decimal:2',
            'stock_quantity' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class);
    }

    public function isInStock(): bool
    {
        return $this->is_active && $this->stock_quantity > 0;
    }
}
