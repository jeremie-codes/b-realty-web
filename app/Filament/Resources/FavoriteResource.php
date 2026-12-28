<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FavoriteResource\Pages\ListFavorites;
use App\Models\Favorite;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class FavoriteResource extends Resource
{
    protected static ?string $model = Favorite::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-heart';

    protected static string|\UnitEnum|null $navigationGroup = 'Gestion immobilière';

    protected static ?int $navigationSort = 1;

    public static function getNavigationLabel(): string
    {
        return 'Favoris';
    }

    public static function getModelLabel(): string
    {
        return 'favori';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Favoris';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Favori enregistré')
                ->columns(2)
                ->schema([
                    Select::make('user_id')
                        ->label('Utilisateur')
                        ->relationship('user', 'name')
                        ->searchable()
                        ->disabled(),
                    Select::make('property_id')
                        ->label('Bien immobilier')
                        ->relationship('property', 'title')
                        ->searchable()
                        ->disabled(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['user', 'property']))
            ->columns([
                TextColumn::make('user.name')->label('Utilisateur')->searchable()->sortable(),
                TextColumn::make('property.title')->label('Bien immobilier')->searchable()->sortable(),
                TextColumn::make('created_at')->label('Ajouté le')->dateTime('d/m/Y H:i')->sortable(),
            ])
            ->recordActions([
                ViewAction::make()->label('Consulter'),
                DeleteAction::make()->label('Supprimer'),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return ['index' => ListFavorites::route('/')];
    }
}
