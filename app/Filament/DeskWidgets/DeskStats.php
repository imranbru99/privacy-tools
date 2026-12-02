<?php

namespace App\Filament\DeskWidgets;

use App\Models\PrivacyCheck;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Privacy', (string) PrivacyCheck::query()->count())
                ->description('Quietnet records')
                ->color('primary'),
        ];
    }
}
