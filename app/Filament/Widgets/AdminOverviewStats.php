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

class AdminOverviewStats extends StatsOverviewWidget
{
    protected static ?bool $isLazyLoaded = false;

    protected int | string | array $columnSpan = 'full';

    protected ?string $heading = 'Vue d’ensemble';

    protected function getColumns(): int
    {
        return 2;
    }

    protected function getStats(): array
    {
        return [
            Stat::make('Biens immobiliers', Property::query()->count())
                ->description('Total des biens enregistrés')
                ->descriptionIcon('heroicon-m-home-modern')
                ->color('primary')
                ->url(PropertyResource::getUrl('index', panel: 'admin')),
            Stat::make('Annonces publiées', Property::query()->where('published', true)->count())
                ->description('Biens visibles sur le site')
                ->descriptionIcon('heroicon-m-globe-alt')
                ->color('success')
                ->url(PropertyResource::getUrl('index', panel: 'admin')),
        ];
    }
}
