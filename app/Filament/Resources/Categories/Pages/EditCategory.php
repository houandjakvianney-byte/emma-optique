<?php

namespace App\Filament\Resources\Categories\Pages;

use App\Filament\Resources\Categories\CategoryResource;
use App\Models\Category;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditCategory extends EditRecord
{
    protected static string $resource = CategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->label('Mettre dans la corbeille')
                ->visible(
                    fn (Category $record): bool =>
                        ! $record->products()->withTrashed()->exists()
                )
                ->requiresConfirmation()
                ->modalHeading('Mettre cette catégorie dans la corbeille ?')
                ->modalDescription(
                    'La catégorie pourra être restaurée ultérieurement.'
                ),

            ForceDeleteAction::make()
                ->label('Supprimer définitivement')
                ->visible(
                    fn (Category $record): bool =>
                        $record->trashed()
                        && ! $record->products()->withTrashed()->exists()
                )
                ->requiresConfirmation()
                ->modalHeading('Supprimer définitivement cette catégorie ?')
                ->modalDescription(
                    'Cette opération est irréversible.'
                ),

            RestoreAction::make()
                ->label('Restaurer la catégorie')
                ->visible(
                    fn (Category $record): bool => $record->trashed()
                ),
        ];
    }
}