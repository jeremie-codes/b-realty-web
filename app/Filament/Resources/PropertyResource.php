<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PropertyResource\Pages\ListProperties;
use App\Filament\Resources\PropertyResource\Pages\EditProperty;
use App\Filament\Resources\PropertyResource\RelationManagers\FeaturesRelationManager;
use App\Models\Property;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;

class PropertyResource extends Resource
{
    protected static ?string $model = Property::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-home-modern';

    protected static string|\UnitEnum|null $navigationGroup = 'Gestion immobilière';

    protected static ?int $navigationSort = 2;

    public static function getNavigationLabel(): string
    {
        return 'Biens immobiliers';
    }

    public static function getModelLabel(): string
    {
        return 'bien immobilier';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Biens immobiliers';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Informations générales')
                ->columns(2)
                ->schema([
                    TextInput::make('title')->label('Titre de l’annonce')->required()->maxLength(255)->columnSpanFull(),
                    Textarea::make('description')->label('Description')->required()->rows(5)->columnSpanFull(),
                    Select::make('type')
                        ->label('Type de bien')
                        ->options([
                            'apartment' => 'Appartement',
                            'furnished_apartment' => 'Appartement meublé',
                            'house' => 'Maison résidentielle',
                            'residential_house' => 'Maison résidentielle',
                            'commercial_house' => 'Maison commerciale',
                            'land' => 'Terrain',
                            'other' => 'Autre',
                        ])
                        ->required()
                        ->native(false),
                    Select::make('listing_type')
                        ->label('Type d’offre')
                        ->options([
                            'sale' => 'À vendre',
                            'rent' => 'Location (toutes)',
                            'rent_furnished' => 'Location meublée',
                            'rent_unfurnished' => 'Location non meublée',
                        ])
                        ->required()
                        ->native(false),
                    TextInput::make('price')->label('Prix')->numeric()->minValue(0)->required(),
                    Select::make('currency')
                        ->label('Devise')
                        ->options(['USD' => 'USD', 'CDF' => 'CDF', 'EUR' => 'EUR'])
                        ->default('USD')
                        ->required()
                        ->native(false),
                ]),
            Section::make('Détails complémentaires')
                ->columns(2)
                ->schema([
                    Select::make('property_condition')
                        ->label('État général')
                        ->options([
                            'new' => 'Neuf',
                            'excellent' => 'Excellent',
                            'good' => 'Bon',
                            'fair' => 'Correct',
                            'needs_work' => 'À rénover',
                            'Excellent' => 'Excellent (ancienne valeur)',
                            'Good' => 'Bon (ancienne valeur)',
                            'Fair' => 'Correct (ancienne valeur)',
                        ])
                        ->native(false),
                    Select::make('title_status')
                        ->label('Statut du titre')
                        ->options([
                            'verified' => 'Vérifié',
                            'pending_review' => 'En cours',
                            'under_review' => 'À examiner',
                        ])
                        ->native(false),
                    TextInput::make('floors')->label('Nombre d’étages')->numeric()->minValue(0)->maxValue(65535),
                    TextInput::make('heating')->label('Chauffage')->maxLength(100),
                    TextInput::make('air_conditioning')->label('Climatisation')->maxLength(100),
                    TextInput::make('flooring')->label('Type de sol')->maxLength(100),
                    TextInput::make('roof_type')->label('Type de toiture')->maxLength(100),
                    TextInput::make('water_source')->label('Source d’eau')->maxLength(100),
                    TextInput::make('hoa_fee')->label('Charges mensuelles')->numeric()->minValue(0),
                    Textarea::make('interior_details')->label('Détails intérieurs')->rows(3)->columnSpanFull(),
                    Textarea::make('exterior_details')->label('Détails extérieurs')->rows(3)->columnSpanFull(),
                    TagsInput::make('appliances')->label('Appareils inclus')->columnSpanFull(),
                    Textarea::make('ownership_clarity')->label('Clarté de propriété')->rows(3)->columnSpanFull(),
                ]),
            Section::make('Contact et médias')
                ->columns(2)
                ->schema([
                    Select::make('developer_id')
                        ->label('Promoteur associé')
                        ->relationship('developer', 'name')
                        ->searchable()
                        ->preload()
                        ->native(false),
                    TextInput::make('agent_name')->label('Nom de l’agent')->maxLength(100),
                    TextInput::make('agent_phone')->label('Téléphone de l’agent')->tel()->maxLength(30),
                    TextInput::make('tour_3d_url')->label('URL de visite 3D')->url()->maxLength(2048),
                    TextInput::make('floor_plan_url')->label('URL du plan d’étage')->url()->maxLength(2048),
                    Repeater::make('pointsOfInterest')
                        ->label('Points d’intérêt à proximité')
                        ->relationship()
                        ->schema([
                            TextInput::make('name')->label('Nom du lieu')->required()->maxLength(150),
                            Select::make('category')
                                ->label('Catégorie')
                                ->options([
                                    'school' => 'École',
                                    'hospital' => 'Hôpital',
                                    'transport' => 'Transport',
                                    'market' => 'Marché',
                                    'bank' => 'Banque',
                                    'restaurant' => 'Restaurant',
                                    'other' => 'Autre',
                                ])
                                ->required()
                                ->native(false),
                            TextInput::make('distance_km')->label('Distance (km)')->numeric()->minValue(0),
                        ])
                        ->columns(3)
                        ->columnSpanFull(),
                ]),
            Section::make('Localisation')
                ->columns(2)
                ->schema([
                    TextInput::make('address')->label('Adresse')->maxLength(255),
                    TextInput::make('city')->label('Ville')->required()->maxLength(100),
                    TextInput::make('neighborhood')->label('Quartier')->maxLength(100),
                    TextInput::make('latitude')->label('Latitude')->numeric()->minValue(-90)->maxValue(90),
                    TextInput::make('longitude')->label('Longitude')->numeric()->minValue(-180)->maxValue(180),
                ]),
            Section::make('Propriétaire et agent')
                ->columns(2)
                ->schema([
                    Select::make('owner_id')
                        ->label('Propriétaire')
                        ->relationship('owner', 'name')
                        ->searchable()
                        ->required(),
                    Select::make('agent_id')
                        ->label('Agent responsable')
                        ->relationship('agent', 'name', modifyQueryUsing: fn (Builder $query) => $query->where('role', 'agent'))
                        ->searchable()
                ]),
            Section::make('Photos')
                ->description('Cinq photos maximum par bien. Chaque fichier ne doit pas dépasser 10 Mo.')
                ->schema([
                    SpatieMediaLibraryFileUpload::make('images')
                        ->label('Photos du bien')
                        ->collection('images')
                        ->image()
                        ->multiple()
                        ->maxFiles(5)
                        ->maxSize(10240)
                        ->reorderable(),
                ]),
            Section::make('Publication')
                ->columns(2)
                ->schema([
                    Toggle::make('verified')->label('Bien vérifié')->default(false),
                    Toggle::make('published')->label('Publié sur le site')->default(false),
                    Toggle::make('is_premium')->label('Bien premium')->default(false),
                    DatePicker::make('premium_until')
                        ->label('Fin de mise en avant')
                        ->visible(fn ($get): bool => (bool) $get('is_premium')),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['owner', 'agent']))
            ->columns([
                SpatieMediaLibraryImageColumn::make('images')->label('Photo')->collection('images'),
                TextColumn::make('title')->label('Annonce')->searchable()->sortable()->limit(45),
                TextColumn::make('city')->label('Ville')->searchable()->sortable(),
                TextColumn::make('type')->label('Type')->badge()
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'apartment' => 'Appartement',
                        'furnished_apartment' => 'Appartement meublé',
                        'house', 'residential_house' => 'Maison résidentielle',
                        'commercial_house', 'commercial' => 'Maison commerciale',
                        'land' => 'Terrain',
                        default => 'Autre',
                    }),
                TextColumn::make('listing_type')->label('Offre')->badge()
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'sale' => 'À vendre',
                        'rent', 'rent_unfurnished' => 'À louer',
                        'rent_furnished' => 'Location meublée',
                        default => 'Autre',
                    }),
                TextColumn::make('price')->label('Prix')->money(fn (Property $record): string => $record->currency)->sortable(),
                TextColumn::make('agent.name')->label('Agent')->placeholder('Non assigné')->searchable(),
                IconColumn::make('verified')->label('Vérifié')->boolean(),
                IconColumn::make('published')->label('Publié')->boolean(),
            ])
            ->filters([
                SelectFilter::make('published')
                    ->label('Publication')
                    ->options([1 => 'Publié', 0 => 'Brouillon']),
                SelectFilter::make('listing_type')
                    ->label('Offre')
                    ->options([
                        'sale' => 'À vendre',
                        'rent' => 'Location (ancienne)',
                        'rent_furnished' => 'Location meublée',
                        'rent_unfurnished' => 'Location non meublée',
                    ]),
            ])
            ->headerActions([CreateAction::make()->label('Ajouter un bien')])
            ->recordActions([
                ViewAction::make()->label('Consulter'),
                EditAction::make()
                    ->label('Modifier')
                    ->url(fn (Property $record): string => static::getUrl('edit', ['record' => $record])),
                DeleteAction::make()->label('Supprimer')
                    ->visible(fn (Property $record): bool => ! $record->viewingRequests()->exists()),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [FeaturesRelationManager::class];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProperties::route('/'),
            'edit' => EditProperty::route('/{record}/edit'),
        ];
    }
}
