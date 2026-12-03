<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FinancingApplicationResource\Pages\EditFinancingApplication;
use App\Filament\Resources\FinancingApplicationResource\Pages\ListFinancingApplications;
use App\Models\FinancingApplication;
use Filament\Actions\EditAction;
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

class FinancingApplicationResource extends Resource
{
    protected static ?string $model = FinancingApplication::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-banknotes';

    public static function getNavigationLabel(): string
    {
        return app()->getLocale() === 'en' ? 'Loan requests' : 'Demandes de prêt';
    }

    public static function getModelLabel(): string
    {
        return app()->getLocale() === 'en' ? 'loan request' : 'demande de prêt';
    }

    public static function getPluralModelLabel(): string
    {
        return static::getNavigationLabel();
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(app()->getLocale() === 'en' ? 'Client request' : 'Demande du client')
                ->columns(2)
                ->schema([
                    Placeholder::make('applicant_name')
                        ->label(app()->getLocale() === 'en' ? 'Client' : 'Client')
                        ->content(fn (?FinancingApplication $record): string => $record?->user?->name ?? '—'),
                    Placeholder::make('applicant_email')
                        ->label('E-mail')
                        ->content(fn (?FinancingApplication $record): string => $record?->user?->email ?? '—'),
                    TextInput::make('requested_amount')->label(app()->getLocale() === 'en' ? 'Requested amount' : 'Montant demandé')->disabled(),
                    TextInput::make('currency')->label(app()->getLocale() === 'en' ? 'Currency' : 'Devise')->disabled(),
                    TextInput::make('monthly_income')->label(app()->getLocale() === 'en' ? 'Monthly income' : 'Revenu mensuel')->disabled(),
                    TextInput::make('down_payment')->label(app()->getLocale() === 'en' ? 'Down payment' : 'Apport personnel')->disabled(),
                    TextInput::make('term_years')->label(app()->getLocale() === 'en' ? 'Term (years)' : 'Durée (années)')->disabled(),
                    Placeholder::make('property_title')
                        ->label(app()->getLocale() === 'en' ? 'Property' : 'Bien immobilier')
                        ->content(fn (?FinancingApplication $record): string => $record?->property?->title ?? '—'),
                    Textarea::make('message')->label(app()->getLocale() === 'en' ? 'Client message' : 'Message du client')->disabled()->columnSpanFull(),
                    Select::make('status')->label(app()->getLocale() === 'en' ? 'Status' : 'Statut')
                        ->options([
                            'pending' => app()->getLocale() === 'en' ? 'Pending' : 'En attente',
                            'reviewing' => app()->getLocale() === 'en' ? 'Under review' : 'En cours d’étude',
                            'approved' => app()->getLocale() === 'en' ? 'Approved' : 'Acceptée',
                            'rejected' => app()->getLocale() === 'en' ? 'Declined' : 'Refusée',
                        ])->required(),
                    Textarea::make('admin_response')->label(app()->getLocale() === 'en' ? 'Response to the client' : 'Réponse au client')->rows(5)->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['user', 'property']))
            ->columns([
                TextColumn::make('id')->label('#')->sortable(),
                TextColumn::make('user.name')->label(app()->getLocale() === 'en' ? 'Client' : 'Client')->searchable(),
                TextColumn::make('requested_amount')->label(app()->getLocale() === 'en' ? 'Amount' : 'Montant')->money(fn (FinancingApplication $record): string => $record->currency)->sortable(),
                TextColumn::make('property.title')->label(app()->getLocale() === 'en' ? 'Property' : 'Bien immobilier')->placeholder('—')->searchable(),
                TextColumn::make('status')->label(app()->getLocale() === 'en' ? 'Status' : 'Statut')->badge(),
                TextColumn::make('created_at')->label(app()->getLocale() === 'en' ? 'Received' : 'Reçue le')->dateTime()->sortable(),
            ])
            ->recordActions([EditAction::make()])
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