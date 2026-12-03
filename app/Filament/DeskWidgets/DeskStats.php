<?php

namespace App\Filament\DeskWidgets;

use App\Models\WholesaleKpiRecord;
use App\Models\WholesaleKpiParty;
use App\Models\WholesaleKpiCash;
use App\Models\WholesaleKpiCrew;
use App\Models\WholesaleKpiSupply;
use App\Models\WholesaleKpiDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Wholesale KPI', (string) WholesaleKpiRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Wholesale KPI', (string) WholesaleKpiParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Vividbarn', (string) WholesaleKpiCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Paris', (string) WholesaleKpiCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Wholesale KPI', (string) WholesaleKpiSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Vividbarn', (string) WholesaleKpiDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}
