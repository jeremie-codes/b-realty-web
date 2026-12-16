<?php

namespace App\Filament\Resources\PropertyResource\RelationManagers;

use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class FeaturesRelationManager extends RelationManager
{
    protected static string $relationship = 'features';

    protected static ?string $title = 'Caractéristiques';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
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

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('bedrooms')->label('Chambres')->placeholder('—')->sortable(),
                TextColumn::make('bathrooms')->label('Salles de bain')->placeholder('—')->sortable(),
                TextColumn::make('area')->label('Surface')->formatStateUsing(fn ($state): string => filled($state) ? $state.' m²' : '—')->sortable(),
                TextColumn::make('parking_spaces')->label('Parkings')->placeholder('—')->sortable(),
                TextColumn::make('updated_at')->label('Mis à jour le')->date('d/m/Y')->sortable(),
            ])
            ->headerActions([
                CreateAction::make()->label('Ajouter les caractéristiques'),
            ])
            ->recordActions([
                EditAction::make()->label('Modifier'),
                DeleteAction::make()->label('Supprimer'),
            ])
            ->defaultSort('updated_at', 'desc');
    }
}
