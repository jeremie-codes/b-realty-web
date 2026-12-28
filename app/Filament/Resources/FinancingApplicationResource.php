<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FinancingApplicationResource\Pages\EditFinancingApplication;
use App\Filament\Resources\FinancingApplicationResource\Pages\ListFinancingApplications;
use App\Models\FinancingApplication;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Placeholder;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Filters\SelectFilter;

class FinancingApplicationResource extends Resource
{
    protected static ?string $model = FinancingApplication::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-banknotes';

    protected static string|\UnitEnum|null $navigationGroup = 'Suivi des demandes';

    protected static ?int $navigationSort = 6;

    public static function getNavigationLabel(): string
    {
        return 'Demandes de financement';
    }

    public static function getModelLabel(): string
    {
        return 'demande de financement';
    }

    public static function getPluralModelLabel(): string
    {
        return static::getNavigationLabel();
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Demande du client')
                ->columns(2)
                ->schema([
                    Placeholder::make('applicant_name')
                        ->label('Client')
                        ->content(fn (?FinancingApplication $record): string => $record?->user?->name ?? '—'),
                    Placeholder::make('applicant_email')
                        ->label('E-mail')
                        ->content(fn (?FinancingApplication $record): string => $record?->user?->email ?? '—'),
                    Placeholder::make('applicant_phone')
                        ->label('Téléphone du client')
                        ->content(fn (?FinancingApplication $record): string => $record?->user?->phone ?? '—'),
                    TextInput::make('requested_amount')->label('Montant demandé')->disabled(),
                    TextInput::make('currency')->label('Devise')->disabled(),
                    TextInput::make('monthly_income')->label('Revenu mensuel')->disabled(),
                    TextInput::make('down_payment')->label('Apport personnel')->disabled(),
                    TextInput::make('term_years')->label('Durée (années)')->disabled(),
                    Placeholder::make('property_title')
                        ->label('Bien immobilier')
                        ->content(fn (?FinancingApplication $record): string => $record?->property?->title ?? '—'),
                    Textarea::make('message')->label('Message du client')->disabled()->columnSpanFull(),
                ]),
            Section::make('Traitement de la demande')
                ->schema([
                    Select::make('status')->label('Statut')
                        ->options([
                            'pending' => 'En attente',
                            'reviewing' => 'En cours d’étude',
                            'approved' => 'Acceptée',
                            'rejected' => 'Refusée',
                        ])->required(),
                    Textarea::make('admin_response')->label('Réponse au client')->rows(5)->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['user', 'property']))
            ->columns([
                TextColumn::make('id')->label('#')->sortable(),
                TextColumn::make('user.name')->label('Client')->searchable(),
                TextColumn::make('requested_amount')->label('Montant')->money(fn (FinancingApplication $record): string => $record->currency)->sortable(),
                TextColumn::make('property.title')->label('Bien immobilier')->placeholder('—')->searchable(),
                TextColumn::make('status')->label('Statut')->badge()
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'pending' => 'En attente',
                        'reviewing' => 'En cours d’étude',
                        'approved' => 'Acceptée',
                        'rejected' => 'Refusée',
                        default => 'Inconnu',
                    })
                    ->color(fn (?string $state): string => match ($state) {
                        'pending' => 'warning',
                        'reviewing' => 'info',
                        'approved' => 'success',
                        'rejected' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('created_at')->label('Reçue le')->dateTime('d/m/Y H:i')->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Statut')
                    ->options([
                        'pending' => 'En attente',
                        'reviewing' => 'En cours d’étude',
                        'approved' => 'Acceptée',
                        'rejected' => 'Refusée',
                    ]),
            ])
            ->recordActions([
                ViewAction::make()->label('Consulter'),
                EditAction::make()->label('Traiter'),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListFinancingApplications::route('/'),
            'edit' => EditFinancingApplication::route('/{record}/edit'),
        ];
    }
}
