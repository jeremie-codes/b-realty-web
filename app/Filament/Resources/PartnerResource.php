<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PartnerResource\Pages\ListPartners;
use App\Models\Partner;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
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

class PartnerResource extends Resource
{
    protected static ?string $model = Partner::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-building-office-2';

    protected static string|\UnitEnum|null $navigationGroup = 'Réseau immobilier';

    protected static ?int $navigationSort = 3;

    public static function getNavigationLabel(): string
    {
        return 'Partenaires et prestataires';
    }

    public static function getModelLabel(): string
    {
        return 'partenaire ou prestataire';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Partenaires et prestataires';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Présentation')
                ->columns(2)
                ->schema([
                    TextInput::make('name')->label('Nom')->required()->maxLength(255),
                    Select::make('type')
                        ->label('Catégorie')
                        ->options(['partner' => 'Partenaire', 'service_provider' => 'Prestataire de services'])
                        ->required()
                        ->live()
                        ->native(false),
                    Textarea::make('description')->label('Description')->rows(4)->columnSpanFull(),
                    Select::make('specialties')
                        ->label('Catégorie du prestataire')
                        ->options([
                            'title_company' => 'Société de titre',
                            'appraiser' => 'Évaluateur',
                            'inspector' => 'Inspecteur',
                            'insurance' => 'Assurance',
                            'builder' => 'Constructeur',
                        ])
                        ->multiple()
                        ->visible(fn ($get): bool => $get('type') === 'service_provider')
                        ->columnSpanFull(),
                    TagsInput::make('specialties')
                        ->label('Spécialités')
                        ->visible(fn ($get): bool => $get('type') === 'partner')
                        ->columnSpanFull(),
                ]),
            Section::make('Coordonnées')
                ->columns(2)
                ->schema([
                    TextInput::make('phone')->label('Téléphone')->tel()->maxLength(30),
                    TextInput::make('email')->label('Adresse e-mail')->email()->maxLength(255),
                    TextInput::make('website')
                        ->label('Site web')
                        ->url()
                        ->rules(['url:http,https'])
                        ->maxLength(2048)
                        ->visible(fn ($get): bool => $get('type') === 'service_provider'),
                    TextInput::make('address')->label('Adresse')->maxLength(255),
                    TextInput::make('city')->label('Ville')->maxLength(100),
                ]),
            Section::make('Visibilité')
                ->columns(2)
                ->schema([
                    Toggle::make('verified')->label('Partenaire vérifié')->default(false),
                    Toggle::make('published')->label('Publié sur le site')->default(true),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Nom')->searchable()->sortable(),
                TextColumn::make('type')->label('Catégorie')->badge()
                    ->formatStateUsing(fn (string $state): string => $state === 'partner' ? 'Partenaire' : 'Prestataire'),
                TextColumn::make('specialties')->label('Spécialités')
                    /*->formatStateUsing(fn (?array $state): string => collect($state ?? [])
                        ->map(fn (string $value): string => match ($value) {
                            'title_company' => 'Société de titre',
                            'appraiser' => 'Évaluateur',
                            'inspector' => 'Inspecteur',
                            'insurance' => 'Assurance',
                            'builder' => 'Constructeur',
                            default => $value,
                        })
                        ->join(', ') ?: '—')*/
                    ->placeholder('—'),
                TextColumn::make('city')->label('Ville')->searchable()->placeholder('—'),
                IconColumn::make('verified')->label('Vérifié')->boolean(),
                IconColumn::make('published')->label('Publié')->boolean(),
                TextColumn::make('updated_at')->label('Mis à jour le')->date('d/m/Y')->sortable(),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->label('Catégorie')
                    ->options([
                        'partner' => 'Partenaire',
                        'service_provider' => 'Prestataire de services',
                    ]),
            ])
            ->headerActions([CreateAction::make()->label('Ajouter')])
            ->recordActions([
                EditAction::make()->label('Modifier'),
                DeleteAction::make()->label('Supprimer'),
            ])
            ->defaultSort('name');
    }

    public static function getPages(): array
    {
        return ['index' => ListPartners::route('/')];
    }
}
