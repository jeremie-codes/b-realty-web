<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AgentRepresentationRequestResource\Pages\ListAgentRepresentationRequests;
use App\Models\AgentRepresentationRequest;
use App\Models\User;
use App\Services\RegistrationNotifications;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class AgentRepresentationRequestResource extends Resource
{
    protected static ?string $model = AgentRepresentationRequest::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-user-group';

    protected static string|\UnitEnum|null $navigationGroup = 'Suivi des demandes';

    protected static ?int $navigationSort = 7;

    public static function getNavigationLabel(): string
    {
        return 'Demandes d’accompagnement';
    }

    public static function getModelLabel(): string
    {
        return 'demande d’accompagnement';
    }

    public static function getPluralModelLabel(): string
    {
        return static::getNavigationLabel();
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Demande du client')->columns(2)->schema([
                TextInput::make('client_name')->label('Client')->disabled(),
                TextInput::make('client_email')->label('E-mail du client')->disabled(),
                TextInput::make('client_phone')->label('Téléphone du client')->disabled(),
                TextInput::make('request_type')->label('Type de demande')->disabled(),
                TextInput::make('invited_name')->label('Agent invité')->disabled(),
                TextInput::make('invited_email')->label('E-mail de l’agent invité')->disabled(),
                TextInput::make('invited_phone')->label('Téléphone de l’agent invité')->disabled(),
                Textarea::make('admin_notes')->label('Notes administratives')->rows(4)->columnSpanFull(),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['client', 'agent']))
            ->columns([
                TextColumn::make('client_name')->label('Client')->searchable()->sortable(),
                TextColumn::make('client_email')->label('E-mail')->searchable(),
                TextColumn::make('request_type')->label('Type')->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'existing_agent' => 'Agent inscrit',
                        'invitation' => 'Invitation',
                        'platform_match' => 'Agent proposé',
                        default => $state,
                    }),
                TextColumn::make('agent.name')->label('Agent attribué')->placeholder('—'),
                TextColumn::make('status')->label('Statut')->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'pending_agent' => 'En attente de l’agent',
                        'pending_invitation' => 'Invitation envoyée',
                        'pending_assignment' => 'À attribuer',
                        'active' => 'Actif',
                        'declined' => 'Refusé',
                        default => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'active' => 'success',
                        'declined' => 'danger',
                        default => 'warning',
                    }),
                TextColumn::make('created_at')->label('Créée le')->dateTime('d/m/Y H:i')->sortable(),
            ])
            ->filters([
                SelectFilter::make('request_type')->label('Type')->options([
                    'existing_agent' => 'Agent inscrit',
                    'invitation' => 'Invitation',
                    'platform_match' => 'Agent proposé',
                ]),
                SelectFilter::make('status')->label('Statut')->options([
                    'pending_agent' => 'En attente de l’agent',
                    'pending_invitation' => 'Invitation envoyée',
                    'pending_assignment' => 'À attribuer',
                    'active' => 'Actif',
                    'declined' => 'Refusé',
                ]),
            ])
            ->recordActions([
                ViewAction::make()->label('Consulter'),
                Action::make('assignAgent')
                    ->label('Attribuer un agent vérifié')
                    ->visible(fn (AgentRepresentationRequest $record): bool => $record->request_type === 'platform_match' && $record->status === 'pending_assignment')
                    ->form([
                        Select::make('agent_id')
                            ->label('Agent vérifié')
                            ->options(fn (): array => User::query()->where('role', 'agent')->where('status', 'active')
                                ->where('agent_verification_status', 'verified')->orderBy('name')->pluck('name', 'id')->all())
                            ->searchable()
                            ->required(),
                    ])
                    ->action(function (AgentRepresentationRequest $record, array $data): void {
                        $agent = User::query()->whereKey($data['agent_id'])->where('role', 'agent')
                            ->where('status', 'active')->where('agent_verification_status', 'verified')->firstOrFail();
                        $record->update(['agent_id' => $agent->id, 'status' => 'pending_agent']);
                        app(RegistrationNotifications::class)->notifyAgent($record->fresh(['agent']));
                    }),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return ['index' => ListAgentRepresentationRequests::route('/')];
    }
}
