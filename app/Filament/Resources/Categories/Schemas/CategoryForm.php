<?php
namespace App\Filament\Resources\Categories\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Section::make('Informations générales')
                    ->description('Définissez les informations principales de la catégorie.')
                    ->schema([

                        TextInput::make('name')
                            ->label('Nom de la catégorie')
                            ->placeholder('Ex : Lunettes de soleil')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(
                                fn (Set $set, ?string $state) =>
                                    $set('slug', Str::slug($state ?? ''))
                            ),

                        TextInput::make('slug')
                            ->label('Identifiant URL (slug)')
                            ->placeholder('lunettes-de-soleil')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->alphaDash(),

                        Textarea::make('description')
                            ->label('Description')
                            ->placeholder('Présentez brièvement cette catégorie...')
                            ->rows(4)
                            ->maxLength(1000)
                            ->columnSpanFull(),

                    ])
                    ->columns(2),

                Section::make('Présentation et visibilité')
                    ->description('Gérez l’image et la visibilité de cette catégorie.')
                    ->schema([

                        FileUpload::make('image')
                            ->label('Image de couverture')
                            ->image()
                            ->disk('public')
                            ->directory('categories')
                            ->visibility('public')
                            ->maxSize(2048)
                            ->imageEditor()
                            ->columnSpanFull(),

                        Toggle::make('is_active')
                            ->label('Catégorie active')
                            ->helperText('Une catégorie inactive ne sera pas proposée aux visiteurs.')
                            ->default(true),

                        TextInput::make('sort_order')
                            ->label('Ordre d’affichage')
                            ->helperText('Un nombre plus petit affiche la catégorie en premier.')
                            ->numeric()
                            ->integer()
                            ->minValue(0)
                            ->default(0)
                            ->required(),

                    ])
                    ->columns(2),

            ]);
    }
}
