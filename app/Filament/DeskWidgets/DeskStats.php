<?php

namespace App\Filament\DeskWidgets;

use App\Models\PurchaseOrderRetailRecord;
use App\Models\PurchaseOrderRetailParty;
use App\Models\PurchaseOrderRetailCash;
use App\Models\PurchaseOrderRetailCrew;
use App\Models\PurchaseOrderRetailSupply;
use App\Models\PurchaseOrderRetailDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Purchase Order Retail', (string) PurchaseOrderRetailRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'SEK') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Purchase Order Retail', (string) PurchaseOrderRetailParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'SEK') . ' · live party rows')->color('primary'),            Stat::make('Money · Oaklane', (string) PurchaseOrderRetailCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'SEK') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Stockholm', (string) PurchaseOrderRetailCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'SEK') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Purchase Order Retail', (string) PurchaseOrderRetailSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'SEK') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Oaklane', (string) PurchaseOrderRetailDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'SEK') . ' · live diary rows')->color('primary'),
        ];
    }
}
