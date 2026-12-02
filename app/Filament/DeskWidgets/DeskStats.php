<?php

namespace App\Filament\DeskWidgets;

use App\Models\CustomerFeedbackRetailRecord;
use App\Models\CustomerFeedbackRetailParty;
use App\Models\CustomerFeedbackRetailCash;
use App\Models\CustomerFeedbackRetailCrew;
use App\Models\CustomerFeedbackRetailSupply;
use App\Models\CustomerFeedbackRetailDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Customer Feedback Retail', (string) CustomerFeedbackRetailRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Customer Feedback Retail', (string) CustomerFeedbackRetailParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Boldlane', (string) CustomerFeedbackRetailCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Paris', (string) CustomerFeedbackRetailCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Customer Feedback Retail', (string) CustomerFeedbackRetailSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Boldlane', (string) CustomerFeedbackRetailDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}
