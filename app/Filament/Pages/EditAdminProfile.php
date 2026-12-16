<?php

namespace App\Filament\Pages;

use Filament\Auth\Pages\EditProfile;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class EditAdminProfile extends EditProfile
{
    protected static ?string $title = 'Mon profil';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informations personnelles')
                    ->description('Modifiez vos coordonnées administrateur.')
                    ->columns(2)
                    ->schema([
                        $this->getNameFormComponent(),
                        $this->getEmailFormComponent(),
                        TextInput::make('phone')
                            ->label('Téléphone')
                            ->tel()
                            ->nullable()
                            ->maxLength(30)
                            ->unique(ignoreRecord: true),
                    ]),
                Section::make('Sécurité du compte')
                    ->description('Laissez le nouveau mot de passe vide si vous ne souhaitez pas le changer.')
                    ->columns(2)
                    ->schema([
                        $this->getPasswordFormComponent(),
                        $this->getPasswordConfirmationFormComponent(),
                        $this->getCurrentPasswordFormComponent(),
                    ]),
            ]);
    }
}
