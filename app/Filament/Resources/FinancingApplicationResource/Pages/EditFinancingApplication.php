<?php

namespace App\Filament\Resources\FinancingApplicationResource\Pages;

use App\Filament\Resources\FinancingApplicationResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditFinancingApplication extends EditRecord
{
    protected static string $resource = FinancingApplicationResource::class;

    protected function getHeaderActions(): array
    {
        return [DeleteAction::make()];
    }
}