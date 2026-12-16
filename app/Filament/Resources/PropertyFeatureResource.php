<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PropertyFeatureResource\Pages\ListPropertyFeatures;
use App\Models\PropertyFeature;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class PropertyFeatureResource extends Resource
{
    protected static ?string $model = PropertyFeature::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-list-bullet';

    protected static string|\UnitEnum|null $navigationGroup = 'Gestion immobilière';

    public static function getNavigationLabel(): string
    {
        return 'Caractéristiques des biens';
    }

    public static function getModelLabel(): string
    {
        return 'fiche de caractéristiques';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Caractéristiques des biens';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Bien concerné')
                ->schema([
                    Select::make('property_id')
                        ->label('Annonce')
                        ->relationship('property', 'title')
                        ->searchable()
                        ->required()
                        ->unique(ignoreRecord: true),
                ]),
            Section::make('Détails du logement')
                ->columns(3)
                ->schema([
                    TextInput::make('bedrooms')->label('Chambres')->numeric()->minValue(0),
                    TextInput::make('bathrooms')->label('Salles de bain')->numeric()->minValue(0),
                    TextInput::make('area')->label('Surface habitable (m²)')->numeric()->minValue(0),
                    TextInput::make('lot_size')->label('Surface du terrain (m²)')->numeric()->minValue(0),
                    TextInput::make('year_built')->label('Année de construction')->numeric()->minValue(1800)->maxValue(now()->year),
                    TextInput::make('parking_spaces')->label('Places de parking')->numeric()->minValue(0),
                    TagsInput::make('equipements')->label('Équipements')->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with('property'))
            ->columns([
                TextColumn::make('property.title')->label('Annonce')->searchable()->sortable(),
                TextColumn::make('bedrooms')->label('Chambres')->placeholder('—')->sortable(),
                TextColumn::make('bathrooms')->label('Salles de bain')->placeholder('—')->sortable(),
                TextColumn::make('area')->label('Surface')->formatStateUsing(fn ($state): string => filled($state) ? $state.' m²' : '—')->sortable(),
                TextColumn::make('parking_spaces')->label('Parkings')->placeholder('—')->sortable(),
                TextColumn::make('updated_at')->label('Mis à jour le')->date('d/m/Y')->sortable(),
            ])
            ->headerActions([CreateAction::make()->label('Ajouter des caractéristiques')])
            ->recordActions([
                EditAction::make()->label('Modifier'),
                DeleteAction::make()->label('Supprimer'),
            ])
            ->defaultSort('updated_at', 'desc');
    }

    public static function getPages(): array
    {
        return ['index' => ListPropertyFeatures::route('/')];
    }
}
