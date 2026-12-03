<?php

namespace App\Filament\DeskWidgets;

use App\Models\ClinicIntegrationRecord;
use App\Models\ClinicIntegrationParty;
use App\Models\ClinicIntegrationCash;
use App\Models\ClinicIntegrationCrew;
use App\Models\ClinicIntegrationSupply;
use App\Models\ClinicIntegrationDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Clinic Integration', (string) ClinicIntegrationRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'LKR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Clinic Integration', (string) ClinicIntegrationParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'LKR') . ' · live party rows')->color('primary'),            Stat::make('Money · Anchorandco', (string) ClinicIntegrationCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'LKR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Colombo', (string) ClinicIntegrationCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'LKR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Clinic Integration', (string) ClinicIntegrationSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'LKR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Anchorandco', (string) ClinicIntegrationDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'LKR') . ' · live diary rows')->color('primary'),
        ];
    }
}
