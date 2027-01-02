<?php

namespace App\Filament\Resources\Products\Pages;

use App\Filament\Resources\Products\ProductResource;
use Filament\Resources\Pages\CreateRecord;

class CreateProduct extends CreateRecord
{
    protected static string $resource = ProductResource::class;

    /**
     * Prépare les données avant la création du produit.
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Les champs temporaires ne correspondent pas
        // aux colonnes de la table products.
        unset(
            $data['variant_mode'],
            $data['standard_price'],
            $data['standard_stock_quantity'],
        );

        // Gérer la date de publication selon le statut.
        if (($data['status'] ?? 'draft') !== 'published') {
            $data['published_at'] = null;
        } elseif (empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        return $data;
    }

    /**
     * Crée la variante technique Standard si nécessaire.
     */
    protected function afterCreate(): void
    {
        $formData = $this->data;

        // Les produits multicolores possèdent déjà leurs variantes
        // enregistrées par le Repeater de Filament.
        if (($formData['variant_mode'] ?? 'standard') !== 'standard') {
            return;
        }

        // Création de la variante Standard.
        // Le modèle ProductVariant générera automatiquement son SKU.
        $this->record->variants()->create([
            'color_name' => 'Standard',
            'color_hex' => null,
            'price' => $formData['standard_price'] ?? null,
            'stock_quantity' => (int) ($formData['standard_stock_quantity'] ?? 0),
            'is_active' => true,
        ]);
    }
}
