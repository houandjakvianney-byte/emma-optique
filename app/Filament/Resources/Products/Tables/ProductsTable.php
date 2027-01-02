<?php

namespace App\Filament\Resources\Products\Tables;

use App\Models\Product;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                // PHOTO PRINCIPALE
                ImageColumn::make('primary_image')
                    ->label('Photo')
                    ->getStateUsing(
                        fn (Product $record): ?string =>
                            $record->generalImages()
                                ->where('is_primary', true)
                                ->value('image_path')
                            ?? $record->generalImages()
                                ->orderBy('sort_order')
                                ->value('image_path')
                    )
                    ->disk('public')
                    ->square()
                    ->size(55),

                // IDENTIFICATION
                TextColumn::make('name')
                    ->label('Produit')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->description(
                        fn (Product $record): string =>
                            $record->reference ?? 'Sans référence'
                    ),

                TextColumn::make('category.name')
                    ->label('Catégorie')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('info'),

                TextColumn::make('brand')
                    ->label('Marque')
                    ->searchable()
                    ->placeholder('Non renseignée')
                    ->toggleable(),

                // VARIANTES
                TextColumn::make('variants_count')
                    ->label('Variantes')
                    ->counts('variants')
                    ->badge()
                    ->color('gray')
                    ->sortable(),

                // STOCK TOTAL
                TextColumn::make('variants_stock_quantity_sum')
                    ->label('Stock total')
                    ->sum('variants', 'stock_quantity')
                    ->badge()
                    ->color(
                        fn ($state): string =>
                            (int) $state > 0 ? 'success' : 'danger'
                    )
                    ->sortable(),

                // PRIX INTERNES UNIQUEMENT DANS L'ADMINISTRATION
                TextColumn::make('internal_price_summary')
                    ->label('Prix interne indicatif')
                    ->state(function (Product $record): string {
                        $prices = $record->variants()
                            ->whereNotNull('price')
                            ->pluck('price')
                            ->map(fn ($price): float => (float) $price)
                            ->sort()
                            ->values();

                        if ($prices->isEmpty()) {
                            return 'Non renseigné';
                        }

                        $minimum = $prices->first();
                        $maximum = $prices->last();

                        if ($minimum === $maximum) {
                            return number_format(
                                $minimum,
                                0,
                                ',',
                                ' '
                            ) . ' FCFA';
                        }

                        return 'De ' . number_format(
                            $minimum,
                            0,
                            ',',
                            ' '
                        ) . ' à ' . number_format(
                            $maximum,
                            0,
                            ',',
                            ' '
                        ) . ' FCFA';
                    })
                    ->toggleable(),

                // PUBLICATION
                TextColumn::make('status')
                    ->label('Statut')
                    ->badge()
                    ->formatStateUsing(
                        fn (string $state): string => match ($state) {
                            'draft' => 'Brouillon',
                            'published' => 'Publié',
                            'archived' => 'Archivé',
                            default => ucfirst($state),
                        }
                    )
                    ->color(
                        fn (string $state): string => match ($state) {
                            'draft' => 'gray',
                            'published' => 'success',
                            'archived' => 'warning',
                            default => 'gray',
                        }
                    )
                    ->sortable(),

                IconColumn::make('is_featured')
                    ->label('Mis en avant')
                    ->boolean()
                    ->sortable(),

                TextColumn::make('published_at')
                    ->label('Date de publication')
                    ->dateTime('d/m/Y à H:i')
                    ->placeholder('Non publié')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('created_at')
                    ->label('Créé le')
                    ->dateTime('d/m/Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

            ])

            // FILTRES
            ->filters([
                SelectFilter::make('category')
                    ->label('Catégorie')
                    ->relationship('category', 'name')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('status')
                    ->label('Statut')
                    ->options([
                        'draft' => 'Brouillon',
                        'published' => 'Publié',
                        'archived' => 'Archivé',
                    ]),

                TrashedFilter::make()
                    ->label('Corbeille'),
            ])

            // ACTIONS SUR CHAQUE PRODUIT
            ->recordActions([
                EditAction::make()
                    ->label('Modifier'),

                DeleteAction::make()
                    ->label('Mettre dans la corbeille')
                    ->requiresConfirmation()
                    ->modalHeading('Mettre ce produit dans la corbeille ?')
                    ->modalDescription(
                        'Le produit pourra être restauré ultérieurement.'
                    ),
            ])

            // ACTIONS GROUPÉES
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->label('Mettre dans la corbeille'),

                    RestoreBulkAction::make()
                        ->label('Restaurer'),

                    ForceDeleteBulkAction::make()
                        ->label('Supprimer définitivement')
                        ->requiresConfirmation(),
                ]),
            ])

            ->defaultSort('created_at', 'desc');
    }
}
