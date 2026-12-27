<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages\ListUsers;
use App\Models\User;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Support\Facades\Hash;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-users';

    protected static string|\UnitEnum|null $navigationGroup = 'Administration';

    public static function getNavigationLabel(): string
    {
        return 'Utilisateurs';
    }

    public static function getModelLabel(): string
    {
        return 'utilisateur';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Utilisateurs';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Identité et accès')
                ->columns(2)
                ->schema([
                    TextInput::make('name')->label('Nom complet')->required()->maxLength(255),
                    TextInput::make('email')->label('Adresse e-mail')->email()->required()->unique(ignoreRecord: true)->maxLength(255),
                    TextInput::make('password')
                        ->label('Mot de passe')
                        ->password()
                        ->revealable()
                        ->required(fn (string $operation): bool => $operation === 'create')
                        ->dehydrated(fn (?string $state): bool => filled($state))
                        ->dehydrateStateUsing(fn (string $state): string => Hash::make($state))
                        ->minLength(8),
                    DateTimePicker::make('email_verified_at')->label('E-mail vérifié le'),
                ]),
            Section::make('Coordonnées')
                ->columns(2)
                ->schema([
                    TextInput::make('phone')->label('Téléphone principal')->tel()->maxLength(30)->unique(ignoreRecord: true),
                    TextInput::make('phone2')->label('Téléphone secondaire')->tel()->maxLength(30)->unique(ignoreRecord: true),
                    TextInput::make('professional_id')->label('Identifiant professionnel')->maxLength(100)->unique(ignoreRecord: true),
                    Select::make('document_type')
                        ->label('Type de pièce')
                        ->options([
                            'national_id' => 'Carte d’identité',
                            'passport' => 'Passeport',
                            'driving_license' => 'Permis de conduire',
                            'other' => 'Autre',
                        ])
                        ->native(false),
                ]),
            Section::make('Rôle et état du compte')
                ->columns(2)
                ->schema([
                    Select::make('role')
                        ->label('Rôle')
                        ->options(['admin' => 'Administrateur', 'agent' => 'Agent immobilier', 'client' => 'Client'])
                        ->required()
                        ->native(false),
                    Select::make('status')
                        ->label('Statut du compte')
                        ->options(['active' => 'Actif', 'inactive' => 'Inactif', 'suspended' => 'Suspendu'])
                        ->required()
                        ->native(false),
                    Select::make('agent_verification_status')
                        ->label('Vérification du profil agent')
                        ->options([
                            'pending' => 'En attente de vérification',
                            'verified' => 'Vérifié par l’administration',
                            'rejected' => 'Non validé',
                        ])
                        ->default('pending')
                        ->required(fn ($get): bool => $get('role') === 'agent')
                        ->visible(fn ($get): bool => $get('role') === 'agent')
                        ->native(false),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Nom')->searchable()->sortable(),
                TextColumn::make('email')->label('E-mail')->searchable()->sortable(),
                TextColumn::make('phone')->label('Téléphone')->placeholder('—'),
                TextColumn::make('professional_id')->label('Identifiant professionnel')->placeholder('—')->searchable(),
                TextColumn::make('role')->label('Rôle')->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'admin' => 'Administrateur',
                        'agent' => 'Agent',
                        default => 'Client',
                    }),
                TextColumn::make('status')->label('Statut')->badge()
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'active' => 'Actif',
                        'inactive' => 'Inactif',
                        'suspended' => 'Suspendu',
                        default => 'Inconnu',
                    })
                    ->color(fn (?string $state): string => match ($state) {
                        'active' => 'success',
                        'inactive' => 'gray',
                        'suspended' => 'danger',
                        default => 'warning',
                    }),
                TextColumn::make('agent_verification_status')->label('Vérification agent')->badge()
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'pending' => 'En attente',
                        'verified' => 'Vérifié',
                        'rejected' => 'Non validé',
                        default => '—',
                    })
                    ->color(fn (?string $state): string => match ($state) {
                        'pending' => 'warning',
                        'verified' => 'success',
                        'rejected' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('created_at')->label('Inscrit le')->date('d/m/Y')->sortable(),
            ])
            ->filters([
                SelectFilter::make('role')
                    ->label('Rôle')
                    ->options(['admin' => 'Administrateur', 'agent' => 'Agent immobilier', 'client' => 'Client']),
                SelectFilter::make('status')
                    ->label('Statut')
                    ->options(['active' => 'Actif', 'inactive' => 'Inactif', 'suspended' => 'Suspendu']),
                SelectFilter::make('agent_verification_status')
                    ->label('Vérification agent')
                    ->options(['pending' => 'En attente', 'verified' => 'Vérifié', 'rejected' => 'Non validé']),
            ])
            ->headerActions([CreateAction::make()->label('Ajouter un utilisateur')])
            ->recordActions([
                EditAction::make()->label('Modifier'),
                DeleteAction::make()->label('Supprimer')
                    ->visible(fn (User $record): bool => $record->isNot(auth()->user())),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return ['index' => ListUsers::route('/')];
    }
}
