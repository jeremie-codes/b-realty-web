<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PropertyViewingRequestResource\Pages\ListPropertyViewingRequests;
use App\Models\PropertyViewingRequest;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Filters\SelectFilter;

class PropertyViewingRequestResource extends Resource
{
    protected static ?string $model = PropertyViewingRequest::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-calendar-days';

    protected static string|\UnitEnum|null $navigationGroup = 'Suivi des demandes';

    protected static ?int $navigationSort = 4;

    public static function getNavigationLabel(): string
    {
        return 'Demandes de visite';
    }

    public static function getModelLabel(): string
    {
        return 'demande de visite';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Demandes de visite';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Demande du client')
                ->columns(2)
                ->schema([
                    Placeholder::make('client_name')
                        ->label('Client')
                        ->content(fn (?PropertyViewingRequest $record): string => $record?->client?->name ?? '—'),
                    Placeholder::make('client_email')
                        ->label('Adresse e-mail')
                        ->content(fn (?PropertyViewingRequest $record): string => $record?->client?->email ?? '—'),
                    Placeholder::make('client_phone')
                        ->label('Téléphone du client')
                        ->content(fn (?PropertyViewingRequest $record): string => $record?->client?->phone ?? '—'),
                    Placeholder::make('property_title')
                        ->label('Bien immobilier')
                        ->content(fn (?PropertyViewingRequest $record): string => $record?->property?->title ?? '—'),
                    Placeholder::make('agent_name')
                        ->label('Agent responsable')
                        ->content(fn (?PropertyViewingRequest $record): string => $record?->agent?->name ?? '—'),
                    DateTimePicker::make('preferred_at')->label('Date souhaitée')->disabled(),
                    Textarea::make('message')->label('Message du client')->disabled()->rows(4)->columnSpanFull(),
                ]),
            Section::make('Suivi de la visite')
                ->schema([
                    Select::make('status')
                        ->label('Statut')
                        ->options([
                            'pending' => 'En attente',
                            'confirmed' => 'Confirmée',
                            'declined' => 'Refusée',
                            'cancelled' => 'Annulée',
                        ])
                        ->filters([
                            SelectFilter::make('status')
                                ->label('Statut')
                                ->options([
                                    'pending' => 'En attente',
                                    'confirmed' => 'Confirmée',
                                    'declined' => 'Refusée',
                                    'cancelled' => 'Annulée',
                                ]),
                        ])
                        ->required()
                        ->native(false),
                    Textarea::make('agent_response')->label('Réponse ou note de suivi')->rows(4)->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['client', 'agent', 'property']))
            ->columns([
                TextColumn::make('client.name')->label('Client')->searchable()->sortable(),
                TextColumn::make('client.phone')->label('Téléphone')->searchable(),
                TextColumn::make('property.title')->label('Bien immobilier')->searchable(),
                TextColumn::make('agent.name')->label('Agent')->searchable(),
                TextColumn::make('preferred_at')->label('Date souhaitée')->dateTime('d/m/Y H:i')->sortable(),
                TextColumn::make('status')
                    ->label('Statut')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'pending' => 'En attente',
                        'confirmed' => 'Confirmée',
                        'declined' => 'Refusée',
                        'cancelled' => 'Annulée',
                        default => ucfirst($state),
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'confirmed' => 'success',
                        'declined' => 'danger',
                        'cancelled' => 'gray',
                        default => 'info',
                    }),
                TextColumn::make('created_at')->label('Reçue le')->dateTime('d/m/Y H:i')->sortable(),
            ])
            ->recordActions([
                ViewAction::make()->label('Consulter'),
                EditAction::make()->label('Traiter'),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return ['index' => ListPropertyViewingRequests::route('/')];
    }
}
