<?php

namespace App\Filament\DeskWidgets;

use App\Models\ManufacturingKpiRecord;
use App\Models\ManufacturingKpiParty;
use App\Models\ManufacturingKpiCash;
use App\Models\ManufacturingKpiCrew;
use App\Models\ManufacturingKpiSupply;
use App\Models\ManufacturingKpiDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Manufacturing KPI', (string) ManufacturingKpiRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Manufacturing KPI', (string) ManufacturingKpiParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live party rows')->color('primary'),            Stat::make('Money · Quarryhouse', (string) ManufacturingKpiCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Sao Paulo', (string) ManufacturingKpiCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Manufacturing KPI', (string) ManufacturingKpiSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Quarryhouse', (string) ManufacturingKpiDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live diary rows')->color('primary'),
        ];
    }
}
