<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ContactResource\Pages\ListContacts;
use App\Models\Contact;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Filters\SelectFilter;

class ContactResource extends Resource
{
    protected static ?string $model = Contact::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-chat-bubble-left-right';

    protected static string|\UnitEnum|null $navigationGroup = 'Suivi des demandes';

    protected static ?int $navigationSort = 5;

    public static function getNavigationLabel(): string
    {
        return 'Demandes d’information';
    }

    public static function getModelLabel(): string
    {
        return 'demande d’information';
    }

    public static function getPluralModelLabel(): string
    {
        return static::getNavigationLabel();
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Demande du visiteur')
                ->columns(2)
                ->schema([
                    TextInput::make('name')->label('Nom complet')->disabled(),
                    TextInput::make('email')->label('Adresse e-mail')->disabled(),
                    TextInput::make('phone')->label('Téléphone')->disabled(),
                    Placeholder::make('property_title')
                        ->label('Bien immobilier')
                        ->content(fn (?Contact $record): string => $record?->property?->title ?? '—'),
                    Textarea::make('message')->label('Message')->disabled()->rows(5)->columnSpanFull(),
                ]),
            Section::make('Traitement de la demande')
                ->schema([
                    Select::make('status')
                        ->label('Statut')
                        ->options([
                            'pending' => 'En attente',
                            'contacted' => 'Contacté',
                            'closed' => 'Clôturée',
                        ])
                        ->required()
                        ->native(false),
                    Textarea::make('admin_response')->label('Note de suivi')->rows(4)->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with('property'))
            ->columns([
                TextColumn::make('name')->label('Visiteur')->searchable()->sortable(),
                TextColumn::make('email')->label('E-mail')->searchable(),
                TextColumn::make('phone')->label('Téléphone'),
                TextColumn::make('property.title')->label('Bien immobilier')->searchable(),
                TextColumn::make('status')->label('Statut')->badge()
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'pending' => 'En attente',
                        'contacted' => 'Contactée',
                        'closed' => 'Clôturée',
                        default => 'Inconnu',
                    })
                    ->color(fn (?string $state): string => match ($state) {
                        'pending' => 'warning',
                        'contacted' => 'info',
                        'closed' => 'success',
                        default => 'gray',
                    }),
                TextColumn::make('created_at')->label('Reçue le')->dateTime('d/m/Y H:i')->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Statut')
                    ->options([
                        'pending' => 'En attente',
                        'contacted' => 'Contactée',
                        'closed' => 'Clôturée',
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
        return ['index' => ListContacts::route('/')];
    }
}
