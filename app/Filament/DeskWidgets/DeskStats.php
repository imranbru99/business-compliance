<?php

namespace App\Filament\DeskWidgets;

use App\Models\BusinessComplianceRecord;
use App\Models\BusinessComplianceParty;
use App\Models\BusinessComplianceCash;
use App\Models\BusinessComplianceCrew;
use App\Models\BusinessComplianceSupply;
use App\Models\BusinessComplianceDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Business Compliance', (string) BusinessComplianceRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Business Compliance', (string) BusinessComplianceParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live party rows')->color('primary'),            Stat::make('Money · Fablepoint', (string) BusinessComplianceCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Santiago', (string) BusinessComplianceCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Business Compliance', (string) BusinessComplianceSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Fablepoint', (string) BusinessComplianceDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live diary rows')->color('primary'),
        ];
    }
}
