<?php

namespace App\Filament\DeskWidgets;

use App\Models\StudyNote;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Study', (string) StudyNote::query()->count())
                ->description('Studyleaf records')
                ->color('primary'),
        ];
    }
}
