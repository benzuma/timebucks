<?php

namespace App\Filament\Resources\ReferralPlanResource\Pages;

use App\Filament\Resources\ReferralPlanResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditReferralPlan extends EditRecord
{
    protected static string $resource = ReferralPlanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
