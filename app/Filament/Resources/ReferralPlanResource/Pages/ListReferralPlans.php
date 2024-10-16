<?php

namespace App\Filament\Resources\ReferralPlanResource\Pages;

use App\Filament\Resources\ReferralPlanResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListReferralPlans extends ListRecords
{
    protected static string $resource = ReferralPlanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
