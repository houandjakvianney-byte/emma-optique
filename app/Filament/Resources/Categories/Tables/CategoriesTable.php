<?php

namespace App\Filament\Resources\Categories\Tables;

use App\Models\Category;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class CategoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                ImageColumn::make('image')
                    ->label('Image')
                    ->disk('public')
                    ->height(52)
                    ->width(72),

                TextColumn::make('name')
                    ->label('Catégorie')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->description(fn (Category $record): string => $record->slug),

                TextColumn::make('products_count')
                    ->label('Produits')
                    ->counts('products')
                    ->badge()
                    ->color('info')
                    ->sortable(),

                TextColumn::make('is_active')
                    ->label('Visibilité')
                    ->formatStateUsing(
                        fn (bool $state): string => $state
                            ? 'Active'
                            : 'Inactive'
                    )
                    ->badge()
                    ->color(
                        fn (bool $state): string => $state
                            ? 'success'
                            : 'gray'
                    )
                    ->sortable(),

                TextColumn::make('sort_order')
                    ->label('Ordre')
                    ->numeric()
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Créée le')
                    ->dateTime('d/m/Y')
                    ->sortable(),

            ])

            ->filters([

                SelectFilter::make('is_active')
                    ->label('Visibilité')
                    ->options([
                        '1' => 'Catégories actives',
                        '0' => 'Catégories inactives',
                    ]),

                TrashedFilter::make()
                    ->label('Corbeille'),

            ])

            ->recordActions([

                EditAction::make()
                    ->label('Modifier'),

                DeleteAction::make()
                    ->label('Supprimer')
                    ->visible(
                        fn (Category $record): bool =>
                            ! $record->products()->exists()
                    )
                    ->requiresConfirmation()
                    ->modalHeading('Supprimer cette catégorie ?')
                    ->modalDescription(
                        'Cette opération déplacera la catégorie dans la corbeille.'
                    ),

            ])

            ->defaultSort('sort_order', 'asc');
    }
}