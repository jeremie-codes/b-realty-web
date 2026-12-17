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
                            'house' => 'Maison',
                            'apartment' => 'Appartement',
                            'land' => 'Terrain',
                            'commercial' => 'Bien commercial',
                            'other' => 'Autre',
                        ])
                        ->required()
                        ->native(false),
                    Select::make('listing_type')
                        ->label('Type d’offre')
                        ->options(['sale' => 'À vendre', 'rent' => 'À louer'])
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
                    TextInput::make('property_condition')->label('État général')->maxLength(100),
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
            Section::make('Localisation')
                ->columns(2)
                ->schema([
                    TextInput::make('address')->label('Adresse')->maxLength(255),
                    TextInput::make('city')->label('Ville')->required()->maxLength(100),
                    TextInput::make('neighborhood')->label('Quartier')->maxLength(100),
                    TextInput::make('latitude')->label('Latitude')->numeric()->minValue(-90)->maxValue(90),
                    TextInput::make('longitude')->label('Longitude')->numeric()->minValue(-180)->maxValue(180),
                    TextInput::make('title_status')->label('Statut du titre foncier')->maxLength(50),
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
                TextColumn::make('type')->label('Type')->badge(),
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
                    ->options(['sale' => 'À vendre', 'rent' => 'À louer']),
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
