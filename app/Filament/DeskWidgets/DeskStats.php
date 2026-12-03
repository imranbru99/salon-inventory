<?php

namespace App\Filament\DeskWidgets;

use App\Models\SalonInventoryRecord;
use App\Models\SalonInventoryParty;
use App\Models\SalonInventoryCash;
use App\Models\SalonInventoryCrew;
use App\Models\SalonInventorySupply;
use App\Models\SalonInventoryDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Salon Inventory', (string) SalonInventoryRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'IDR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Salon Inventory', (string) SalonInventoryParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'IDR') . ' · live party rows')->color('primary'),            Stat::make('Money · Ivoryfield', (string) SalonInventoryCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'IDR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Jakarta', (string) SalonInventoryCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'IDR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Salon Inventory', (string) SalonInventorySupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'IDR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Ivoryfield', (string) SalonInventoryDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'IDR') . ' · live diary rows')->color('primary'),
        ];
    }
}
