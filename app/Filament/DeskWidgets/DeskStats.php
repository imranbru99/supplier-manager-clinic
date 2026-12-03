<?php

namespace App\Filament\DeskWidgets;

use App\Models\SupplierManagerClinicRecord;
use App\Models\SupplierManagerClinicParty;
use App\Models\SupplierManagerClinicCash;
use App\Models\SupplierManagerClinicCrew;
use App\Models\SupplierManagerClinicSupply;
use App\Models\SupplierManagerClinicDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Supplier Manager Clinic', (string) SupplierManagerClinicRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'MAD') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Supplier Manager Clinic', (string) SupplierManagerClinicParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'MAD') . ' · live party rows')->color('primary'),            Stat::make('Money · Atlasandco', (string) SupplierManagerClinicCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'MAD') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Casablanca', (string) SupplierManagerClinicCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'MAD') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Supplier Manager Clinic', (string) SupplierManagerClinicSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'MAD') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Atlasandco', (string) SupplierManagerClinicDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'MAD') . ' · live diary rows')->color('primary'),
        ];
    }
}
