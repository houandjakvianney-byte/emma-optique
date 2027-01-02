<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Wizard::make([

                    // ÉTAPE 1 : INFORMATIONS GÉNÉRALES
                    Step::make('Informations générales')
                        ->description('Présentez votre produit.')
                        ->schema([
                            Section::make('Identification du produit')
                                ->schema([
                                    Select::make('category_id')
                                        ->label('Catégorie')
                                        ->relationship('category', 'name')
                                        ->searchable()
                                        ->preload()
                                        ->required()
                                        ->native(false),

                                    TextInput::make('name')
                                        ->label('Nom du produit')
                                        ->placeholder('Ex : Lunettes de vue élégantes')
                                        ->required()
                                        ->maxLength(255)
                                        ->live(onBlur: true)
                                        ->afterStateUpdated(
                                            fn (Set $set, ?string $state) =>
                                                $set('slug', Str::slug($state ?? ''))
                                        ),

                                    TextInput::make('slug')
                                        ->label('Identifiant URL')
                                        ->required()
                                        ->maxLength(255)
                                        ->unique(ignoreRecord: true)
                                        ->alphaDash(),

                                    TextInput::make('reference')
                                        ->label('Référence du produit')
                                        ->placeholder('Ex : OE-LV-001')
                                        ->required()
                                        ->maxLength(255)
                                        ->unique(ignoreRecord: true)
                                        ->alphaDash()
                                        ->helperText(
                                            'Cette référence servira à générer automatiquement les SKU des variantes.'
                                        ),

                                    TextInput::make('brand')
                                        ->label('Marque')
                                        ->placeholder('Ex : Ray-Ban')
                                        ->maxLength(255),
                                ])
                                ->columns(2),

                            Section::make('Description')
                                ->schema([
                                    Textarea::make('description')
                                        ->label('Description du produit')
                                        ->placeholder('Décrivez les caractéristiques et les avantages du produit...')
                                        ->rows(5)
                                        ->maxLength(5000)
                                        ->columnSpanFull(),
                                ]),
                        ]),

                    // ÉTAPE 2 : PHOTOS GÉNÉRALES
                    Step::make('Photos')
                        ->description('Ajoutez les images du produit.')
                        ->schema([
                            Section::make('Galerie du produit')
                                ->description('Ces photos présentent le modèle indépendamment de ses couleurs.')
                                ->schema([
                                    Repeater::make('generalImages')
                                        ->label('Photos du produit')
                                        ->relationship()
                                        ->schema([
                                            FileUpload::make('image_path')
                                                ->label('Image')
                                                ->image()
                                                ->disk('public')
                                                ->directory('products')
                                                ->visibility('public')
                                                ->maxSize(5120)
                                                ->imageEditor()
                                                ->required()
                                                ->columnSpanFull(),

                                            TextInput::make('alt_text')
                                                ->label('Description de la photo')
                                                ->placeholder('Ex : Monture vue de face')
                                                ->maxLength(255),

                                            Toggle::make('is_primary')
                                                ->label('Photo principale')
                                                ->default(false),

                                            TextInput::make('sort_order')
                                                ->label('Ordre d’affichage')
                                                ->numeric()
                                                ->integer()
                                                ->minValue(0)
                                                ->default(0),
                                        ])
                                        ->columns(2)
                                        ->addActionLabel('Ajouter une photo')
                                        ->defaultItems(0)
                                        ->collapsible()
                                        ->itemLabel(
                                            fn (array $state): ?string =>
                                                $state['alt_text'] ?? 'Nouvelle photo'
                                        )
                                        ->columnSpanFull(),
                                ]),
                        ]),

                    // ÉTAPE 3 : CARACTÉRISTIQUES
                    Step::make('Caractéristiques')
                        ->description('Précisez les caractéristiques optiques.')
                        ->schema([
                            Section::make('Caractéristiques du produit')
                                ->schema([
                                    TextInput::make('frame_shape')
                                        ->label('Forme de monture')
                                        ->placeholder('Ex : Ronde, carrée, aviateur...'),

                                    TextInput::make('material')
                                        ->label('Matériau')
                                        ->placeholder('Ex : Acétate, métal, titane...'),

                                    TextInput::make('gender')
                                        ->label('Public cible')
                                        ->placeholder('Ex : Homme, femme, unisexe, enfant...'),
                                ])
                                ->columns(2),
                        ]),

                    // ÉTAPE 4 : VARIANTES ET INVENTAIRE
                    Step::make('Variantes et inventaire')
                        ->description('Définissez les couleurs, les informations tarifaires internes et les stocks.')
                        ->schema([
                            Section::make('Organisation du produit')
                                ->schema([
                                    Select::make('variant_mode')
                                        ->label('Type de produit')
                                        ->options([
                                            'standard' => 'Produit sans variantes de couleur',
                                            'multiple' => 'Produit avec plusieurs couleurs',
                                        ])
                                        ->default('standard')
                                        ->required()
                                        ->live()
                                        ->native(false)
                                        ->helperText(
                                            'Choisissez si le client doit pouvoir sélectionner une couleur.'
                                        ),
                                ]),

                            // PRODUIT SANS VARIANTES DE COULEUR
                            Section::make('Informations commerciales')
                                ->description(
                                    'Ces informations seront enregistrées dans une variante technique Standard.'
                                )
                                ->visible(
                                    fn (Get $get): bool =>
                                        $get('variant_mode') === 'standard'
                                )
                                ->schema([
                                    TextInput::make('standard_price')
                                        ->label('Prix interne indicatif')
                                        ->numeric()
                                        ->minValue(0)
                                        ->prefix('FCFA')
                                        ->placeholder('Ex : 25000')
                                        ->helperText(
                                            'Information confidentielle, réservée aux administrateurs. Le tarif communiqué au client peut varier.'
                                        ),

                                    TextInput::make('standard_stock_quantity')
                                        ->label('Quantité en stock')
                                        ->numeric()
                                        ->integer()
                                        ->minValue(0)
                                        ->default(0),
                                ])
                                ->columns(2),

                            // PRODUIT AVEC PLUSIEURS COULEURS
                            Section::make('Couleurs et variantes')
                                ->description(
                                    'Ajoutez une fiche pour chaque couleur disponible.'
                                )
                                ->visible(
                                    fn (Get $get): bool =>
                                        $get('variant_mode') === 'multiple'
                                )
                                ->schema([
                                    Repeater::make('variants')
                                        ->label('Variantes du produit')
                                        ->relationship()
                                        ->schema([
                                            TextInput::make('color_name')
                                                ->label('Nom de la couleur')
                                                ->placeholder('Ex : Noir')
                                                ->required()
                                                ->maxLength(80),

                                            TextInput::make('color_hex')
                                                ->label('Code couleur')
                                                ->placeholder('#000000')
                                                ->maxLength(7)
                                                ->regex('/^#[0-9A-Fa-f]{6}$/')
                                                ->validationMessages([
                                                    'regex' => 'Saisissez un code hexadécimal valide, par exemple #000000.',
                                                ]),

                                            TextInput::make('price')
                                                ->label('Prix interne indicatif')
                                                ->numeric()
                                                ->minValue(0)
                                                ->prefix('FCFA')
                                                ->helperText(
                                                    'Prix confidentiel réservé à la gestion interne.'
                                                ),

                                            TextInput::make('stock_quantity')
                                                ->label('Quantité en stock')
                                                ->numeric()
                                                ->integer()
                                                ->minValue(0)
                                                ->default(0),

                                            Toggle::make('is_active')
                                                ->label('Variante active')
                                                ->default(true),

                                            // PHOTOS DE LA VARIANTE
                                            Repeater::make('images')
                                                ->label('Photos de cette couleur')
                                                ->relationship()
                                                ->schema([
                                                    FileUpload::make('image_path')
                                                        ->label('Photo')
                                                        ->image()
                                                        ->disk('public')
                                                        ->directory('products/variants')
                                                        ->visibility('public')
                                                        ->maxSize(5120)
                                                        ->imageEditor()
                                                        ->required(),

                                                    TextInput::make('alt_text')
                                                        ->label('Description')
                                                        ->maxLength(255),

                                                    Toggle::make('is_primary')
                                                        ->label('Photo principale')
                                                        ->default(false),

                                                    TextInput::make('sort_order')
                                                        ->label('Ordre')
                                                        ->numeric()
                                                        ->integer()
                                                        ->minValue(0)
                                                        ->default(0),
                                                ])
                                                ->columns(2)
                                                ->addActionLabel('Ajouter une photo')
                                                ->defaultItems(0)
                                                ->columnSpanFull(),
                                        ])
                                        ->columns(2)
                                        ->addActionLabel('Ajouter une couleur')
                                        ->defaultItems(0)
                                        ->collapsible()
                                        ->itemLabel(
                                            fn (array $state): ?string =>
                                                $state['color_name'] ?? 'Nouvelle couleur'
                                        )
                                        ->columnSpanFull(),
                                ]),
                        ]),

                    // ÉTAPE 5 : PUBLICATION
                    Step::make('Publication')
                        ->description('Vérifiez et définissez la visibilité du produit.')
                        ->schema([
                            Section::make('Paramètres de publication')
                                ->schema([
                                    Select::make('status')
                                        ->label('Statut du produit')
                                        ->options([
                                            'draft' => 'Brouillon',
                                            'published' => 'Publié',
                                            'archived' => 'Archivé',
                                        ])
                                        ->default('draft')
                                        ->required()
                                        ->native(false)
                                        ->live()
                                        ->afterStateUpdated(
                                            function (Set $set, ?string $state): void {
                                                if ($state === 'published') {
                                                    $set('published_at', now());
                                                } elseif ($state === 'draft') {
                                                    $set('published_at', null);
                                                }
                                            }
                                        ),

                                    Toggle::make('is_featured')
                                        ->label('Produit mis en avant')
                                        ->default(false)
                                        ->helperText(
                                            'Mettre ce produit en évidence dans la boutique.'
                                        ),

                                    DateTimePicker::make('published_at')
                                        ->label('Date de publication')
                                        ->native(false)
                                        ->seconds(false),
                                ])
                                ->columns(2),
                        ]),

                ])
                    ->columnSpanFull(),
            ]);
    }
}