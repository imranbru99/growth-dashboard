<?php

namespace App\Filament\DeskWidgets;

use App\Models\GrowthBoard;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Growth', (string) GrowthBoard::query()->count())
                ->description('Growthboard records')
                ->color('primary'),
        ];
    }
}
