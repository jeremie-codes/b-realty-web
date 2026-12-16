<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\FinancingApplicationResource;
use App\Filament\Resources\PropertyResource;
use App\Filament\Resources\PropertyViewingRequestResource;
use App\Models\FinancingApplication;
use App\Models\Property;
use App\Models\PropertyViewingRequest;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ResumeOverviewStats extends StatsOverviewWidget
{
    protected static ?bool $isLazyLoaded = false;

    protected int | string | array $columnSpan = 'full';

    protected ?string $heading = '-';

    protected function getColumns(): int
    {
        return 2;
    }

    protected function getStats(): array
    {
        return [
            Stat::make('Visites en attente', PropertyViewingRequest::query()->where('status', 'pending')->count())
                ->description('Demandes à traiter')
                ->descriptionIcon('heroicon-m-calendar-days')
                ->color('warning')
                ->url(PropertyViewingRequestResource::getUrl('index', panel: 'admin')),
            Stat::make('Financements en attente', FinancingApplication::query()->where('status', 'pending')->count())
                ->description('Demandes à examiner')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('warning')
                ->url(FinancingApplicationResource::getUrl('index', panel: 'admin')),
        ];
    }
}
