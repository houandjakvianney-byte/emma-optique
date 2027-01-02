<?php

namespace App\Filament\Resources\Products\Pages;

use App\Filament\Resources\Products\ProductResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditProduct extends EditRecord
{
    protected static string $resource = ProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->label('Mettre dans la corbeille')
                ->requiresConfirmation()
                ->modalHeading('Mettre ce produit dans la corbeille ?')
                ->modalDescription(
                    'Le produit pourra être restauré ultérieurement.'
                ),

            ForceDeleteAction::make()
                ->label('Supprimer définitivement')
                ->visible(fn (): bool => $this->getRecord()->trashed())
                ->requiresConfirmation()
                ->modalHeading('Supprimer définitivement ce produit ?')
                ->modalDescription(
                    'Cette opération est irréversible. Les variantes et les photos associées seront également supprimées.'
                ),

            RestoreAction::make()
                ->label('Restaurer le produit')
                ->visible(fn (): bool => $this->getRecord()->trashed()),
        ];
    }
}
